<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class GuruAbsensiController extends Controller
{
    /**
     * Menampilkan seluruh jadwal mengajar guru.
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
     * Menampilkan riwayat absensi berdasarkan jadwal.
     */
    public function keterangan($scheduleId)
    {
        $teacher = Auth::user()?->teacher;

        abort_if(!$teacher, 403);

        $schedule = Schedule::with(['schoolClass', 'subject'])
            ->where('teacher_id', $teacher->id)
            ->findOrFail($scheduleId);

        $attendances = DB::table('attendances')
            ->where('schedule_id', $schedule->id)
            ->select('date')
            ->selectRaw('COUNT(*) as total_siswa')
            ->selectRaw("SUM(CASE WHEN status = 'Hadir' THEN 1 ELSE 0 END) as total_hadir")
            ->selectRaw("SUM(CASE WHEN status = 'Izin' THEN 1 ELSE 0 END) as total_izin")
            ->selectRaw("SUM(CASE WHEN status = 'Sakit' THEN 1 ELSE 0 END) as total_sakit")
            ->selectRaw("SUM(CASE WHEN status = 'Alpa' THEN 1 ELSE 0 END) as total_alpa")
            ->groupBy('date')
            ->orderByDesc('date')
            ->get();

        return view('guru.absensi.keterangan', compact(
            'schedule',
            'attendances'
        ));
    }

    /**
     * Menampilkan detail absensi pada tanggal tertentu.
     */
    public function detail($scheduleId, $date)
    {
        $teacher = Auth::user()?->teacher;

        abort_if(!$teacher, 403);

        $schedule = Schedule::with(['schoolClass', 'subject'])
            ->where('teacher_id', $teacher->id)
            ->findOrFail($scheduleId);

        abort_unless(
            DB::table('attendances')
                ->where('schedule_id', $schedule->id)
                ->whereDate('date', $date)
                ->exists(),
            404
        );

        $students = DB::table('attendances')
            ->join('students', 'attendances.student_id', '=', 'students.id')
            ->where('attendances.schedule_id', $schedule->id)
            ->whereDate('attendances.date', $date)
            ->select(
                'attendances.id as attendance_id',
                'attendances.date',
                'attendances.status',
                'attendances.note',
                'students.nis',
                'students.name'
            )
            ->orderBy('students.name')
            ->get();

        return view('guru.absensi.detail', compact(
            'schedule',
            'students',
            'date'
        ));
    }

    /**
 * Menampilkan form edit catatan absensi seorang siswa.
 */
public function edit($scheduleId, $date, $attendanceId)
{
    $teacher = Auth::user()?->teacher;

    abort_if(!$teacher, 403);

    $schedule = Schedule::with(['schoolClass', 'subject'])
        ->where('teacher_id', $teacher->id)
        ->findOrFail($scheduleId);

    $attendance = Attendance::with('student')
        ->where('schedule_id', $schedule->id)
        ->whereDate('date', $date)
        ->findOrFail($attendanceId);

    return view('guru.absensi.edit', compact(
        'schedule',
        'attendance',
        'date'
    ));
}

/**
 * Memperbarui status dan keterangan absensi siswa.
 */
public function update(Request $request, $scheduleId, $date, $attendanceId)
{
    $teacher = Auth::user()?->teacher;

    abort_if(!$teacher, 403);

    $schedule = Schedule::where('teacher_id', $teacher->id)
        ->findOrFail($scheduleId);

    $attendance = Attendance::where('schedule_id', $schedule->id)
        ->whereDate('date', $date)
        ->findOrFail($attendanceId);

    $validated = $request->validate([
        'status' => ['required', 'in:Hadir,Izin,Sakit,Alpa'],
        'note' => ['nullable', 'string', 'max:1000'],
    ]);

    $attendance->status = $validated['status'];
    $attendance->note = $validated['note'] ?? null;
    $attendance->save();

    return redirect()
        ->route('guru.absensi.detail', [$schedule->id, $date])
        ->with('success', 'Data absensi siswa berhasil diperbarui.');
}

    /**
     * Menampilkan formulir tambah absensi.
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
     * Menyimpan absensi seluruh siswa.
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
            ->route('guru.absensi.keterangan', $schedule->id)
            ->with('success', 'Absensi berhasil disimpan.');
    }
}
