<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\KeluhanController; 
use App\Http\Controllers\Admin\GuruController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\SchoolClassController;
use App\Http\Controllers\GradeController;

use App\Http\Controllers\Guru\GuruJadwalController;
use App\Http\Controllers\Guru\GuruKelasController;
use App\Http\Controllers\Guru\GuruAbsensiController;

// Import Model untuk menghitung data di Dashboard Admin
use App\Models\User;
use App\Models\Student;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Keluhan;

Route::get('/', function () {
    return redirect()->route('login');
});

// ==========================================
// HALAMAN PUBLIK (BISA DIAKSES TANPA LOGIN)
// ==========================================
Route::get('/panduan', function () {
    return view('panduan');
})->name('panduan');

Route::post('/kirim-keluhan', [KeluhanController::class, 'store'])
    ->name('keluhan.store');

// ==========================================
// HALAMAN SETELAH LOGIN
// ==========================================
Route::middleware('auth')->group(function () {

    // Redirect dashboard berdasarkan role
    Route::get('/dashboard', function () {
        $role = Auth::user()->role;

        if ($role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if ($role === 'guru') {
            return redirect()->route('guru.dashboard');
        }

        abort(403, 'Role tidak dikenali.');
    })->name('dashboard');

    // ==========================================
    // FITUR KHUSUS ADMIN
    // ==========================================
    Route::middleware('role:admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {

            // Dashboard Admin
            Route::get('/dashboard', function () {
                $totalGuru   = User::where('role', 'guru')->count();
                $totalSiswa  = Student::count();
                $totalKelas  = SchoolClass::count();
                $totalMapel  = Subject::count();
                $keluhans    = Keluhan::latest()->get();

                return view('admin.dashboard', compact(
                    'totalGuru',
                    'totalSiswa',
                    'totalKelas',
                    'totalMapel',
                    'keluhans'
                ));
            })->name('dashboard');

            // Export & Import Guru
            Route::get('guru/export', [GuruController::class, 'export'])->name('guru.export');
            Route::post('guru/import', [GuruController::class, 'import'])->name('guru.import');

            // Manajemen Guru
            Route::resource('guru', GuruController::class);

            // Export & Import Siswa
            Route::get('students/export', [StudentController::class, 'export'])->name('students.export');
            Route::post('students/import', [StudentController::class, 'import'])->name('students.import');
            Route::get('students/template', [StudentController::class, 'downloadTemplate'])->name('students.template');

            // Manajemen Siswa
            Route::resource('students', StudentController::class);
            // Manajemen Kelas
            Route::resource('classes', SchoolClassController::class);

            // Manajemen Mata Pelajaran
            Route::resource('subjects', SubjectController::class);

            // Manajemen Jadwal
            Route::resource('schedules', ScheduleController::class);
        });

    // ==========================================
    // FITUR KHUSUS GURU
    // ==========================================
    Route::middleware('role:guru')
        ->prefix('guru')
        ->name('guru.')
        ->group(function () {

            // Dashboard Guru
            Route::get('/dashboard', function () {
                return view('guru.dashboard');
            })->name('dashboard');

            // Jadwal Mengajar Guru
            Route::get('/jadwal-mengajar', [GuruJadwalController::class, 'index'])
                ->name('jadwal.index');

            // Kelas dan Data Siswa Guru Mapel
            Route::get('/kelas', [GuruKelasController::class, 'index'])
                ->name('kelas.index');

            Route::get('/kelas/{id}', [GuruKelasController::class, 'show'])
                ->name('kelas.show');

            // Download template Excel siswa
            Route::get('/kelas/{id}/siswa/template', [GuruKelasController::class, 'downloadTemplate'])
                ->name('kelas.template');

            // Import data siswa dari Excel
            Route::post('/kelas/{id}/siswa/import', [GuruKelasController::class, 'importStudents'])
                ->name('kelas.import');

            // Absensi Guru
            Route::get('/absensi', [GuruAbsensiController::class, 'index'])
                ->name('absensi.index');

            Route::get('/absensi/{scheduleId}', [GuruAbsensiController::class, 'keterangan'])
                ->name('absensi.keterangan');

            Route::get('/absensi/{scheduleId}/tambah', [GuruAbsensiController::class, 'create'])
                ->name('absensi.create');

            Route::post('/absensi/{scheduleId}', [GuruAbsensiController::class, 'store'])
                ->name('absensi.store');

            Route::get('/absensi/{scheduleId}/detail/{date}', [GuruAbsensiController::class, 'detail'])
                ->name('absensi.detail');
            
            // Edit absensi siswa
            Route::get('/absensi/{scheduleId}/detail/{date}/{attendanceId}/edit', [GuruAbsensiController::class, 'edit'])
                ->name('absensi.edit');

            Route::put('/absensi/{scheduleId}/detail/{date}/{attendanceId}', [GuruAbsensiController::class, 'update'])
                ->name('absensi.update');

            // Tambah siswa ke kelas
            Route::post('/kelas/{id}/siswa', [GuruKelasController::class, 'storeStudent'])
                ->name('kelas.student.store');

            // Edit data siswa
            Route::get('/kelas/{id}/siswa/{student}/edit', [GuruKelasController::class, 'editStudent'])
                ->name('kelas.student.edit');

            Route::put('/kelas/{id}/siswa/{student}', [GuruKelasController::class, 'updateStudent'])
                ->name('kelas.student.update');

            // Hapus data siswa
            Route::delete('/kelas/{id}/siswa/{student}', [GuruKelasController::class, 'destroyStudent'])
                ->name('kelas.student.destroy');

            // ======================================
            // NILAI SISWA
            // ======================================

            // Halaman daftar mata pelajaran
            Route::get('/nilai', [GradeController::class, 'index'])
                ->name('grades.index');

            Route::put('/nilai/komponen/{componentId}/bobot', [GradeController::class, 'updateWeight'])
                ->name('grades.weight.update');
            
            Route::post('/nilai/inisialisasi', [GradeController::class, 'initializeGroup'])
                ->name('grades.initialize');

            Route::get('/nilai/rekap/{componentId}/export', [GradeController::class, 'export'])
                ->name('grades.export');

            // Halaman daftar kelas berdasarkan mata pelajaran
            Route::get('/nilai/mapel/{subjectId}', [GradeController::class, 'subjectClasses'])
                ->name('grades.classes');

            // Rekap nilai sementara
            Route::get('/nilai/rekap/{componentId}', [GradeController::class, 'recap'])
                ->name('grades.recap');

            // Form tambah komponen penilaian
            Route::get('/nilai/tambah', [GradeController::class, 'create'])
                ->name('grades.create');

            // Simpan komponen penilaian
            Route::post('/nilai', [GradeController::class, 'store'])
                ->name('grades.store');

            // Detail komponen dan daftar siswa
            Route::get('/nilai/komponen/{componentId}', [GradeController::class, 'show'])
                ->name('grades.show');

            Route::delete('/nilai/komponen/{componentId}', [GradeController::class, 'destroy'])
                ->name('grades.destroy');

            // Simpan nilai seluruh siswa
            Route::put('/nilai/komponen/{componentId}', [GradeController::class, 'updateDetails'])
                ->name('grades.details.update');

            // Finalisasi nilai
            Route::post('/nilai/komponen/{componentId}/finalisasi', [GradeController::class, 'finalize'])
                ->name('grades.finalize');
        });

    // ==========================================
    // PROFIL PENGGUNA
    // ==========================================
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__.'/auth.php';

// ---- Lupa password dengan kode OTP 6 angka ----
Route::middleware('guest')->group(function () {
    Route::post('/lupa-password/kirim-kode', [\App\Http\Controllers\Auth\OtpPasswordController::class, 'kirim'])
        ->middleware('throttle:5,1')->name('password.otp.kirim');
    Route::get('/lupa-password/verifikasi', [\App\Http\Controllers\Auth\OtpPasswordController::class, 'formKode'])
        ->name('password.otp.form');
    Route::post('/lupa-password/verifikasi', [\App\Http\Controllers\Auth\OtpPasswordController::class, 'verifikasi'])
        ->middleware('throttle:10,1')->name('password.otp.verifikasi');
    Route::post('/lupa-password/kirim-ulang', [\App\Http\Controllers\Auth\OtpPasswordController::class, 'kirimUlang'])
        ->middleware('throttle:3,1')->name('password.otp.ulang');
    Route::get('/lupa-password/baru', [\App\Http\Controllers\Auth\OtpPasswordController::class, 'formBaru'])
        ->name('password.otp.baru');
    Route::post('/lupa-password/baru', [\App\Http\Controllers\Auth\OtpPasswordController::class, 'simpan'])
        ->name('password.otp.simpan');
});
