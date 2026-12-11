<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\SchoolClass;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class StudentController extends Controller
{
    // 1. MENAMPILKAN DATA SISWA + PENCARIAN
    public function index(Request $request)
    {
        $search = $request->search;

        $students = Student::with('schoolClass')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nis', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%")
                        ->orWhereHas('schoolClass', function ($class) use ($search) {
                            $class->where('class_name', 'like', "%{$search}%");
                        });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $classes = SchoolClass::orderBy('class_name')->get();

        return view('admin.students.index', compact('students', 'classes'));
    }

    // 2. FORM TAMBAH SISWA
    public function create()
    {
        $classes = SchoolClass::orderBy('class_name')->get();

        return view('admin.students.create', compact('classes'));
    }

    // 3. MENAMBAH DATA SISWA
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nis'        => 'required|string|max:30|unique:students,nis',
            'name'       => 'required|string|max:100',
            'gender'     => 'required|in:L,P',
            'birth_date' => 'nullable|date',
            'address'    => 'nullable|string',
            'class_id'   => 'required|exists:classes,id',
            'status'     => 'required|in:aktif,berhenti,alumni',
        ]);

        Student::create($validated);

        return redirect()->route('admin.students.index')
            ->with('success', 'Data murid berhasil ditambahkan.');
    }

    // 4. DETAIL SISWA
    public function show(Student $student)
    {
        $student->load('schoolClass');

        return view('admin.students.show', compact('student'));
    }

    // 5. FORM EDIT SISWA
    public function edit(Student $student)
    {
        $classes = SchoolClass::orderBy('class_name')->get();

        return view('admin.students.edit', compact('student', 'classes'));
    }

    // 6. UPDATE DATA SISWA
    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'nis' => [
                'required',
                'string',
                'max:30',
                Rule::unique('students', 'nis')->ignore($student->id),
            ],
            'name'       => 'required|string|max:100',
            'gender'     => 'required|in:L,P',
            'birth_date' => 'nullable|date',
            'address'    => 'nullable|string',
            'class_id'   => 'required|exists:classes,id',
            'status'     => 'required|in:aktif,berhenti,alumni',
        ]);

        $student->update($validated);

        return redirect()->route('admin.students.index')
            ->with('success', 'Data murid berhasil diperbarui.');
    }

    // 7. HAPUS DATA SISWA
    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('admin.students.index')
            ->with('success', 'Data murid berhasil dihapus.');
    }

    // 8. DOWNLOAD TEMPLATE IMPORT
    public function downloadTemplate()
    {
        $excel = 'Maatwebsite\\Excel\\Facades\\Excel';
        $exportClass = 'App\\Exports\\StudentTemplateExport';

        // Menggunakan Laravel Excel jika tersedia
        if (class_exists($excel) && class_exists($exportClass)) {
            return $excel::download(
                new $exportClass(),
                'template_siswa_SIAKAD.xlsx'
            );
        }

        // Cadangan template CSV tanpa package tambahan
        $callback = function () {
            echo "\xEF\xBB\xBF";
            echo "NIS;Nama Murid;Jenis Kelamin (L/P);Tanggal Lahir (YYYY-MM-DD);Alamat\r\n";
            echo "12345;Contoh Nama;L;2010-05-17;Jl. Contoh No. 1\r\n";
        };

        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="template_siswa_SIAKAD.csv"',
        ]);
    }

    // 9. IMPORT DATA SISWA
    public function import(Request $request)
    {
        $validated = $request->validate([
            'class_id' => 'required|exists:classes,id',
            'file' => 'required|file|mimes:xlsx,xls,csv,txt|max:5120',
        ], [
            'class_id.required' => 'Silakan pilih kelas tujuan.',
            'class_id.exists' => 'Kelas yang dipilih tidak ditemukan.',
            'file.required' => 'Silakan pilih file Excel terlebih dahulu.',
            'file.mimes' => 'File harus berformat XLSX, XLS, atau CSV.',
            'file.max' => 'Ukuran file maksimal 5 MB.',
        ]);

        $classId = (int) $validated['class_id'];

        $excel = 'Maatwebsite\\Excel\\Facades\\Excel';
        $importClass = 'App\\Imports\\StudentImport';

        try {
            // Menggunakan Laravel Excel jika tersedia
            if (class_exists($excel) && class_exists($importClass)) {
                $excel::import(
                    new $importClass($classId),
                    $request->file('file')
                );

                return redirect()->route('admin.students.index')
                    ->with('success', 'Data siswa berhasil diimpor.');
            }

            // Cadangan import manual tanpa Laravel Excel
            $ext = strtolower(
                $request->file('file')->getClientOriginalExtension()
            );

            $rows = $this->readRows(
                $request->file('file')->getRealPath(),
                $ext
            );

            [$imported, $skipped] = $this->saveRows($rows, $classId);

            return redirect()->route('admin.students.index')
                ->with(
                    'success',
                    "Import selesai! {$imported} data berhasil diproses dan {$skipped} data dilewati."
                );

        } catch (ValidationException $e) {
            return back()
                ->withErrors($e->errors())
                ->withInput();

        } catch (\Throwable $e) {
            if (method_exists($e, 'failures')) {
                $pesan = collect($e->failures())
                    ->map(function ($failure) {
                        return 'Baris ' . $failure->row() . ': '
                            . implode(', ', $failure->errors());
                    })
                    ->take(5)
                    ->implode(' | ');

                return back()
                    ->withErrors(['file' => $pesan])
                    ->withInput();
            }

            report($e);

            return back()
                ->withErrors([
                    'file' => 'Terjadi kesalahan saat membaca file. Periksa kembali format dan isi Excel.',
                ])
                ->withInput();
        }
    }

    // 10. EXPORT DATA SISWA KE EXCEL
    public function export()
    {
        $students = Student::with('schoolClass')
            ->orderBy('name')
            ->get();

        // Judul kolom
        $rows = [
            [
                'NIS',
                'Nama Siswa',
                'Jenis Kelamin',
                'Tanggal Lahir',
                'Alamat',
                'Kelas',
                'Status Siswa',
            ]
        ];

        // Memasukkan data siswa
        foreach ($students as $student) {
            $rows[] = [
                (string) $student->nis,
                (string) $student->name,
                (string) $student->gender,
                $student->birth_date
                    ? (string) $student->birth_date
                    : '-',
                (string) ($student->address ?? '-'),
                (string) ($student->schoolClass->class_name ?? '-'),
                ucfirst((string) ($student->status ?? '-')),
            ];
        }

        // Membuat worksheet Excel
        $sheet = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<cols>'
            . '<col min="1" max="1" width="18" customWidth="1"/>'
            . '<col min="2" max="2" width="30" customWidth="1"/>'
            . '<col min="3" max="3" width="18" customWidth="1"/>'
            . '<col min="4" max="4" width="20" customWidth="1"/>'
            . '<col min="5" max="5" width="40" customWidth="1"/>'
            . '<col min="6" max="6" width="20" customWidth="1"/>'
            . '<col min="7" max="7" width="20" customWidth="1"/>'
            . '</cols><sheetData>';

        foreach ($rows as $i => $row) {
            $r = $i + 1;

            $sheet .= '<row r="' . $r . '">';

            foreach ($row as $c => $value) {
                $ref = chr(65 + $c) . $r;

                // Style 2 untuk header, style 1 untuk isi
                $style = ($r === 1) ? 2 : 1;

                $sheet .= '<c r="' . $ref . '" s="' . $style . '" t="inlineStr"><is><t xml:space="preserve">'
                    . htmlspecialchars(
                        (string) $value,
                        ENT_XML1 | ENT_QUOTES,
                        'UTF-8'
                    )
                    . '</t></is></c>';
            }

            $sheet .= '</row>';
        }

        $sheet .= '</sheetData></worksheet>';

        $xmlHead = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>';

        $contentTypes = $xmlHead
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . '</Types>';

        $rootRels = $xmlHead
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>';

        $workbook = $xmlHead
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets><sheet name="Data Siswa" sheetId="1" r:id="rId1"/></sheets>'
            . '</workbook>';

        $workbookRels = $xmlHead
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            . '</Relationships>';

        // Tampilan Excel sama seperti Export Guru
        $styles = $xmlHead
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<fonts count="3">'
            . '<font><sz val="11"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="11"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>'
            . '</fonts>'
            . '<fills count="3">'
            . '<fill><patternFill patternType="none"/></fill>'
            . '<fill><patternFill patternType="gray125"/></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FF1F3864"/><bgColor indexed="64"/></patternFill></fill>'
            . '</fills>'
            . '<borders count="2">'
            . '<border><left/><right/><top/><bottom/><diagonal/></border>'
            . '<border><left style="thin"><color auto="1"/></left><right style="thin"><color auto="1"/></right><top style="thin"><color auto="1"/></top><bottom style="thin"><color auto="1"/></bottom><diagonal/></border>'
            . '</borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="3">'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            . '<xf numFmtId="49" fontId="0" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="49" fontId="2" fillId="2" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '</cellXfs>'
            . '<cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles>'
            . '</styleSheet>';

        // Membuat file Excel
        $tmp = sys_get_temp_dir()
            . DIRECTORY_SEPARATOR
            . 'siswa_' . uniqid() . '.xlsx';

        $zip = new \ZipArchive();

        if ($zip->open($tmp, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
            abort(500, 'Gagal membuat file Excel.');
        }

        $zip->addFromString('[Content_Types].xml', $contentTypes);
        $zip->addFromString('_rels/.rels', $rootRels);
        $zip->addFromString('xl/workbook.xml', $workbook);
        $zip->addFromString('xl/_rels/workbook.xml.rels', $workbookRels);
        $zip->addFromString('xl/worksheets/sheet1.xml', $sheet);
        $zip->addFromString('xl/styles.xml', $styles);

        $zip->close();

        // Membersihkan output sebelum mengirim file
        while (ob_get_level() > 0) {
            ob_end_clean();
        }

        return response()->download($tmp, 'data-siswa.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    // 11. MENYIMPAN DATA HASIL IMPORT
    private function saveRows(array $rows, int $classId): array
    {
        $imported = 0;
        $skipped = 0;

        // Melewati baris judul
        array_shift($rows);

        DB::transaction(function () use ($rows, $classId, &$imported, &$skipped) {
            foreach ($rows as $row) {
                $row = array_map(
                    fn ($value) => trim((string) $value),
                    $row
                );

                if (count(array_filter($row, fn ($value) => $value !== '')) === 0) {
                    continue;
                }

                $nis = preg_replace('/^\xEF\xBB\xBF/', '', $row[0] ?? '');
                $nama = $row[1] ?? '';
                $gender = strtoupper(substr($row[2] ?? '', 0, 1));
                $birthDate = $row[3] ?? '';
                $address = $row[4] ?? '';

                if (
                    $nis === '' ||
                    $nama === '' ||
                    !in_array($gender, ['L', 'P'], true)
                ) {
                    $skipped++;
                    continue;
                }

                if ($birthDate !== '') {
                    try {
                        $birthDate = is_numeric($birthDate)
                            ? Carbon::create(1899, 12, 30)
                                ->addDays((int) $birthDate)
                                ->format('Y-m-d')
                            : Carbon::parse($birthDate)->format('Y-m-d');
                    } catch (\Throwable $e) {
                        $skipped++;
                        continue;
                    }
                } else {
                    $birthDate = null;
                }

                $student = Student::firstOrNew(['nis' => $nis]);

                $student->fill([
                    'name'       => $nama,
                    'gender'     => $gender,
                    'birth_date' => $birthDate,
                    'address'    => $address !== '' ? $address : null,
                    'class_id'   => $classId,
                ]);

                if (!$student->exists) {
                    $student->status = 'aktif';
                }

                $student->save();

                $imported++;
            }
        });

        return [$imported, $skipped];
    }

    // 12. MEMBACA FILE CSV ATAU XLSX
    private function readRows(string $path, string $ext): array
    {
        if (in_array($ext, ['csv', 'txt'], true)) {
            $handle = fopen($path, 'r');

            if (!$handle) {
                throw ValidationException::withMessages([
                    'file' => 'File tidak dapat dibaca.',
                ]);
            }

            $first = (string) fgets($handle);
            $delimiter = str_contains($first, ';') ? ';' : ',';

            rewind($handle);

            $rows = [];

            while (($row = fgetcsv($handle, 0, $delimiter)) !== false) {
                $rows[] = $row;
            }

            fclose($handle);

            return $rows;
        }

        if ($ext === 'xlsx' && class_exists(\ZipArchive::class)) {
            return $this->readXlsx($path);
        }

        throw ValidationException::withMessages([
            'file' => 'Format file ini belum didukung tanpa paket tambahan. Gunakan file XLSX atau CSV.',
        ]);
    }

    // 13. MEMBACA FILE XLSX TANPA PACKAGE TAMBAHAN
    private function readXlsx(string $path): array
    {
        $zip = new \ZipArchive();

        if ($zip->open($path) !== true) {
            throw ValidationException::withMessages([
                'file' => 'File Excel tidak dapat dibuka.',
            ]);
        }

        $shared = [];

        $sharedXml = $zip->getFromName('xl/sharedStrings.xml');

        if ($sharedXml !== false) {
            $sx = simplexml_load_string($sharedXml);

            if ($sx !== false) {
                foreach ($sx->si as $si) {
                    $text = '';

                    foreach ($si->xpath('.//*[local-name()="t"]') as $t) {
                        $text .= (string) $t;
                    }

                    $shared[] = $text;
                }
            }
        }

        $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');

        $zip->close();

        if ($sheetXml === false) {
            throw ValidationException::withMessages([
                'file' => 'Lembar data di file Excel tidak ditemukan.',
            ]);
        }

        $rows = [];
        $sheet = simplexml_load_string($sheetXml);

        if ($sheet === false) {
            throw ValidationException::withMessages([
                'file' => 'Struktur file Excel tidak valid.',
            ]);
        }

        foreach ($sheet->sheetData->row as $row) {
            $data = [];

            foreach ($row->c as $cell) {
                // Mengubah huruf kolom menjadi indeks angka
                $letters = preg_replace('/\d+/', '', (string) $cell['r']);

                $index = 0;

                foreach (str_split($letters) as $ch) {
                    $index = $index * 26 + (ord($ch) - 64);
                }

                $index--;

                $type = (string) $cell['t'];

                if ($type === 's') {
                    $value = $shared[(int) $cell->v] ?? '';
                } elseif ($type === 'inlineStr') {
                    $value = '';

                    foreach ($cell->is->xpath('.//*[local-name()="t"]') as $t) {
                        $value .= (string) $t;
                    }
                } else {
                    $value = (string) $cell->v;
                }

                $data[$index] = $value;
            }

            if (!empty($data)) {
                $max = max(array_keys($data));

                $rows[] = array_map(
                    fn ($i) => $data[$i] ?? '',
                    range(0, $max)
                );
            }
        }

        return $rows;
    }
}
