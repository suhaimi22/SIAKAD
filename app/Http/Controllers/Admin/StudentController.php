<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\SchoolClass;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Exports\StudentTemplateExport;
use App\Imports\StudentImport;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Facades\Excel;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $students = Student::with('schoolClass')
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nis', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->get();

        $classes = SchoolClass::orderBy('class_name')->get();

        return view('admin.students.index', compact('students', 'classes'));
    }

    public function create()
    {
        $classes = SchoolClass::orderBy('class_name')->get();

        return view('admin.students.create', compact('classes'));
    }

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

    public function show(Student $student)
    {
        $student->load('schoolClass');

        return view('admin.students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        $classes = SchoolClass::orderBy('class_name')->get();

        return view('admin.students.edit', compact('student', 'classes'));
    }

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

    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('admin.students.index')
            ->with('success', 'Data murid berhasil dihapus.');
    }

        public function export()
    {
        $students = Student::with('schoolClass')->get();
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

            echo '<html xmlns:x="urn:schemas-microsoft-com:office:excel">';
            echo '<head><meta http-equiv="Content-Type" content="text/html; charset=utf-8"></head>';
            echo '<body>';
            echo '<table border="1" style="border-collapse: collapse; width: 100%;">';
            echo '<thead>
                    <tr style="background-color: #1E325C; color: #ffffff; font-weight: bold;">
                        <th style="padding: 8px; ' . $tengah . '">NIS</th>
                        <th style="padding: 8px; ' . $tengah . '">Nama Siswa</th>
                        <th style="padding: 8px; ' . $tengah . '">Jenis Kelamin</th>
                        <th style="padding: 8px; ' . $tengah . '">Tanggal Lahir</th>
                        <th style="padding: 8px; ' . $tengah . '">Alamat</th>
                        <th style="padding: 8px; ' . $tengah . '">ID Kelas</th>
                        <th style="padding: 8px; ' . $tengah . '">Status Siswa</th>
                    </tr>
                </thead>';
            echo '<tbody>';

            foreach ($students as $student) {
                echo '<tr>';
                echo '<td style="padding: 6px; ' . $tengah . ' mso-number-format:\@;">' . e($student->nis) . '</td>';
                echo '<td style="padding: 6px; ' . $tengah . '">' . e($student->name) . '</td>';
                echo '<td style="padding: 6px; ' . $tengah . '">' . e($student->gender) . '</td>';
                echo '<td style="padding: 6px; ' . $tengah . '">' . e($student->birth_date) . '</td>';
                echo '<td style="padding: 6px; ' . $tengah . '">' . e($student->address) . '</td>';
                echo '<td style="padding: 6px; ' . $tengah . '">' . e($student->class_id) . '</td>';
                echo '<td style="padding: 6px; ' . $tengah . '">' . e(ucfirst($student->status)) . '</td>';
                echo '</tr>';
            }

            echo '</tbody></table>';
            echo '</body></html>';
        };

        return response()->stream($callback, 200, $headers);
    }

}
