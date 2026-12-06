<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use App\Exports\StudentTemplateExport;
use App\Imports\StudentImport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\Student;
use Illuminate\Validation\Rule;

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

    // Mengunduh template Excel data siswa
    public function downloadTemplate($id)
    {
        $teacher = Auth::user()?->teacher;

        if (!$teacher) {
            abort(403, 'Data guru tidak ditemukan.');
        }

        // Memastikan guru hanya mengakses kelas yang dia ajar
        $schoolClass = SchoolClass::whereHas('schedules', function ($query) use ($teacher) {
            $query->where('teacher_id', $teacher->id);
        })->findOrFail($id);

        return Excel::download(
            new StudentTemplateExport(),
            'template_siswa_' . $schoolClass->class_name . '.xlsx'
        );
    }

    // Mengimpor data siswa dari file Excel
    public function importStudents(Request $request, $id)
    {
        $teacher = Auth::user()?->teacher;

        if (!$teacher) {
            abort(403, 'Data guru tidak ditemukan.');
        }

        // Memastikan guru hanya mengimpor ke kelas yang dia ajar
        $schoolClass = SchoolClass::whereHas('schedules', function ($query) use ($teacher) {
            $query->where('teacher_id', $teacher->id);
        })->findOrFail($id);

        // Memeriksa file yang diunggah
        $request->validate([
            'file' => [
                'required',
                'file',
                'mimes:xlsx,xls,csv',
                'max:5120',
            ],
        ], [
            'file.required' => 'Silakan pilih file Excel terlebih dahulu.',
            'file.mimes' => 'File harus berformat XLSX, XLS, atau CSV.',
            'file.max' => 'Ukuran file maksimal 5 MB.',
        ]);

        try {
            Excel::import(
                new StudentImport($schoolClass->id),
                $request->file('file')
            );

            return redirect()
                ->route('guru.kelas.show', $schoolClass->id)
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
                ]);
        }
    }

    public function storeStudent(Request $request, $id)
    {
        $teacher = Auth::user()?->teacher;

        if (!$teacher) {
            abort(403, 'Data guru tidak ditemukan.');
        }

        $schoolClass = SchoolClass::whereHas('schedules', function ($query) use ($teacher) {
            $query->where('teacher_id', $teacher->id);
        })->findOrFail($id);

        $validated = $request->validate([
            'nis' => ['required', 'string', 'max:50', 'unique:students,nis'],
            'name' => ['required', 'string', 'max:255'],
            'gender' => ['required', 'in:L,P'],
            'birth_date' => ['nullable', 'date'],
            'address' => ['nullable', 'string', 'max:1000'],
        ], [
            'nis.required' => 'NIS wajib diisi.',
            'nis.unique' => 'NIS tersebut sudah terdaftar.',
            'name.required' => 'Nama siswa wajib diisi.',
            'gender.required' => 'Jenis kelamin wajib dipilih.',
            'gender.in' => 'Jenis kelamin harus L atau P.',
            'birth_date.date' => 'Tanggal lahir tidak valid.',
        ]);

        Student::create([
            'nis' => $validated['nis'],
            'name' => $validated['name'],
            'gender' => $validated['gender'],
            'birth_date' => $validated['birth_date'] ?? null,
            'address' => $validated['address'] ?? null,
            'class_id' => $schoolClass->id,
        ]);

        return redirect()
            ->route('guru.kelas.show', $schoolClass->id)
            ->with('success', 'Data siswa berhasil ditambahkan.');
    }
    
    public function editStudent($id, $studentId)
    {
        $teacher = Auth::user()?->teacher;

        if (!$teacher) {
            abort(403, 'Data guru tidak ditemukan.');
        }

        $schoolClass = SchoolClass::whereHas('schedules', function ($query) use ($teacher) {
            $query->where('teacher_id', $teacher->id);
        })->findOrFail($id);

        $student = Student::where('class_id', $schoolClass->id)
            ->findOrFail($studentId);

        return view('guru.kelas.edit-siswa', compact('schoolClass', 'student'));
    }


    public function updateStudent(Request $request, $id, $studentId)
    {
        $teacher = Auth::user()?->teacher;

        if (!$teacher) {
            abort(403, 'Data guru tidak ditemukan.');
        }

        $schoolClass = SchoolClass::whereHas('schedules', function ($query) use ($teacher) {
            $query->where('teacher_id', $teacher->id);
        })->findOrFail($id);

        $student = Student::where('class_id', $schoolClass->id)
            ->findOrFail($studentId);

        $validated = $request->validate([
            'nis' => [
                'required',
                'string',
                'max:50',
                Rule::unique('students', 'nis')->ignore($student->id),
            ],
            'name' => ['required', 'string', 'max:255'],
            'gender' => ['required', 'in:L,P'],
            'birth_date' => ['nullable', 'date'],
            'address' => ['nullable', 'string', 'max:1000'],
        ], [
            'nis.required' => 'NIS wajib diisi.',
            'nis.unique' => 'NIS tersebut sudah digunakan siswa lain.',
            'name.required' => 'Nama siswa wajib diisi.',
            'gender.required' => 'Jenis kelamin wajib dipilih.',
            'gender.in' => 'Jenis kelamin harus L atau P.',
            'birth_date.date' => 'Tanggal lahir tidak valid.',
        ]);

        $student->update($validated);

        return redirect()
            ->route('guru.kelas.show', $schoolClass->id)
            ->with('success', 'Data siswa berhasil diperbarui.');
    }


    public function destroyStudent($id, $studentId)
    {
        $teacher = Auth::user()?->teacher;

        if (!$teacher) {
            abort(403, 'Data guru tidak ditemukan.');
        }

        $schoolClass = SchoolClass::whereHas('schedules', function ($query) use ($teacher) {
            $query->where('teacher_id', $teacher->id);
        })->findOrFail($id);

        $student = Student::where('class_id', $schoolClass->id)
            ->findOrFail($studentId);

        $student->delete();

        return redirect()
            ->route('guru.kelas.show', $schoolClass->id)
            ->with('success', 'Data siswa berhasil dihapus.');
    }
}
