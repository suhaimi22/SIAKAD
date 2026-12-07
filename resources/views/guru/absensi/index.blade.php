@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">
            Absensi Siswa
        </h1>
        <p class="text-gray-600 mt-2">
            Pilih jadwal mengajar untuk melakukan absensi siswa.
        </p>
    </div>

    @if(session('success'))
        <div class="mb-5 p-4 bg-green-100 text-green-700 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    @if($schedules->isEmpty())
        <div class="bg-white rounded-lg shadow p-6 text-center">
            <h3 class="font-semibold text-gray-700">
                Belum Ada Jadwal Mengajar
            </h3>
            <p class="text-gray-500 mt-2">
                Jadwal mengajar belum tersedia untuk akun guru ini.
            </p>
        </div>
    @else

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

            @foreach($schedules as $schedule)
                <div class="bg-white rounded-xl shadow p-6 border border-gray-100">

                    <div class="mb-4">
                        <span class="text-sm text-blue-600 font-semibold">
                            {{ $schedule->day }}
                        </span>

                        <h3 class="text-lg font-bold text-gray-800 mt-2">
                            {{ $schedule->subject->name ?? '-' }}
                        </h3>

                        <p class="text-gray-600 mt-1">
                            Kelas:
                            {{ $schedule->schoolClass->class_name ?? '-' }}
                        </p>
                    </div>

                    <div class="text-sm text-gray-500 space-y-2 mb-5">
                        <p>
                            <strong>Waktu:</strong>
                            {{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }}
                            -
                            {{ \Carbon\Carbon::parse($schedule->end_time)->format('H:i') }}
                        </p>

                        <p>
                            <strong>Ruangan:</strong>
                            {{ $schedule->room ?? '-' }}
                        </p>
                    </div>

                    <a href="{{ route('guru.absensi.keterangan', $schedule->id) }}"
                        style="display:inline-block; background:#263b60; color:white; padding:9px 15px; border-radius:7px; text-decoration:none; font-size:13px; font-weight:600;">
                        Riwayat Absensi
                    </a>

                </div>
            @endforeach

        </div>
    @endif

</div>
@endsection
