<?php

namespace App\Http\Controllers;

use App\Models\GradeComponent;
use App\Models\GradeDetail;
use App\Models\GradeFinalization;
use App\Models\Schedule;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class GradeController extends Controller
{
    /**
     * Menampilkan kelompok penilaian milik guru.
     */
    public function index()
    {
        $teacher = Auth::user()?->teacher;

        if (!$teacher) {
            abort(403, 'Data guru tidak ditemukan.');
        }

        $components = GradeComponent::with([
            'schoolClass.students',
            'subject',
            'details',
        ])
            ->where('teacher_id', $teacher->id)
            ->orderByDesc('created_at')
            ->get();

        // Periksa apakah masih ada siswa yang belum dinilai.
        foreach ($components as $component) {
            $students = $component->schoolClass?->students ?? collect();

            $hasUnassessedStudents = $students->contains(function ($student) use ($component) {
                $detail = $component->details
                    ->firstWhere('student_id', $student->id);

                // Belum memiliki data atau status pending berarti belum dinilai.
                return !$detail || $detail->status === 'pending';
            });

            $component->has_unassessed_students = $hasUnassessedStudents;
        }

        $groups = $components
            ->groupBy(function ($component) {
                return implode('|', [
                    $component->class_id,
                    $component->subject_id,
                    $component->semester,
                    $component->academic_year,
                ]);
            })
            ->map(function ($items) {
                $first = $items->first();

                return (object) [
                    'class_id' => $first->class_id,
                    'subject_id' => $first->subject_id,
                    'schoolClass' => $first->schoolClass,
                    'subject' => $first->subject,
                    'semester' => $first->semester,
                    'academic_year' => $first->academic_year,
                    'components' => $items,
                    'total_components' => $items->count(),
                ];
            })
            ->values();

        return view('guru.grades.index', compact('groups'));
    }

    /**
     * Menampilkan formulir pembuatan komponen penilaian.
     */
    public function create()
    {
        $teacher = Auth::user()?->teacher;

        if (!$teacher) {
            abort(403, 'Data guru tidak ditemukan.');
        }

        $assignments = Schedule::with([
            'schoolClass',
            'subject',
        ])
            ->where('teacher_id', $teacher->id)
            ->get()
            ->unique(function ($schedule) {
                return $schedule->class_id . '-' . $schedule->subject_id;
            })
            ->values();

        return view('guru.grades.create', compact('assignments'));
    }

    /**
     * Menyimpan komponen penilaian baru.
     */
    public function store(Request $request)
    {
        $teacher = Auth::user()?->teacher;

        if (!$teacher) {
            abort(403, 'Data guru tidak ditemukan.');
        }

        $validated = $request->validate([
            'class_id' => 'required|integer|exists:classes,id',
            'subject_id' => 'required|integer|exists:subjects,id',
            'name' => 'required|string|max:255',
            'type' => 'required|in:tugas,uts,uas',
            'weight' => 'required|numeric|min:0|max:100',
            'semester' => 'required|in:Ganjil,Genap',
            'academic_year' => [
                'required',
                'string',
                'max:20',
                'regex:/^\d{4}\/\d{4}$/',
            ],
        ], [
            'academic_year.regex' => 'Format tahun ajaran harus seperti 2026/2027.',
        ]);

        $hasAssignment = Schedule::where('teacher_id', $teacher->id)
            ->where('class_id', $validated['class_id'])
            ->where('subject_id', $validated['subject_id'])
            ->exists();

        if (!$hasAssignment) {
            abort(403, 'Anda tidak memiliki akses untuk mengelola nilai kelas dan mata pelajaran tersebut.');
        }

        $finalized = GradeFinalization::where('class_id', $validated['class_id'])
            ->where('teacher_id', $teacher->id)
            ->where('subject_id', $validated['subject_id'])
            ->where('semester', $validated['semester'])
            ->where('academic_year', $validated['academic_year'])
            ->where('status', 'finalized')
            ->exists();

        if ($finalized) {
            throw ValidationException::withMessages([
                'class_id' => 'Nilai kelompok ini sudah difinalisasi dan dikunci.',
            ]);
        }

        if (in_array($validated['type'], ['uts', 'uas'], true)) {
            $alreadyExists = GradeComponent::where('class_id', $validated['class_id'])
                ->where('teacher_id', $teacher->id)
                ->where('subject_id', $validated['subject_id'])
                ->where('semester', $validated['semester'])
                ->where('academic_year', $validated['academic_year'])
                ->where('type', $validated['type'])
                ->exists();

            if ($alreadyExists) {
                throw ValidationException::withMessages([
                    'type' => strtoupper($validated['type']) . ' sudah dibuat untuk kelompok penilaian ini.',
                ]);
            }
        }

        GradeComponent::create([
            'class_id' => $validated['class_id'],
            'teacher_id' => $teacher->id,
            'subject_id' => $validated['subject_id'],
            'name' => $validated['name'],
            'type' => $validated['type'],
            'weight' => $validated['weight'],
            'semester' => $validated['semester'],
            'academic_year' => $validated['academic_year'],
        ]);

        return redirect()
            ->route('guru.grades.index')
            ->with('success', 'Komponen penilaian berhasil ditambahkan.');
    }

    /**
     * Menampilkan daftar siswa untuk satu komponen penilaian.
     */
    public function show($componentId)
    {
        $teacher = Auth::user()?->teacher;

        if (!$teacher) {
            abort(403, 'Data guru tidak ditemukan.');
        }

        $component = GradeComponent::with([
            'schoolClass',
            'subject',
            'details',
        ])
            ->where('teacher_id', $teacher->id)
            ->findOrFail($componentId);

        $students = Student::where('class_id', $component->class_id)
            ->orderBy('name')
            ->get();

        $detailsByStudent = $component->details->keyBy('student_id');

        $finalized = GradeFinalization::where('class_id', $component->class_id)
            ->where('teacher_id', $teacher->id)
            ->where('subject_id', $component->subject_id)
            ->where('semester', $component->semester)
            ->where('academic_year', $component->academic_year)
            ->where('status', 'finalized')
            ->exists();

        return view('guru.grades.show', compact(
            'component',
            'students',
            'detailsByStudent',
            'finalized'
        ));
    }

    /**
     * Menyimpan nilai dan status pengerjaan siswa.
     *
     * Status yang diterima dari halaman:
     * completed = Selesai
     * not_submitted = Belum Mengerjakan
     *
     * Status pending disimpan otomatis jika siswa sudah mengerjakan
     * tetapi nilainya belum diberikan.
     */
    public function updateDetails(Request $request, $componentId)
    {
        $teacher = Auth::user()?->teacher;

        $component = GradeComponent::where('id', $componentId)
            ->where('teacher_id', $teacher->id)
            ->firstOrFail();

        // Pastikan penilaian belum difinalisasi.
        $finalized = GradeFinalization::where('class_id', $component->class_id)
            ->where('subject_id', $component->subject_id)
            ->where('semester', $component->semester)
            ->where('academic_year', $component->academic_year)
            ->where('status', 'finalized')
            ->exists();

        if ($finalized) {
            return back()->withErrors([
                'grades' => 'Penilaian sudah difinalisasi dan tidak dapat diubah.',
            ]);
        }

        $validated = $request->validate([
            'grades' => ['required', 'array'],
            'grades.*.status' => ['required', 'in:completed,not_submitted'],
            'grades.*.score' => ['nullable', 'numeric', 'min:0', 'max:100'],
        ]);

        DB::transaction(function () use ($validated, $component) {
            foreach ($validated['grades'] as $studentId => $gradeData) {

                // Pastikan siswa memang berasal dari kelas komponen ini.
                $student = Student::where('id', $studentId)
                    ->where('class_id', $component->class_id)
                    ->first();

                if (!$student) {
                    throw ValidationException::withMessages([
                        'grades' => 'Terdapat siswa yang tidak sesuai dengan kelas penilaian.',
                    ]);
                }

                $status = $gradeData['status'];

                // Nilai kosong tetap disimpan sebagai null.
                // Nilai 0 tetap disimpan sebagai angka 0.
                $score = $gradeData['score'] ?? null;

                // Jika siswa sudah menyelesaikan tugas tetapi belum diberi nilai,
                // status database menjadi pending.
                if ($status === 'completed' && $score === null) {
                    $databaseStatus = 'pending';
                } else {
                    $databaseStatus = $status;
                }

                GradeDetail::updateOrCreate(
                    [
                        'grade_component_id' => $component->id,
                        'student_id' => $student->id,
                    ],
                    [
                        'score' => $score,
                        'status' => $databaseStatus,
                    ]
                );
            }
        });

        return redirect()
            ->route('guru.grades.show', $component->id)
            ->with('success', 'Nilai siswa berhasil diperbarui.');
    }
}
