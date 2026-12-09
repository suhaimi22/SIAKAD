<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use App\Models\GradeComponent;
use App\Models\GradeDetail;
use App\Models\GradeFinalization;
use App\Models\Schedule;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Exports\GradeRecapExport;
use App\Models\StudentSemesterGrade;
use Maatwebsite\Excel\Facades\Excel;

class GradeController extends Controller
{
    /**
     * Menampilkan daftar mata pelajaran yang diajar oleh guru.
     */
    public function index()
    {
        $teacher = Auth::user()?->teacher;

        if (!$teacher) {
            abort(403, 'Data guru tidak ditemukan.');
        }

        $subjects = Schedule::with('subject')
            ->where('teacher_id', $teacher->id)
            ->get()
            ->pluck('subject')
            ->filter()
            ->unique('id')
            ->values();

        return view('guru.grades.index', compact('subjects'));
    }

    /**
     * Menampilkan formulir pembuatan komponen penilaian.
     */
    public function create(Request $request)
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

        // Mengambil informasi kelompok penilaian dari URL.
        $selectedClass = $request->query('class_id');
        $selectedSubject = $request->query('subject_id');
        $selectedSemester = $request->query('semester');
        $selectedAcademicYear = $request->query('academic_year');
        $selectedType = $request->query('type', 'tugas');

