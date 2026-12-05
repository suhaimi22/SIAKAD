<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use Illuminate\Support\Facades\Auth;

class GuruKelasController extends Controller
{
    // Menampilkan kelas yang diajar oleh Guru Mapel
    public function index()
    {
        $teacher = Auth::user()?->teacher;

        if (!$teacher) {
            return view('guru.kelas.index', [
                'teacher' => null,
                'classes' => collect(),
            ]);
        }

        // Mengambil kelas berdasarkan jadwal mengajar guru
        $classes = SchoolClass::whereHas('schedules', function ($query) use ($teacher) {
            $query->where('teacher_id', $teacher->id);
        })
        ->withCount('students')
        ->orderBy('class_name')
        ->get();

        return view('guru.kelas.index', compact(
            'teacher',
            'classes'
        ));
    }

    // Menampilkan siswa dalam kelas yang diajar guru
    public function show($id)
    {
        $teacher = Auth::user()?->teacher;

        if (!$teacher) {
            abort(403, 'Data guru tidak ditemukan.');
        }

        // Memastikan guru memang mengajar kelas tersebut
        $schoolClass = SchoolClass::whereHas('schedules', function ($query) use ($teacher) {
            $query->where('teacher_id', $teacher->id);
        })
        ->with('students')
        ->findOrFail($id);

        $students = $schoolClass->students()
            ->orderBy('name')
            ->get();

        return view('guru.kelas.show', compact(
            'schoolClass',
            'students'
        ));
    }
}
