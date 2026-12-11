<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\SchoolClass;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
<<<<<<< HEAD
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class StudentController extends Controller
{
    // 1. TAMPILKAN DATA MURID + PENCARIAN
=======
use App\Exports\StudentTemplateExport;
use App\Imports\StudentImport;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Facades\Excel;

class StudentController extends Controller
{
>>>>>>> 0968a7ec836d6a4c58879bd0cc1e70f19737768d
    public function index(Request $request)
    {
        $search = $request->search;

        $students = Student::with('schoolClass')
<<<<<<< HEAD
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nis', 'like', "%{$search}%")
                      ->orWhere('name', 'like', "%{$search}%")
                      ->orWhereHas('schoolClass', function ($class) use ($search) {
                          $class->where('class_name', 'like', "%{$search}%");
                      });
=======
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nis', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%");
>>>>>>> 0968a7ec836d6a4c58879bd0cc1e70f19737768d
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

<<<<<<< HEAD
    // 3. SIMPAN DATA MURID
=======
    public function downloadTemplate()
    {
        return Excel::download(
            new StudentTemplateExport(),
            'template_siswa_SIAKAD.xlsx'
        );
    }

    public function import(Request $request)
    {
        // Validasi kelas dan file Excel.
        $validated = $request->validate([
            'class_id' => 'required|exists:classes,id',
            'file' => [
                'required',
                'file',
                'mimes:xlsx,xls,csv',
                'max:5120',
            ],
        ], [
            'class_id.required' => 'Silakan pilih kelas tujuan.',
            'class_id.exists' => 'Kelas yang dipilih tidak ditemukan.',
            'file.required' => 'Silakan pilih file Excel terlebih dahulu.',
            'file.mimes' => 'File harus berformat XLSX, XLS, atau CSV.',
            'file.max' => 'Ukuran file maksimal 5 MB.',
        ]);

        try {
            Excel::import(
                new StudentImport((int) $validated['class_id']),
                $request->file('file')
            );

            return redirect()
                ->route('admin.students.index')
                ->with('success', 'Data siswa berhasil diimpor.');

        } catch (ValidationException $e) {
            return redirect()
                ->back()
                ->withErrors($e->errors())
                ->withInput();

        } catch (\Throwable $e) {
            report($e);

            return redirect()
                ->back()
                ->withErrors([
                    'file' => 'Terjadi kesalahan saat membaca file. Periksa kembali format dan isi Excel.',
                ])
                ->withInput();
        }
    }

>>>>>>> 0968a7ec836d6a4c58879bd0cc1e70f19737768d
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nis' => 'required|string|max:30|unique:students,nis',
            'name' => 'required|string|max:100',
            'gender' => 'required|in:L,P',
            'birth_date' => 'nullable|date',
            'address' => 'nullable|string',
            'class_id' => 'required|exists:classes,id',
            'status' => 'required|in:aktif,berhenti,alumni',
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
            'name' => 'required|string|max:100',
            'gender' => 'required|in:L,P',
            'birth_date' => 'nullable|date',
            'address' => 'nullable|string',
            'class_id' => 'required|exists:classes,id',
            'status' => 'required|in:aktif,berhenti,alumni',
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
            'Content-Type' => 'application/vnd.ms-excel; charset=utf-8',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () use ($students) {
            echo '<html xmlns:x="urn:schemas-microsoft-com:office:excel">';
            echo '<head><meta http-equiv="Content-Type" content="text/html; charset=utf-8"></head>';
            echo '<body>';
            echo '<table border="1" style="border-collapse: collapse; width: 100%;">';

            echo '<thead>
                    <tr style="background-color: #1E325C; color: #ffffff; font-weight: bold;">
                        <th style="padding: 8px;">NIS</th>
                        <th style="padding: 8px;">Nama Siswa</th>
                        <th style="padding: 8px;">Jenis Kelamin</th>
                        <th style="padding: 8px;">Tanggal Lahir</th>
                        <th style="padding: 8px;">Alamat</th>
<<<<<<< HEAD
                        <th style="padding: 8px;">Kelas</th>
=======
                        <th style="padding: 8px;">ID Kelas</th>
                        <th style="padding: 8px;">Status Siswa</th>
>>>>>>> 0968a7ec836d6a4c58879bd0cc1e70f19737768d
                    </tr>
                </thead>';

            echo '<tbody>';

            foreach ($students as $student) {
                echo '<tr>';

                echo '<td style="padding: 6px; mso-number-format:\@;">' . e($student->nis) . '</td>';
                echo '<td style="padding: 6px;">' . e($student->name) . '</td>';
                echo '<td style="padding: 6px;">' . e($student->gender) . '</td>';
                echo '<td style="padding: 6px; mso-number-format:\@;">' . e($student->birth_date) . '</td>';
                echo '<td style="padding: 6px;">' . e($student->address) . '</td>';
<<<<<<< HEAD
                echo '<td style="padding: 6px;">' . e($student->schoolClass->class_name ?? '-') . '</td>';

=======
                echo '<td style="padding: 6px;">' . e($student->class_id) . '</td>';
                echo '<td style="padding: 6px;">' . e(ucfirst($student->status)) . '</td>';
>>>>>>> 0968a7ec836d6a4c58879bd0cc1e70f19737768d
                echo '</tr>';
            }

            echo '</tbody></table>';
            echo '</body></html>';
        };

        return response()->stream($callback, 200, $headers);
    }

    // 9. IMPORT DATA MURID DARI CSV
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

        $delimiter = str_contains($lines[0], ';') ? ';' : ',';

        $file = fopen($path, 'r');

        // Lewati baris header
        fgetcsv($file, 0, $delimiter);

        $imported = 0;
        $skipped = 0;

        DB::transaction(function () use (
            $file,
            $delimiter,
            &$imported,
            &$skipped
        ) {
            while (($row = fgetcsv($file, 0, $delimiter)) !== false) {

                if (count($row) < 6) {
                    $skipped++;
                    continue;
                }

                $nis = trim($row[0]);
                $nama = trim($row[1]);
                $gender = strtoupper(trim($row[2]));
                $birthDate = trim($row[3]);
                $address = trim($row[4]);
                $className = trim($row[5]);

                // Validasi data wajib
                if (
                    $nis === '' ||
                    $nama === '' ||
                    !in_array($gender, ['L', 'P']) ||
                    $className === ''
                ) {
                    $skipped++;
                    continue;
                }

                // Cari kelas berdasarkan nama kelas
                $class = SchoolClass::where('class_name', $className)
                    ->first();

                if (!$class) {
                    $skipped++;
                    continue;
                }

                // Periksa tanggal lahir jika diisi
                if ($birthDate !== '') {
                    try {
                        $birthDate = Carbon::parse($birthDate)->format('Y-m-d');
                    } catch (\Exception $e) {
                        $skipped++;
                        continue;
                    }
                } else {
                    $birthDate = null;
                }

                // Simpan atau perbarui berdasarkan NIS
                Student::updateOrCreate(
                    ['nis' => $nis],
                    [
                        'name' => $nama,
                        'gender' => $gender,
                        'birth_date' => $birthDate,
                        'address' => $address !== '' ? $address : null,
                        'class_id' => $class->id,
                    ]
                );

                $imported++;
            }
        });

        fclose($file);

        return redirect()->route('admin.students.index')
            ->with(
                'success',
                "Import selesai! {$imported} data berhasil diproses dan {$skipped} data dilewati."
            );
    }
}
