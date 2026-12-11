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
    // Kelas-kelas dari paket Laravel Excel (dipakai jika paketnya terpasang)
    private const EXCEL_FACADE    = 'Maatwebsite\\Excel\\Facades\\Excel';
    private const IMPORT_CLASS    = 'App\\Imports\\StudentImport';
    private const TEMPLATE_EXPORT = 'App\\Exports\\StudentTemplateExport';

    // 1. TAMPILKAN DATA MURID + PENCARIAN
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

    // 2. FORM TAMBAH MURID
    public function create()
    {
        $classes = SchoolClass::orderBy('class_name')->get();

        return view('admin.students.create', compact('classes'));
    }

    // 3. SIMPAN DATA MURID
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

    // 4. TAMPILKAN DETAIL MURID
    public function show(Student $student)
    {
        $student->load('schoolClass');

        return view('admin.students.show', compact('student'));
    }

    // 5. FORM EDIT MURID
    public function edit(Student $student)
    {
        $classes = SchoolClass::orderBy('class_name')->get();

        return view('admin.students.edit', compact('student', 'classes'));
    }

    // 6. UPDATE DATA MURID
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

    // 7. HAPUS DATA MURID
    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('admin.students.index')
            ->with('success', 'Data murid berhasil dihapus.');
    }

    // 8. EXPORT DATA MURID KE EXCEL
    public function export()
    {
        $students = Student::with('schoolClass')
            ->orderBy('name')
            ->get();

        $filename = 'Data-Siswa-SIAKAD.xls';

        $headers = [
            'Content-Type'        => 'application/vnd.ms-excel; charset=utf-8',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
            'Pragma'              => 'no-cache',
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
            'Expires'             => '0',
        ];

        $callback = function () use ($students) {
            // Semua sel (judul dan isi) rata tengah, horizontal dan vertikal
            $tengah = 'text-align: center; vertical-align: middle;';
            $judul  = ['NIS', 'Nama Siswa', 'Jenis Kelamin', 'Tanggal Lahir', 'Alamat', 'Kelas', 'Status Siswa'];

            echo '<html xmlns:x="urn:schemas-microsoft-com:office:excel">';
            echo '<head><meta http-equiv="Content-Type" content="text/html; charset=utf-8"></head>';
            echo '<body>';
            echo '<table border="1" style="border-collapse: collapse; width: 100%;">';

            echo '<thead><tr style="background-color: #1E325C; color: #ffffff; font-weight: bold;">';
            foreach ($judul as $j) {
                echo '<th style="padding: 8px; ' . $tengah . '">' . $j . '</th>';
            }
            echo '</tr></thead>';

            echo '<tbody>';

            foreach ($students as $student) {
                $tanggal = $student->birth_date
                    ? Carbon::parse($student->birth_date)->format('Y-m-d')
                    : '-';

                echo '<tr>';
                echo '<td style="padding: 6px; ' . $tengah . ' mso-number-format:\@;">' . e($student->nis) . '</td>';
                echo '<td style="padding: 6px; ' . $tengah . '">' . e($student->name) . '</td>';
                echo '<td style="padding: 6px; ' . $tengah . '">' . e($student->gender) . '</td>';
                echo '<td style="padding: 6px; ' . $tengah . ' mso-number-format:\@;">' . e($tanggal) . '</td>';
                echo '<td style="padding: 6px; ' . $tengah . '">' . e($student->address ?? '-') . '</td>';
                echo '<td style="padding: 6px; ' . $tengah . '">' . e($student->schoolClass->class_name ?? '-') . '</td>';
                echo '<td style="padding: 6px; ' . $tengah . '">' . e(ucfirst((string) $student->status)) . '</td>';
                echo '</tr>';
            }

            echo '</tbody></table>';
            echo '</body></html>';
        };

        return response()->stream($callback, 200, $headers);
    }

    // 9. DOWNLOAD TEMPLATE IMPORT
    public function downloadTemplate()
    {
        $excel = self::EXCEL_FACADE;
        $exportClass = self::TEMPLATE_EXPORT;

        // Pakai template Excel bawaan jika paket Laravel Excel terpasang
        if (class_exists($excel) && class_exists($exportClass)) {
            return $excel::download(new $exportClass(), 'template_siswa_SIAKAD.xlsx');
        }

        // Cadangan: template CSV sederhana
        $callback = function () {
            echo "\xEF\xBB\xBF"; // agar Excel membaca UTF-8
            echo "NIS;Nama Murid;Jenis Kelamin (L/P);Tanggal Lahir (YYYY-MM-DD);Alamat\r\n";
            echo "12345;Contoh Nama;L;2010-05-17;Jl. Contoh No. 1\r\n";
        };

        return response()->stream($callback, 200, [
            'Content-Type'        => 'text/csv; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="template_siswa_SIAKAD.csv"',
        ]);
    }

    // 10. IMPORT DATA MURID (XLSX / XLS / CSV)
    public function import(Request $request)
    {
        $validated = $request->validate([
            'class_id' => 'required|exists:classes,id',
            'file'     => 'required|file|mimes:xlsx,xls,csv,txt|max:5120',
        ], [
            'class_id.required' => 'Silakan pilih kelas tujuan.',
            'class_id.exists'   => 'Kelas yang dipilih tidak ditemukan.',
            'file.required'     => 'Silakan pilih file Excel terlebih dahulu.',
            'file.mimes'        => 'File harus berformat XLSX, XLS, atau CSV.',
            'file.max'          => 'Ukuran file maksimal 5 MB.',
        ]);

        $classId = (int) $validated['class_id'];
        $excel = self::EXCEL_FACADE;
        $importClass = self::IMPORT_CLASS;

        try {
            // Cara utama: paket Laravel Excel + App\Imports\StudentImport
            if (class_exists($excel) && class_exists($importClass)) {
                $excel::import(new $importClass($classId), $request->file('file'));

                return redirect()->route('admin.students.index')
                    ->with('success', 'Data siswa berhasil diimpor.');
            }

            // Cadangan: dibaca manual tanpa paket tambahan
            $ext  = strtolower($request->file('file')->getClientOriginalExtension());
            $rows = $this->readRows($request->file('file')->getRealPath(), $ext);

            [$imported, $skipped] = $this->saveRows($rows, $classId);

            return redirect()->route('admin.students.index')
                ->with('success', "Import selesai! {$imported} data berhasil diproses dan {$skipped} data dilewati.");

        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();

        } catch (\Throwable $e) {
            // Pesan validasi per baris dari Laravel Excel (jika ada)
            if (method_exists($e, 'failures')) {
                $pesan = collect($e->failures())
                    ->map(fn ($f) => 'Baris ' . $f->row() . ': ' . implode(', ', $f->errors()))
                    ->take(5)
                    ->implode(' | ');

                return back()->withErrors(['file' => $pesan])->withInput();
            }

            report($e);

            return back()->withErrors([
                'file' => 'Terjadi kesalahan saat membaca file. Periksa kembali format dan isi Excel.',
            ])->withInput();
        }
    }

    /**
     * Simpan baris data murid. Kolom: NIS, Nama, Jenis Kelamin, Tanggal Lahir, Alamat.
     * Baris pertama dianggap judul kolom dan dilewati.
     */
    private function saveRows(array $rows, int $classId): array
    {
        $imported = 0;
        $skipped  = 0;

        array_shift($rows); // lewati judul kolom

        DB::transaction(function () use ($rows, $classId, &$imported, &$skipped) {
            foreach ($rows as $row) {
                $row = array_map(fn ($v) => trim((string) $v), $row);

                if (count(array_filter($row, fn ($v) => $v !== '')) === 0) {
                    continue; // baris kosong
                }

                $nis       = preg_replace('/^\xEF\xBB\xBF/', '', $row[0] ?? '');
                $nama      = $row[1] ?? '';
                $gender    = strtoupper(substr($row[2] ?? '', 0, 1)); // L / P / Laki-laki / Perempuan
                $birthDate = $row[3] ?? '';
                $address   = $row[4] ?? '';

                if ($nis === '' || $nama === '' || ! in_array($gender, ['L', 'P'], true)) {
                    $skipped++;
                    continue;
                }

                if ($birthDate !== '') {
                    try {
                        // Tanggal dari Excel bisa berupa angka seri (mis. 40315)
                        $birthDate = is_numeric($birthDate)
                            ? Carbon::create(1899, 12, 30)->addDays((int) $birthDate)->format('Y-m-d')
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

                if (! $student->exists) {
                    $student->status = 'aktif';
                }

                $student->save();
                $imported++;
            }
        });

        return [$imported, $skipped];
    }

    /** Baca isi file CSV atau XLSX menjadi array baris. */
    private function readRows(string $path, string $ext): array
    {
        if (in_array($ext, ['csv', 'txt'], true)) {
            $handle = fopen($path, 'r');

            if (! $handle) {
                throw ValidationException::withMessages(['file' => 'File tidak dapat dibaca.']);
            }

            $first     = (string) fgets($handle);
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
            'file' => 'Format file ini belum didukung di server. Simpan file sebagai .xlsx atau .csv lalu coba lagi.',
        ]);
    }

    /** Pembaca XLSX sederhana (lembar pertama) tanpa paket tambahan. */
    private function readXlsx(string $path): array
    {
        $zip = new \ZipArchive();

        if ($zip->open($path) !== true) {
            throw ValidationException::withMessages(['file' => 'File Excel tidak dapat dibuka.']);
        }

        $shared = [];
        $sharedXml = $zip->getFromName('xl/sharedStrings.xml');
        if ($sharedXml !== false) {
            $sx = simplexml_load_string($sharedXml);
            foreach ($sx->si as $si) {
                $text = '';
                foreach ($si->xpath('.//*[local-name()="t"]') as $t) {
                    $text .= (string) $t;
                }
                $shared[] = $text;
            }
        }

        $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
        $zip->close();

        if ($sheetXml === false) {
            throw ValidationException::withMessages(['file' => 'Lembar data di file Excel tidak ditemukan.']);
        }

        $rows  = [];
        $sheet = simplexml_load_string($sheetXml);

        foreach ($sheet->sheetData->row as $row) {
            $data = [];

            foreach ($row->c as $cell) {
                // Ubah huruf kolom (A, B, ..., AA) menjadi indeks angka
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
                    $value = (string) $cell->is->t;
                } else {
                    $value = (string) $cell->v;
                }

                $data[$index] = $value;
            }

            if ($data) {
                $max = max(array_keys($data));
                $rows[] = array_map(fn ($i) => $data[$i] ?? '', range(0, $max));
            }
        }

        return $rows;
    }
}