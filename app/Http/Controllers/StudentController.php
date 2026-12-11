<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\SchoolClass;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    // Menampilkan daftar siswa
    public function index(Request $request)
    {
        $students = Student::with('schoolClass')
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nis', 'like', "%{$search}%")
                      ->orWhere('name', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('students.index', compact('students'));
    }

    // Menampilkan form tambah siswa
    public function create()
    {
        $classes = SchoolClass::orderBy('class_name')->get();

        return view('students.create', compact('classes'));
    }

    // Menyimpan data siswa baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nis' => 'required|string|max:30|unique:students,nis',
            'name' => 'required|string|max:100',
            'gender' => 'required|in:L,P',
            'birth_date' => 'nullable|date|before_or_equal:today',
            'address' => 'nullable|string',
            'class_id' => 'required|exists:classes,id',
            'status' => 'required|in:aktif,berhenti,alumni',
        ]);

        Student::create($validated);

        return redirect()
            ->route('admin.students.index')
            ->with('success', 'Data siswa berhasil ditambahkan.');
    }

    // Menampilkan detail siswa
    public function show($id)
    {
        $student = Student::with('schoolClass')->findOrFail($id);

        return view('students.show', compact('student'));
    }

    // Menampilkan form edit siswa
    public function edit($id)
    {
        $student = Student::findOrFail($id);
        $classes = SchoolClass::orderBy('class_name')->get();

        return view('students.edit', compact('student', 'classes'));
    }

    // Memperbarui data siswa
    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);

        $validated = $request->validate([
            'nis' => [
                'required',
                'string',
                'max:30',
                Rule::unique('students', 'nis')->ignore($student->id),
            ],
            'name' => 'required|string|max:100',
            'gender' => 'required|in:L,P',
            'birth_date' => 'nullable|date|before_or_equal:today',
            'address' => 'nullable|string',
            'class_id' => 'required|exists:classes,id',
            'status' => 'required|in:aktif,berhenti,alumni',
        ]);

        $student->update($validated);

        return redirect()
            ->route('admin.students.index')
            ->with('success', 'Data siswa berhasil diperbarui.');
    }

    // Menghapus data siswa
    public function destroy($id)
    {
        $student = Student::findOrFail($id);
        $student->delete();

        return redirect()
            ->route('admin.students.index')
            ->with('success', 'Data siswa berhasil dihapus.');
    }
}
