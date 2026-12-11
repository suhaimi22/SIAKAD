<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class GuruController extends Controller
{
    // 1. TAMPILKAN DATA (Menggabungkan tabel users & teachers)
    public function index(Request $request)
    {
        $search = $request->search;

        $gurus = User::with('teacher')
            ->where('role', 'guru')
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhereHas('teacher', function ($q) use ($search) {
                          $q->where('nip', 'like', "%{$search}%");
                      });
            })
            ->latest()
            ->paginate(10);

        return view('admin.guru.index', compact('gurus'));
    }

    // 2. TAMBAH GURU BARU (Simpan ke users + teachers sekaligus)
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'nip'      => 'nullable|string|max:50',
        ]);

        DB::transaction(function () use ($request) {
            // Simpan akun login di tabel users
            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'password' => Hash::make($request->password),
                'role'     => 'guru',
            ]);

            // Langsung simpan profil & NIP di tabel teachers
            Teacher::create([
                'user_id' => $user->id,
                'nip'     => $request->nip,
                'name'    => $request->name,
            ]);
        });

        return redirect()->route('admin.guru.index')
            ->with('success', 'Data guru dan akun berhasil ditambahkan!');
    }

    // 3. EDIT GURU (Update tabel users + teachers sekaligus)
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'nip'   => 'nullable|string|max:50',
        ]);

        DB::transaction(function () use ($request, $user) {
            $user->name  = $request->name;
            $user->email = $request->email;
            if ($request->filled('password')) {
                $user->password = Hash::make($request->password);
            }
            $user->save();

            // Update atau buat profil di tabel teachers jika belum ada
            Teacher::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'nip'  => $request->nip,
                    'name' => $request->name,
                ]
            );
        });

        return redirect()->route('admin.guru.index')
            ->with('success', 'Data guru berhasil diperbarui!');
    }

    // 4. HAPUS GURU (Hapus dari teachers & users sekaligus)
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        DB::transaction(function () use ($user) {
            Teacher::where('user_id', $user->id)->delete();
            $user->delete();
        });

        return redirect()->route('admin.guru.index')
            ->with('success', 'Data guru berhasil dihapus!');
    }

    // 5. EXPORT & IMPORT EXCEL (Sudah sinkron ke kedua tabel)
    public function export()
    {
        $gurus = User::with('teacher')->where('role', 'guru')->get();
<<<<<<< HEAD

        // Baris data: header + isi. Semua sel ditulis sebagai TEKS,
        // sehingga NIP tidak berubah menjadi 2.21013E+12
        $rows = [['NIP', 'Nama Lengkap', 'Email']];
        foreach ($gurus as $guru) {
            $nip = $guru->teacher->nip ?? null;

            $rows[] = [
                ($nip !== null && $nip !== '') ? (string) $nip : '-',
                (string) $guru->name,
                (string) $guru->email,
            ];
        }

        // Susun isi sheet (XLSX)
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
                $style = ($r === 1) ? 2 : 1; // 2 = header (tebal + tengah), 1 = isi (tengah)
                $sheet .= '<c r="' . $ref . '" s="' . $style . '" t="inlineStr"><is><t xml:space="preserve">'
                    . htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8')
                    . '</t></is></c>';
            }
            $sheet .= '</row>';
        }
        $sheet .= '</sheetData></worksheet>';
