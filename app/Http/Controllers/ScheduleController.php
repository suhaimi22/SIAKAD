<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        $schedules = Schedule::with(['schoolClass', 'subject', 'teacher'])
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->whereHas('schoolClass', function ($class) use ($search) {
                        $class->where('class_name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('subject', function ($subject) use ($search) {
                        $subject->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('teacher', function ($teacher) use ($search) {
                        $teacher->where('name', 'like', "%{$search}%");
                    });
                });
            })
            ->orderByRaw("FIELD(day, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu')")
            ->orderBy('start_time')
            ->paginate(10)
            ->withQueryString();

        return view('schedules.index', compact('schedules'));
    }

    public function create()
    {
        $classes = SchoolClass::orderBy('class_name')->get();
        $subjects = Subject::orderBy('name')->get();
        $teachers = Teacher::orderBy('name')->get();

        return view('schedules.create', compact(
            'classes',
            'subjects',
            'teachers'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'class_id' => 'required|exists:classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'required|exists:teachers,id',
            'day' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'room' => 'nullable|string|max:50',
        ]);

        if ($this->hasScheduleConflict($validated)) {
            return back()
                ->withInput()
                ->withErrors(['schedule' => 'Jadwal kelas atau guru bertabrakan dengan jadwal lain.']);
        }

        Schedule::create($validated);

        return redirect()->route('admin.schedules.index')
            ->with('success', 'Jadwal pelajaran berhasil ditambahkan.');
    }

    public function show(Schedule $schedule)
    {
        $schedule->load(['schoolClass', 'subject', 'teacher']);

        return view('schedules.show', compact('schedule'));
    }

    public function edit(Schedule $schedule)
    {
        $classes = SchoolClass::orderBy('class_name')->get();
        $subjects = Subject::orderBy('name')->get();
        $teachers = Teacher::orderBy('name')->get();

        return view('schedules.edit', compact(
            'schedule',
            'classes',
            'subjects',
            'teachers'
        ));
    }

    public function update(Request $request, Schedule $schedule)
    {
        $validated = $request->validate([
            'class_id' => 'required|exists:classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'required|exists:teachers,id',
            'day' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'room' => 'nullable|string|max:50',
        ]);

        if ($this->hasScheduleConflict($validated, $schedule->id)) {
            return back()
                ->withInput()
                ->withErrors(['schedule' => 'Jadwal kelas atau guru bertabrakan dengan jadwal lain.']);
        }

        $schedule->update($validated);

        return redirect()->route('admin.schedules.index')
            ->with('success', 'Jadwal pelajaran berhasil diperbarui.');
    }

    public function destroy(Schedule $schedule)
    {
        $schedule->delete();

        return redirect()->route('admin.schedules.index')
            ->with('success', 'Jadwal pelajaran berhasil dihapus.');
    }

    private function hasScheduleConflict($data, $ignoreId = null)
    {
        $query = Schedule::where('day', $data['day'])
            ->where('start_time', '<', $data['end_time'])
            ->where('end_time', '>', $data['start_time']);

        if ($ignoreId) {
            $query->where('id', '!=', $ignoreId);
        }

        $classConflict = (clone $query)
            ->where('class_id', $data['class_id'])
            ->exists();

        $teacherConflict = (clone $query)
            ->where('teacher_id', $data['teacher_id'])
            ->exists();

        return $classConflict || $teacherConflict;
    }
}
