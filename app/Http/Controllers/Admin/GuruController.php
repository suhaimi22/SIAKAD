<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class GuruController extends Controller
{
    // 1. MENAMPILKAN DATA GURU
    public function index(Request $request)
    {
        $search = $request->search;

        $gurus = User::with('teacher')
            ->where('role', 'guru')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhereHas('teacher', function ($teacherQuery) use ($search) {
                            $teacherQuery->where('nip', 'like', "%{$search}%");
                        });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.guru.index', compact('gurus'));
    }

    // 2. FORM TAMBAH GURU
    public function create()
    {
        return view('admin.guru.create');
    }

    // 3. DETAIL GURU
    public function show($id)
    {
        // Jika halaman detail belum dibuat, arahkan ke halaman edit agar tidak error
        if (! view()->exists('admin.guru.show')) {
            return redirect()->route('admin.guru.edit', $id);
        }

        $teacher = User::with('teacher')
            ->where('role', 'guru')
            ->findOrFail($id);

        $profil = $teacher->teacher;

        // Gabungkan data profil dari tabel teachers agar bisa dipanggil langsung lewat $teacher
        $teacher->nip     = $profil->nip ?? '-';
        $teacher->phone   = $profil->phone ?? '-';
        $teacher->gender  = $profil->gender ?? '-';
        $teacher->address = $profil->address ?? '-';

        // Ambil jadwal hanya jika relasi schedules() ada di model Teacher
        $teacher->schedules = ($profil && method_exists($profil, 'schedules'))
            ? $profil->schedules
            : collect();

        return view('admin.guru.show', compact('teacher'));
    }

    // 4. FORM EDIT GURU
    public function edit($id)
    {
        $guru = User::with('teacher')
            ->where('role', 'guru')
            ->findOrFail($id);

        return view('admin.guru.edit', compact('guru'));
    }

    // 5. MENAMBAH GURU BARU
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'nip'      => 'nullable|string|max:50|unique:teachers,nip',
        ]);

        DB::transaction(function () use ($request) {
            // Membuat akun login
            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'password' => Hash::make($request->password),
                'role'     => 'guru',
            ]);

            // Membuat profil guru
            Teacher::create([
                'user_id' => $user->id,
                'nip'     => $request->nip ?: null,
                'name'    => $request->name,
            ]);
        });

        return redirect()->route('admin.guru.index')
            ->with('success', 'Data guru dan akun berhasil ditambahkan!');
    }

    // 6. MENGEDIT DATA GURU
    public function update(Request $request, $id)
    {
        $user = User::where('role', 'guru')->findOrFail($id);

        $teacher = Teacher::where('user_id', $user->id)->first();

        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'password' => 'nullable|string|min:6',
            'nip' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('teachers', 'nip')->ignore($teacher?->id),
            ],
        ]);

        DB::transaction(function () use ($request, $user) {
            // Update akun pengguna
            $user->name  = $request->name;
            $user->email = $request->email;

            if ($request->filled('password')) {
                $user->password = Hash::make($request->password);
            }

            $user->save();

            // Update atau membuat profil guru
            Teacher::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'nip'  => $request->nip ?: null,
                    'name' => $request->name,
                ]
            );
        });

        return redirect()->route('admin.guru.index')
            ->with('success', 'Data guru berhasil diperbarui!');
    }

    // 7. MENGHAPUS DATA GURU
    public function destroy($id)
    {
        $user = User::where('role', 'guru')->findOrFail($id);

        DB::transaction(function () use ($user) {
            // Hapus profil guru
            Teacher::where('user_id', $user->id)->delete();

            // Hapus akun pengguna
            $user->delete();
        });

        return redirect()->route('admin.guru.index')
            ->with('success', 'Data guru berhasil dihapus!');
    }

    // 8. EXPORT DATA GURU KE EXCEL
    public function export()
    {
        if (! class_exists(\ZipArchive::class)) {
            return back()->with('error', 'Ekstensi PHP "zip" belum aktif di server, export Excel tidak bisa dibuat.');
        }

        $gurus = User::with('teacher')
            ->where('role', 'guru')
            ->orderBy('name')
            ->get();

        // Data dibuat sebagai teks agar NIP tidak berubah menjadi notasi ilmiah
        $rows = [
            ['NIP', 'Nama Lengkap', 'Email'],
        ];

        foreach ($gurus as $guru) {
            $nip = $guru->teacher->nip ?? null;

            $rows[] = [
                ($nip !== null && $nip !== '') ? (string) $nip : '-',
                (string) $guru->name,
                (string) $guru->email,
            ];
        }

        $sheet = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<cols>'
            . '<col min="1" max="1" width="24" customWidth="1"/>'
            . '<col min="2" max="2" width="32" customWidth="1"/>'
            . '<col min="3" max="3" width="34" customWidth="1"/>'
            . '</cols><sheetData>';

        foreach ($rows as $i => $row) {
            $r = $i + 1;

            $sheet .= '<row r="' . $r . '">';

            foreach ($row as $c => $value) {
                $ref   = chr(65 + $c) . $r;
                $style = ($r === 1) ? 2 : 1;

                $sheet .= '<c r="' . $ref . '" s="' . $style . '" t="inlineStr"><is><t xml:space="preserve">'
                    . htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8')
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
            . '<sheets><sheet name="Data Guru" sheetId="1" r:id="rId1"/></sheets>'
            . '</workbook>';

        $workbookRels = $xmlHead
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            . '</Relationships>';

        // Pengaturan tampilan Excel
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
        $tmp = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'guru_' . uniqid() . '.xlsx';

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

        return response()->download($tmp, 'data-guru.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    // 9. IMPORT DATA GURU DARI CSV
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,txt|max:5120',
        ]);

        $path = $request->file('file')->getRealPath();

        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        if (empty($lines)) {
            return back()->with('error', 'File CSV kosong!');
        }

        // Menentukan pemisah kolom
        $delimiter = str_contains($lines[0], ';') ? ';' : ',';

        $file = fopen($path, 'r');

        if (! $file) {
            return back()->with('error', 'File tidak dapat dibaca!');
        }

        // Melewati baris header
        fgetcsv($file, 0, $delimiter);

        $berhasil = 0;
        $dilewati = 0;

        try {
            DB::transaction(function () use ($file, $delimiter, &$berhasil, &$dilewati) {
                while (($row = fgetcsv($file, 0, $delimiter)) !== false) {

                    if (count($row) < 3 || trim($row[2] ?? '') === '') {
                        $dilewati++;
                        continue;
                    }

                    // Hapus BOM (karakter tak terlihat dari Excel) di kolom pertama
                    $nip   = trim(preg_replace('/^\xEF\xBB\xBF/', '', $row[0]));
                    $nama  = trim($row[1]);
                    $email = trim($row[2]);

                    if ($nama === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
                        $dilewati++;
                        continue;
                    }

                    $nipValue = ($nip !== '' && $nip !== '-') ? $nip : null;

                    // Cari akun berdasarkan email
                    $user = User::firstOrCreate(
                        ['email' => $email],
                        [
                            'name'     => $nama,
                            'password' => Hash::make('password123'),
                            'role'     => 'guru',
                        ]
                    );

                    // Lewati akun yang bukan guru (mis. admin dengan email sama)
                    if ($user->role !== 'guru') {
                        $dilewati++;
                        continue;
                    }

                    // Lewati jika NIP sudah dipakai guru lain
                    if ($nipValue && Teacher::where('nip', $nipValue)->where('user_id', '!=', $user->id)->exists()) {
                        $dilewati++;
                        continue;
                    }

                    // Update nama akun jika sudah ada
                    $user->name = $nama;
                    $user->save();

                    // Update atau buat profil guru
                    Teacher::updateOrCreate(
                        ['user_id' => $user->id],
                        [
                            'nip'  => $nipValue,
                            'name' => $nama,
                        ]
                    );

                    $berhasil++;
                }
            });
        } catch (\Throwable $e) {
            report($e);

            return back()->with('error', 'Import gagal: ' . $e->getMessage());
        } finally {
            fclose($file);
        }

        $pesan = "{$berhasil} data guru berhasil diimport.";

        if ($dilewati > 0) {
            $pesan .= " {$dilewati} baris dilewati (data kosong, email tidak valid, atau NIP sudah dipakai).";
        }

        return redirect()->route('admin.guru.index')->with('success', $pesan);
    }
}