=======
        $filename = 'Data-Guru-SIAKAD.xls';

        $headers = [
            'Content-Type'        => 'application/vnd.ms-excel; charset=utf-8',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
            'Pragma'              => 'no-cache',
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
            'Expires'             => '0',
        ];

        $callback = function () use ($gurus) {
            echo '<html xmlns:x="urn:schemas-microsoft-com:office:excel">';
            echo '<head><meta http-equiv="Content-Type" content="text/html; charset=utf-8"></head>';
            echo '<body>';
            echo '<table border="1" style="border-collapse: collapse; width: 100%;">';
            echo '<thead>
                    <tr style="background-color: #1E325C; color: #ffffff; font-weight: bold;">
                        <th style="padding: 8px;">NIP</th>
                        <th style="padding: 8px;">Nama Lengkap</th>
                        <th style="padding: 8px;">Email</th>
                    </tr>
                </thead>';
            echo '<tbody>';

            foreach ($gurus as $guru) {
                $nip = $guru->teacher->nip ?? ($guru->nip ?? '-');
                echo '<tr>';
                // Tanda petik satu atau mso-number-format:\@ mencegah NIP panjang berubah jadi angka ilmiah (E+17) di Excel
                echo '<td style="padding: 6px; mso-number-format:\@;">' . e($nip) . '</td>';
                echo '<td style="padding: 6px;">' . e($guru->name) . '</td>';
                echo '<td style="padding: 6px;">' . e($guru->email) . '</td>';
                echo '</tr>';
            }

            echo '</tbody></table>';
            echo '</body></html>';
        };
>>>>>>> 5319f7f624feb37f8fb1ad3620fd5d66b9849728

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

        // Gaya sel: posisi tengah (horizontal & vertikal), header tebal, format teks
        $styles = $xmlHead
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<fonts count="2">'
            . '<font><sz val="11"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="11"/><name val="Calibri"/></font>'
            . '</fonts>'
            . '<fills count="2"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill></fills>'
            . '<borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="3">'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            . '<xf numFmtId="49" fontId="0" fillId="0" borderId="0" xfId="0" applyNumberFormat="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="49" fontId="1" fillId="0" borderId="0" xfId="0" applyNumberFormat="1" applyFont="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '</cellXfs>'
            . '<cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles>'
            . '</styleSheet>';

        // Bungkus menjadi file .xlsx (butuh ekstensi PHP zip, aktif di XAMPP)
        $tmp = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'guru_' . uniqid() . '.xlsx';

        $zip = new \ZipArchive();
        $zip->open($tmp, \ZipArchive::CREATE);
        $zip->addFromString('[Content_Types].xml', $contentTypes);
        $zip->addFromString('_rels/.rels', $rootRels);
        $zip->addFromString('xl/workbook.xml', $workbook);
        $zip->addFromString('xl/_rels/workbook.xml.rels', $workbookRels);
        $zip->addFromString('xl/worksheets/sheet1.xml', $sheet);
        $zip->addFromString('xl/styles.xml', $styles);
        $zip->close();

        // Bersihkan output yang tidak sengaja keluar sebelum file (spasi, notice, dll)
        // karena sedikit saja teks tambahan akan merusak file .xlsx
        while (ob_get_level() > 0) {
            ob_end_clean();
        }

        return response()->download($tmp, 'data-guru.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }
<<<<<<< HEAD

    public function import(Request $request)
    {
        $request->validate(['file' => 'required|mimes:csv,txt']);

        $path = $request->file('file')->getRealPath();
        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $delimiter = str_contains($lines[0] ?? '', ';') ? ';' : ',';

        $file = fopen($path, 'r');
        fgetcsv($file, 1000, $delimiter);

        while (($row = fgetcsv($file, 1000, $delimiter)) !== false) {
            if (count($row) < 3 || empty(trim($row[2]))) continue;

            $nip   = trim($row[0]);
            $nama  = trim($row[1]);
            $email = trim($row[2]);

            $user = User::updateOrCreate(
                ['email' => $email],
                [
                    'name'     => $nama,
                    'role'     => 'guru',
                    'password' => bcrypt('password123'),
                ]
            );

            Teacher::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'nip'  => ($nip !== '' && $nip !== '-') ? $nip : null,
                    'name' => $nama,
                ]
            );
        }
        fclose($file);

        return back()->with('success', 'Data guru berhasil diimport!');
    }
=======
>>>>>>> 5319f7f624feb37f8fb1ad3620fd5d66b9849728
}