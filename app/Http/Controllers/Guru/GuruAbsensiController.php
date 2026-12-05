<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Auth;

class GuruAbsensiController extends Controller
{
    /**
     * Menampilkan daftar jadwal mengajar milik guru
     * sebagai dasar untuk melakukan absensi.
     */
    public function index()
    {
        $teacher = Auth::user()?->teacher;

        if (!$teacher) {
            $schedules = collect();
        } else {
            $schedules = Schedule::with(['schoolClass', 'subject'])
                ->where('teacher_id', $teacher->id)
                ->orderBy('day')
                ->orderBy('start_time')
                ->get();
        }

        return view('guru.absensi.index', compact('schedules'));
    }

    /**
     * Menampilkan daftar siswa dari kelas pada jadwal terpilih.
     */
    public function create($scheduleId)
    {
        $teacher = Auth::user()?->teacher;

        abort_if(!$teacher, 403);

        $schedule = Schedule::with(['schoolClass.students', 'subject'])
            ->where('teacher_id', $teacher->id)
            ->findOrFail($scheduleId);

        $students = $schedule->schoolClass->students()
            ->orderBy('name')
            ->get();

        return view('guru.absensi.create', compact(
            'schedule',
            'students'
        ));
    }

    /**
     * Menyimpan absensi seluruh siswa untuk satu jadwal dan tanggal.
     */
    public function store(Request $request, $scheduleId)
    {
        $teacher = Auth::user()?->teacher;

        abort_if(!$teacher, 403);

        $schedule = Schedule::where('teacher_id', $teacher->id)
            ->findOrFail($scheduleId);

        $validated = $request->validate([
            'date' => ['required', 'date'],
            'attendance' => ['required', 'array'],
            'attendance.*.student_id' => ['required', 'integer'],
            'attendance.*.status' => [
                'required',
                'in:Hadir,Izin,Sakit,Alpa',
            ],
            'attendance.*.note' => ['nullable', 'string', 'max:1000'],
        ]);

        $classStudentIds = $schedule->schoolClass->students()
            ->pluck('students.id')
            ->toArray();

        foreach ($validated['attendance'] as $item) {
            if (!in_array((int) $item['student_id'], $classStudentIds, true)) {
                throw ValidationException::withMessages([
                    'attendance' => 'Terdapat siswa yang bukan berasal dari kelas pada jadwal ini.',
                ]);
            }
        }

        DB::transaction(function () use ($validated, $schedule) {
            foreach ($validated['attendance'] as $item) {
                Attendance::updateOrCreate(
                    [
                        'student_id' => $item['student_id'],
                        'schedule_id' => $schedule->id,
                        'date' => $validated['date'],
                    ],
                    [
                        'status' => $item['status'],
                        'note' => $item['note'] ?? null,
                    ]
                );
            }
        });

        return redirect()
            ->route('guru.absensi.index')
            ->with('success', 'Absensi berhasil disimpan.');
    }
}
