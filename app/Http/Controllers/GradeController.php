<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GradeController extends Controller
{
    public function index()
    {
        $teacher = Auth::user()->teacher;

        if (!$teacher) {
            abort(403, 'Data guru tidak ditemukan.');
        }

        $grades = Grade::with(['student.schoolClass', 'subject'])
            ->where('teacher_id', $teacher->id)
            ->latest()
            ->get();

        return view('guru.grades.index', compact('grades'));
    }

    public function create()
    {
        $teacher = Auth::user()->teacher;

        if (!$teacher) {
            abort(403, 'Data guru tidak ditemukan.');
        }

        $students = Student::with('schoolClass')->orderBy('name')->get();
        $subjects = Subject::orderBy('name')->get();

        return view('guru.grades.create', compact('students', 'subjects'));
    }

    public function store(Request $request)
    {
        $teacher = Auth::user()->teacher;

        if (!$teacher) {
            abort(403, 'Data guru tidak ditemukan.');
        }

        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'subject_id' => 'required|exists:subjects,id',
            'score' => 'required|numeric|min:0|max:100',
            'semester' => 'required|string|max:255',
            'academic_year' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $validated['teacher_id'] = $teacher->id;

        Grade::create($validated);

        return redirect()
            ->route('guru.grades.index')
            ->with('success', 'Nilai siswa berhasil disimpan.');
    }
}
