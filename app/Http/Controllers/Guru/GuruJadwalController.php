<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class GuruJadwalController extends Controller
{
    public function index()
    {
        // Mengambil data guru dari akun yang sedang login
        $teacher = auth()->user()->teacher;

        // Jika akun belum terhubung dengan data guru
        if (!$teacher) {
            return view('guru.jadwal.index', [
                'schedules' => collect(),
                'teacher' => null,
            ]);
        }

        // Mengambil jadwal khusus milik guru tersebut
        $schedules = $teacher->schedules()
            ->with(['schoolClass', 'subject'])
            ->get()
            ->sortBy([
                ['day', 'asc'],
                ['start_time', 'asc'],
            ])
            ->values();

        return view('guru.jadwal.index', compact(
            'schedules',
            'teacher'
        ));
    }
}