        return view('guru.grades.create', compact(
            'assignments',
            'selectedClass',
            'selectedSubject',
            'selectedSemester',
            'selectedAcademicYear',
            'selectedType'
        ));
    }

    /**
     * Membuat kelompok penilaian dan menyediakan komponen UTS serta UAS otomatis.
     */
    public function initializeGroup(Request $request)
    {
        $teacher = Auth::user()?->teacher;

        if (!$teacher) {
            abort(403, 'Data guru tidak ditemukan.');
        }

        $validated = $request->validate([
            'class_id' => ['required', 'integer', 'exists:classes,id'],
            'subject_id' => ['required', 'integer', 'exists:subjects,id'],
            'semester' => ['required', 'in:Ganjil,Genap'],
            'academic_year' => [
                'required',
                'string',
                'max:20',
                'regex:/^\d{4}\/\d{4}$/',
            ],
        ], [
            'academic_year.regex' => 'Format tahun ajaran harus seperti 2026/2027.',
        ]);

        // Pastikan guru memang mengajar kelas dan mata pelajaran tersebut.
        $hasAssignment = Schedule::where('teacher_id', $teacher->id)
            ->where('class_id', $validated['class_id'])
            ->where('subject_id', $validated['subject_id'])
            ->exists();

        if (!$hasAssignment) {
            abort(403, 'Anda tidak memiliki akses ke kelas dan mata pelajaran tersebut.');
        }

        // Pastikan kelompok belum difinalisasi.
        $finalized = GradeFinalization::where('class_id', $validated['class_id'])
            ->where('teacher_id', $teacher->id)
            ->where('subject_id', $validated['subject_id'])
            ->where('semester', $validated['semester'])
            ->where('academic_year', $validated['academic_year'])
            ->where('status', 'finalized')
            ->exists();

        if ($finalized) {
            return back()->withErrors([
                'group' => 'Kelompok penilaian ini sudah difinalisasi.',
            ]);
        }

        // Buat UTS dan UAS jika belum tersedia.
        $uts = DB::transaction(function () use ($validated, $teacher) {

            $commonAttributes = [
                'class_id' => $validated['class_id'],
                'teacher_id' => $teacher->id,
                'subject_id' => $validated['subject_id'],
                'semester' => $validated['semester'],
                'academic_year' => $validated['academic_year'],
            ];

            GradeComponent::firstOrCreate(
                array_merge($commonAttributes, ['type' => 'uts']),
                [
                    'name' => 'UTS',
                    'weight' => 0,
                ]
            );

            GradeComponent::firstOrCreate(
                array_merge($commonAttributes, ['type' => 'uas']),
                [
                    'name' => 'UAS',
                    'weight' => 0,
                ]
            );

            return GradeComponent::where($commonAttributes)
                ->where('type', 'uts')
                ->firstOrFail();
        });

        return redirect()
            ->route('guru.grades.recap', $uts->id)
            ->with('success', 'Kelompok penilaian berhasil disiapkan. Komponen UTS dan UAS sudah tersedia.');
    }

    /**
     * Menampilkan daftar kelas yang diajar guru pada mata pelajaran tertentu.
     */
    public function subjectClasses($subjectId)
    {
        $teacher = Auth::user()?->teacher;

        if (!$teacher) {
            abort(403, 'Data guru tidak ditemukan.');
        }

        $hasAssignment = Schedule::where('teacher_id', $teacher->id)
            ->where('subject_id', $subjectId)
            ->exists();

        if (!$hasAssignment) {
            abort(403, 'Anda tidak memiliki akses ke mata pelajaran tersebut.');
        }

        $subject = Subject::findOrFail($subjectId);

        $schedules = Schedule::with('schoolClass')
            ->where('teacher_id', $teacher->id)
            ->where('subject_id', $subjectId)
            ->get();

        $classes = $schedules
            ->pluck('schoolClass')
            ->filter()
            ->unique('id')
            ->values();

        $classGroups = $classes->map(function ($class) use ($teacher, $subjectId) {
            $groups = GradeComponent::with('details')
                ->where('teacher_id', $teacher->id)
                ->where('class_id', $class->id)
                ->where('subject_id', $subjectId)
                ->get()
                ->groupBy(function ($component) {
                    return $component->semester . '|' . $component->academic_year;
                })
                ->map(function ($components) use ($class) {
                    $students = Student::where('class_id', $class->id)->get();

                    $isComplete = $components->isNotEmpty();

                    foreach ($students as $student) {
                        foreach ($components as $component) {
                            $detail = $component->details
                                ->firstWhere('student_id', $student->id);

                            if (
                                !$detail ||
                                $detail->status === 'pending' ||
                                ($detail->status === 'completed' && $detail->score === null)
                            ) {
                                $isComplete = false;
                                break 2;
                            }
                        }
                    }

                    $first = $components->first();

                    return (object) [
                        'semester' => $first->semester,
                        'academic_year' => $first->academic_year,
                        'components' => $components,
                        'is_complete' => $isComplete,
                    ];
                })
                ->values();

            return (object) [
                'class' => $class,
                'groups' => $groups,
                'has_components' => $groups->isNotEmpty(),
            ];
        });

        return view('guru.grades.classes', [
            'subject' => $subject,
            'classGroups' => $classGroups,
        ]);
    }

    /**
     * Menampilkan rekap nilai sementara seluruh siswa.
     */
    public function recap($componentId)
    {
        $teacher = Auth::user()?->teacher;

        if (!$teacher) {
            abort(403, 'Data guru tidak ditemukan.');
        }

        // Ambil komponen sebagai referensi kelompok penilaian.
        $referenceComponent = GradeComponent::with([
            'schoolClass',
            'subject',
        ])
            ->where('teacher_id', $teacher->id)
            ->findOrFail($componentId);

        // Ambil seluruh komponen dalam kelompok yang sama.
        $components = GradeComponent::with('details')
            ->where('teacher_id', $teacher->id)
            ->where('class_id', $referenceComponent->class_id)
            ->where('subject_id', $referenceComponent->subject_id)
            ->where('semester', $referenceComponent->semester)
            ->where('academic_year', $referenceComponent->academic_year)
            ->orderBy('id')
            ->get();

        // Ambil seluruh siswa dalam kelas.
        $students = Student::where('class_id', $referenceComponent->class_id)
            ->orderBy('name')
            ->get();

        // Periksa apakah kelompok nilai sudah difinalisasi.
        $finalized = GradeFinalization::where('class_id', $referenceComponent->class_id)
            ->where('teacher_id', $teacher->id)
            ->where('subject_id', $referenceComponent->subject_id)
            ->where('semester', $referenceComponent->semester)
            ->where('academic_year', $referenceComponent->academic_year)
            ->where('status', 'finalized')
            ->exists();

        // Susun rekap nilai masing-masing siswa.
        $recapRows = $students->map(function ($student) use ($components) {

            $weightedTotal = 0;
            $effectiveWeight = 0;
            $isComplete = true;

            $componentScores = [];

            foreach ($components as $component) {

                $detail = $component->details
                    ->firstWhere('student_id', $student->id);

                // Detail penilaian belum tersedia.
                if (!$detail) {
                    $isComplete = false;

                    $componentScores[$component->id] = [
                        'score' => null,
                        'status' => 'Belum Dinilai',
                    ];

                    continue;
                }

                // Siswa belum mendapatkan nilai.
                if (
                    $detail->status === 'pending' ||
                    ($detail->status === 'completed' && $detail->score === null)
                ) {
                    $isComplete = false;

                    $componentScores[$component->id] = [
                        'score' => null,
                        'status' => 'Belum Dinilai',
                    ];

                    continue;
                }

                // Siswa tidak mengerjakan.
                // Nilai otomatis 0, tetapi bobot tetap dihitung.
                if ($detail->status === 'not_submitted') {

                    $weight = (float) $component->weight;

                    $componentScores[$component->id] = [
                        'score' => 0,
                        'status' => 'Tidak Mengerjakan',
                    ];

                    $weightedTotal += 0 * $weight;
                    $effectiveWeight += $weight;

                    continue;
                }

                // Siswa sudah dinilai.
                if ($detail->status === 'completed') {

                    $score = (float) $detail->score;
                    $weight = (float) $component->weight;

                    $componentScores[$component->id] = [
                        'score' => $score,
                        'status' => 'Selesai',
                    ];

                    $weightedTotal += $score * $weight;
                    $effectiveWeight += $weight;

                    continue;
                }

                // Status lain dianggap belum lengkap.
                $isComplete = false;

                $componentScores[$component->id] = [
                    'score' => null,
                    'status' => 'Belum Dinilai',
                ];
            }

            // Hitung nilai sementara.
            $temporaryScore = null;

            if ($isComplete && $effectiveWeight > 0) {
                $temporaryScore = round(
                    $weightedTotal / $effectiveWeight,
                    2
                );
            }

            return (object) [
                'student' => $student,
                'component_scores' => $componentScores,
                'is_complete' => $isComplete,
                'temporary_score' => $temporaryScore,
                'status' => !$isComplete
                    ? 'Belum Lengkap'
                    : ($effectiveWeight <= 0
                        ? 'Tidak Dapat Dihitung'
                        : 'Lengkap'),
            ];
        });

        return view('guru.grades.recap', compact(
            'referenceComponent',
            'components',
            'students',
            'recapRows',
            'finalized'
        ));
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

        $component = GradeComponent::create([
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
            ->route('guru.grades.recap', $component->id)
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
     * Menghapus komponen penilaian tugas.
     */
    public function destroy($componentId)
    {
        $teacher = Auth::user()?->teacher;

        if (!$teacher) {
            abort(403, 'Data guru tidak ditemukan.');
        }

        $component = GradeComponent::where('teacher_id', $teacher->id)
            ->findOrFail($componentId);

        // UTS dan UAS tidak boleh dihapus oleh guru.
        if ($component->type !== 'tugas') {
            return back()->withErrors([
                'delete' => 'Komponen UTS dan UAS tidak dapat dihapus.',
            ]);
        }

        // Periksa apakah nilai sudah difinalisasi.
        $finalized = GradeFinalization::where('class_id', $component->class_id)
            ->where('teacher_id', $teacher->id)
            ->where('subject_id', $component->subject_id)
            ->where('semester', $component->semester)
            ->where('academic_year', $component->academic_year)
            ->where('status', 'finalized')
            ->exists();

        if ($finalized) {
            return back()->withErrors([
                'delete' => 'Komponen tidak dapat dihapus karena nilai sudah difinalisasi.',
            ]);
        }

        // Simpan informasi kelompok penilaian sebelum komponen dihapus.
        $subjectId = $component->subject_id;

        // Cari komponen lain dalam kelompok penilaian yang sama.
        $nextComponent = GradeComponent::where('teacher_id', $teacher->id)
            ->where('class_id', $component->class_id)
            ->where('subject_id', $component->subject_id)
            ->where('semester', $component->semester)
            ->where('academic_year', $component->academic_year)
            ->where('id', '!=', $component->id)
            ->orderBy('id')
            ->first();

        // Hapus detail nilai dan komponen dalam satu transaksi.
        DB::transaction(function () use ($component) {
            $component->details()->delete();
            $component->delete();
        });

        // Kembali ke rekap jika masih ada komponen lain.
        if ($nextComponent) {
            return redirect()
                ->route('guru.grades.recap', $nextComponent->id)
                ->with('success', 'Komponen tugas berhasil dihapus.');
        }

        // Jika tidak ada komponen lain, kembali ke daftar kelas.
        return redirect()
            ->route('guru.grades.classes', $subjectId)
            ->with('success', 'Komponen tugas berhasil dihapus.');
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

                $score = $gradeData['score'] ?? null;

                // Jika siswa tidak mengerjakan, nilai otomatis 0.
                if ($status === 'not_submitted') {
                    $score = 0;
                    $databaseStatus = 'not_submitted';
                }

                // Jika siswa mengerjakan tetapi belum diperiksa,
                // status tetap pending.
                elseif ($status === 'completed' && $score === null) {
                    $databaseStatus = 'pending';
                }

                // Jika siswa mengerjakan dan sudah diperiksa.
                else {
                    $databaseStatus = 'completed';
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

    /**
     * Memfinalisasi rekap nilai satu kelompok kelas dan mata pelajaran.
     */
    public function finalize($componentId)
    {
        $teacher = Auth::user()?->teacher;

        if (!$teacher) {
            abort(403, 'Data guru tidak ditemukan.');
        }

        $referenceComponent = GradeComponent::where('teacher_id', $teacher->id)
            ->findOrFail($componentId);

        $components = GradeComponent::with('details')
            ->where('teacher_id', $teacher->id)
            ->where('class_id', $referenceComponent->class_id)
            ->where('subject_id', $referenceComponent->subject_id)
            ->where('semester', $referenceComponent->semester)
            ->where('academic_year', $referenceComponent->academic_year)
            ->get();

        // UTS dan UAS wajib tersedia.
        $hasUts = $components->contains('type', 'uts');
        $hasUas = $components->contains('type', 'uas');

        if (!$hasUts || !$hasUas) {
            return back()->withErrors([
                'finalization' => 'Finalisasi belum dapat dilakukan. Komponen UTS dan UAS wajib tersedia.',
            ]);
        }

        $students = Student::where('class_id', $referenceComponent->class_id)
            ->orderBy('name')
            ->get();

        if ($students->isEmpty()) {
            return back()->withErrors([
                'finalization' => 'Tidak ada siswa dalam kelas ini.',
            ]);
        }

        // Periksa seluruh status penilaian sebelum finalisasi.
        foreach ($components as $component) {
            foreach ($students as $student) {
                $detail = $component->details
                    ->firstWhere('student_id', $student->id);

                if (!$detail || $detail->status === 'pending') {
                    return back()->withErrors([
                        'finalization' => 'Masih terdapat siswa yang belum dinilai pada komponen '
                            . $component->name . '. Lengkapi penilaian terlebih dahulu.',
                    ]);
                }

                if ($detail->status === 'completed' && $detail->score === null) {
                    return back()->withErrors([
                        'finalization' => 'Masih terdapat nilai kosong pada komponen '
                            . $component->name . '.',
                    ]);
                }
            }
        }

        try {
            DB::transaction(function () use (
                $teacher,
                $referenceComponent,
                $components,
                $students
            ) {
                $finalization = GradeFinalization::updateOrCreate(
                    [
                        'class_id' => $referenceComponent->class_id,
                        'subject_id' => $referenceComponent->subject_id,
                        'semester' => $referenceComponent->semester,
                        'academic_year' => $referenceComponent->academic_year,
                    ],
                    [
                        'teacher_id' => $teacher->id,
                        'status' => 'finalized',
                        'finalized_at' => now(),
                    ]
                );

                // Hapus rekap lama jika kelompok sebelumnya pernah dibuka kembali.
                $finalization->studentGrades()->delete();

                foreach ($students as $student) {
                    $weightedTotal = 0;
                    $effectiveWeight = 0;

                    foreach ($components as $component) {
                        $detail = $component->details
                            ->firstWhere('student_id', $student->id);

                        $weight = (float) $component->weight;
                            
                        // Siswa tidak mengerjakan: bobot efektif 0%.
                        // Bobot komponen tetap masuk penyebut.
                        $score = $detail->status === 'not_submitted'
                            ? 0
                            : (float) $detail->score;

                        $weightedTotal += $score * $weight;
                        $effectiveWeight += $weight;
                    }

                    if ($effectiveWeight <= 0) {
                        throw ValidationException::withMessages([
                            'finalization' => 'Nilai akhir siswa '
                                . $student->name
                                . ' tidak dapat dihitung karena tidak memiliki bobot efektif.',
                        ]);
                    }

                    $finalScore = round(
                        $weightedTotal / $effectiveWeight,
                        2
                    );

                    $finalization->studentGrades()->create([
                        'student_id' => $student->id,
                        'final_score' => $finalScore,
                    ]);
                }
            });
        } catch (ValidationException $exception) {
            throw $exception;
        }

        return redirect()
            ->route('guru.grades.index')
            ->with('success', 'Rekap nilai berhasil difinalisasi dan dikunci.');
    }

    public function updateWeight(Request $request, $componentId)
    {
        $teacher = Auth::user()?->teacher;

        if (!$teacher) {
            abort(403, 'Data guru tidak ditemukan.');
        }

        $component = GradeComponent::where('teacher_id', $teacher->id)
            ->findOrFail($componentId);

        // Periksa apakah kelompok nilai sudah difinalisasi.
        $finalized = GradeFinalization::where('class_id', $component->class_id)
            ->where('teacher_id', $teacher->id)
            ->where('subject_id', $component->subject_id)
            ->where('semester', $component->semester)
            ->where('academic_year', $component->academic_year)
            ->where('status', 'finalized')
            ->exists();

        if ($finalized) {
            return back()->withErrors([
                'weight' => 'Bobot tidak dapat diubah karena nilai sudah difinalisasi.',
            ]);
        }

        $validated = $request->validate([
            'weight' => ['required', 'numeric', 'min:0', 'max:100'],
        ], [
            'weight.required' => 'Bobot wajib diisi.',
            'weight.numeric' => 'Bobot harus berupa angka.',
            'weight.min' => 'Bobot tidak boleh kurang dari 0.',
            'weight.max' => 'Bobot tidak boleh lebih dari 100.',
        ]);

        $component->update([
            'weight' => $validated['weight'],
        ]);

        return back()->with(
            'success',
            'Bobot komponen berhasil diperbarui.'
        );
    }

     /**
     * Mengekspor rekap nilai siswa ke Excel.
     */
    public function export($componentId)
    {
        $teacher = Auth::user()?->teacher;

        abort_unless($teacher, 403);

        // Ambil komponen sebagai referensi kelompok penilaian.
        $referenceComponent = GradeComponent::with([
            'subject',
            'schoolClass'
        ])
            ->where('teacher_id', $teacher->id)
            ->findOrFail($componentId);

        // Ambil seluruh komponen dalam kelompok yang sama.
        $components = GradeComponent::with('details')
            ->where('teacher_id', $teacher->id)
            ->where('class_id', $referenceComponent->class_id)
            ->where('subject_id', $referenceComponent->subject_id)
            ->where('semester', $referenceComponent->semester)
            ->where('academic_year', $referenceComponent->academic_year)
            ->orderBy('id')
            ->get();

        // Ambil seluruh siswa dalam kelas.
        $students = Student::where('class_id', $referenceComponent->class_id)
            ->orderBy('name')
            ->get();

        // Periksa apakah kelompok sudah difinalisasi.
        $finalization = GradeFinalization::where(
            'class_id',
            $referenceComponent->class_id
        )
            ->where('teacher_id', $teacher->id)
            ->where('subject_id', $referenceComponent->subject_id)
            ->where('semester', $referenceComponent->semester)
            ->where('academic_year', $referenceComponent->academic_year)
            ->where('status', 'finalized')
            ->first();

        // Ambil nilai resmi apabila sudah difinalisasi.
        $finalScores = collect();

        if ($finalization) {
            $finalScores = StudentSemesterGrade::where(
                'grade_finalization_id',
                $finalization->id
            )
                ->pluck('final_score', 'student_id');
        }

        // Susun informasi awal Excel.
        $rows = [
            ['REKAP NILAI SISWA'],
            ['Mata Pelajaran', $referenceComponent->subject->name],
            ['Kelas', $referenceComponent->schoolClass->class_name],
            ['Semester', $referenceComponent->semester],
            ['Tahun Ajaran', $referenceComponent->academic_year],
            ['Guru', Auth::user()->name],
            ['Status Nilai', $finalization ? 'Final' : 'Sementara'],
            [],
        ];

        // Susun judul kolom secara dinamis.
        $headings = [
            'No.',
            'NIS',
            'Nama Siswa',
        ];

        foreach ($components as $component) {
            $headings[] = $component->name;
        }

        $headings[] = 'Nilai Akhir';

        $rows[] = $headings;

        // Susun data nilai masing-masing siswa.
        foreach ($students as $index => $student) {

            $row = [
                $index + 1,
                (string) $student->nis,
                $student->name,
            ];

            $weightedTotal = 0;
            $totalWeight = 0;
            $allComplete = true;

            foreach ($components as $component) {

                $detail = $component->details
                    ->firstWhere('student_id', $student->id);

                if (!$detail || $detail->status === 'pending') {
                    $row[] = 'Belum Dinilai';
                    $allComplete = false;
                    continue;
                }

                if (
                    $detail->status === 'completed'
                    && $detail->score === null
                ) {
                    $row[] = 'Belum Dinilai';
                    $allComplete = false;
                    continue;
                }

                if ($detail->status === 'not_submitted') {
                    $score = 0;
                    $row[] = 0;
                } else {
                    $score = (float) $detail->score;
                    $row[] = $score;
                }

                // Bobot tetap diperhitungkan meskipun siswa
                // tidak mengerjakan dan memperoleh nilai 0.
                $weightedTotal += $score * (float) $component->weight;
                $totalWeight += (float) $component->weight;
            }

            // Tentukan nilai akhir.
            if ($finalization) {

                // Gunakan nilai resmi yang sudah disimpan.
                $finalScore = $finalScores->get($student->id);

                $row[] = $finalScore !== null
                    ? (float) $finalScore
                    : 'Belum Tersedia';

            } elseif (!$allComplete) {

                $row[] = 'Belum Lengkap';

            } elseif ($totalWeight <= 0) {

                $row[] = 'Bobot Belum Diatur';

            } else {

                $row[] = round(
                    $weightedTotal / $totalWeight,
                    2
                );
            }

            $rows[] = $row;
        }

        // Buat nama file berdasarkan kelas dan mata pelajaran.
        $fileName = 'rekap-nilai-'
            . $referenceComponent->schoolClass->class_name
            . '-'
            . $referenceComponent->subject->name
            . '.xlsx';

        $fileName = preg_replace('/[^A-Za-z0-9._-]/', '-', $fileName);

        return Excel::download(
            new GradeRecapExport($rows),
            $fileName
        );
    }
}
