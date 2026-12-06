<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\GuruController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\SchoolClassController;
use App\Http\Controllers\Guru\GuruJadwalController;
use App\Http\Controllers\Guru\GuruKelasController;
use App\Http\Controllers\Guru\GuruAbsensiController;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return redirect()->route('login');
});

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

    // Fitur khusus Admin
    Route::middleware('role:admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {

            // Dashboard Admin
            Route::get('/dashboard', function () {
                return view('admin.dashboard');
            })->name('dashboard');

            // Manajemen Guru
            Route::resource('guru', GuruController::class)
                ->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);

            // Manajemen Murid
            Route::resource('students', StudentController::class);

            // Manajemen Kelas
            Route::resource('classes', SchoolClassController::class);

            // Manajemen Mata Pelajaran
            Route::resource('subjects', SubjectController::class);

            // Manajemen Jadwal
            Route::resource('schedules', ScheduleController::class);
        });

    // Fitur khusus Guru
    Route::middleware('role:guru')->prefix('guru')->name('guru.')->group(function () {
        Route::get('/dashboard', fn()=>view('guru.dashboard'))->name('dashboard');

        // Jadwal Mengajar Guru
        Route::get('/jadwal-mengajar', [GuruJadwalController::class, 'index'])
            ->name('jadwal.index');

        // Kelas dan Data Siswa Guru Mapel
        Route::get('/kelas', [GuruKelasController::class, 'index'])
            ->name('kelas.index');

        Route::get('/kelas/{id}', [GuruKelasController::class, 'show'])
            ->name('kelas.show');
        
        // Download template Excel siswa.
        Route::get('/kelas/{id}/siswa/template', [GuruKelasController::class, 'downloadTemplate'])
            ->name('kelas.template');

        // Import data siswa dari Excel.
        Route::post('/kelas/{id}/siswa/import', [GuruKelasController::class, 'importStudents'])
            ->name('kelas.import');
        
        // Absensi Guru
        Route::get('/absensi', [GuruAbsensiController::class, 'index'])
            ->name('absensi.index');

        Route::get('/absensi/{scheduleId}', [GuruAbsensiController::class, 'create'])
            ->name('absensi.create');

        Route::post('/absensi/{scheduleId}', [GuruAbsensiController::class, 'store'])
            ->name('absensi.store');

        Route::post('/kelas/{id}/siswa', [GuruKelasController::class, 'storeStudent'])
            ->name('kelas.student.store');
        
        Route::get('/kelas/{id}/siswa/{student}/edit', [GuruKelasController::class, 'editStudent'])
            ->name('kelas.student.edit');

        Route::put('/kelas/{id}/siswa/{student}', [GuruKelasController::class, 'updateStudent'])
            ->name('kelas.student.update');

        Route::delete('/kelas/{id}/siswa/{student}', [GuruKelasController::class, 'destroyStudent'])
            ->name('kelas.student.destroy');
    });

    // Profil pengguna
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__.'/auth.php';
