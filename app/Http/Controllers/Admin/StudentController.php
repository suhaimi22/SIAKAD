<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\SchoolClass;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::with('schoolClass')
            ->latest()
            ->get();

        return view('admin.students.index', compact('students'));
    }

    public function create()
    {
        $classes = SchoolClass::orderBy('class_name')->get();

        return view('admin.students.create', compact('classes'));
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
        $students = Student::all();
        $filename = 'data-siswa.csv';

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () use ($students) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF)); // Agar rapi di Excel
            fputcsv($file, ['NIS', 'Nama Siswa', 'Jenis Kelamin', 'Tanggal Lahir', 'Alamat', 'ID Kelas'], ';');

            foreach ($students as $student) {
                fputcsv($file, [
                    $student->nis,
                    $student->name,
                    $student->gender,
                    $student->birth_date,
                    $student->address,
                    $student->class_id,
                ], ';');
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function import(Request $request)
    {
        $request->validate(['file' => 'required|mimes:csv,txt']);

        $path = $request->file('file')->getRealPath();
        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $delimiter = str_contains($lines[0] ?? '', ';') ? ';' : ',';

        $file = fopen($path, 'r');
        fgetcsv($file, 1000, $delimiter); // Lewati baris judul

        while (($row = fgetcsv($file, 1000, $delimiter)) !== false) {
            if (count($row) < 2 || empty(trim($row[0]))) continue;

            Student::updateOrCreate(
                ['nis' => trim($row[0])],
                [
                    'name'       => trim($row[1]),
                    'gender'     => trim($row[2] ?? 'L') ?: 'L',
                    'birth_date' => trim($row[3] ?? '') ?: null,
                    'address'    => trim($row[4] ?? '') ?: null,
                    'class_id'   => trim($row[5] ?? '') ?: null,
                ]
            );
        }
        fclose($file);

        return back()->with('success', 'Data siswa berhasil diimport!');
    }

}
