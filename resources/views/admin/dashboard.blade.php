{{-- resources/views/admin/dashboard.blade.php --}}
@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
@php
    $r = fn ($name) => \Illuminate\Support\Facades\Route::has($name) ? route($name) : '#';

    $cards = [
        ['label' => 'Total Guru',      'value' => $stats['guru']  ?? null, 'link' => 'Lihat guru',   'route' => 'admin.guru.index'],
        ['label' => 'Total Siswa',     'value' => $stats['siswa'] ?? null, 'link' => 'Lihat siswa',  'route' => 'admin.students.index'],
        ['label' => 'Total Kelas',     'value' => $stats['kelas'] ?? null, 'link' => 'Lihat kelas',  'route' => 'admin.classes.index'],
        ['label' => 'Mata Pelajaran',  'value' => $stats['mapel'] ?? null, 'link' => 'Lihat mapel',  'route' => 'admin.subjects.index'],
    ];

    $tindakLanjut = [
        ['Data Guru',        'Kelola akun dan data guru.',                 'admin.guru.index'],
        ['Data Siswa',       'Kelola identitas dan data akademik siswa.',  'admin.students.index'],
        ['Data Kelas',       'Kelola kelas dan tahun ajaran.',             'admin.classes.index'],
        ['Mata Pelajaran',   'Kelola data mata pelajaran sekolah.',        'admin.subjects.index'],
        ['Jadwal Pelajaran', 'Kelola jadwal kelas, guru, dan mata pelajaran.', 'admin.schedules.index'],
    ];
@endphp

{{-- Sambutan --}}
<div class="mb-8 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <h2 class="text-2xl font-bold">Selamat Datang, {{ auth()->user()->name }}!</h2>
        <p class="mt-1 text-gray-500">Ringkasan data akademik sekolah hari ini.</p>
    </div>
    <p class="text-gray-600">
        {{ now()->locale('id')->translatedFormat('l, d F Y') }}
        <span class="mx-2 text-gray-300">|</span>
        Tahun Ajaran {{ $tahunAjaran ?? '-' }}
    </p>
</div>

{{-- Kartu ringkasan --}}
<div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
    @foreach ($cards as $c)
        <div class="rounded-xl border border-gray-200 bg-white p-6">
            <p class="text-gray-600">{{ $c['label'] }}</p>
            <div class="mt-6 flex items-end justify-between">
                <span class="text-3xl font-bold">{{ $c['value'] ?? '--' }}</span>
                <a href="{{ $r($c['route']) }}" class="text-sm text-blue-700 hover:underline">{{ $c['link'] }}</a>
            </div>
        </div>
    @endforeach
</div>

{{-- Panel bawah --}}
<div class="mt-6 grid gap-6 lg:grid-cols-3">

    {{-- Jadwal hari ini --}}
    <section class="rounded-xl border border-gray-200 bg-white lg:col-span-2">
        <div class="flex items-start justify-between border-b border-gray-200 p-6">
            <div>
                <h3 class="text-lg font-semibold">Jadwal Pelajaran Hari Ini</h3>
                <p class="text-sm text-gray-500">Daftar kegiatan belajar mengajar di sekolah.</p>
            </div>
            <a href="{{ $r('admin.schedules.index') }}" class="text-sm text-blue-700 hover:underline">Lihat semua</a>
        </div>

        @if (!empty($jadwalHariIni) && count($jadwalHariIni))
            <div class="divide-y divide-gray-100">
                @foreach ($jadwalHariIni as $j)
                    <div class="flex items-center justify-between px-6 py-4">
                        <div>
                            <p class="font-medium">{{ $j->mapel->nama ?? '-' }}</p>
                            <p class="text-sm text-gray-500">{{ $j->kelas->nama ?? '-' }} &middot; {{ $j->guru->name ?? '-' }}</p>
                        </div>
                        <span class="text-sm text-gray-600">{{ $j->jam_mulai ?? '' }} - {{ $j->jam_selesai ?? '' }}</span>
                    </div>
                @endforeach
            </div>
        @else
            <div class="flex min-h-[260px] items-center justify-center p-6">
                <p class="text-gray-500">Belum ada informasi jadwal yang ditampilkan.</p>
            </div>
        @endif
    </section>

    {{-- Akses cepat --}}
    <section class="rounded-xl border border-gray-200 bg-white">
        <div class="border-b border-gray-200 p-6">
            <h3 class="text-lg font-semibold">Tindak Lanjut &amp; Informasi</h3>
            <p class="text-sm text-gray-500">Akses cepat pengelolaan data.</p>
        </div>
        <div class="divide-y divide-gray-100">
            @foreach ($tindakLanjut as [$judul, $desc, $route])
                <a href="{{ $r($route) }}" class="block px-6 py-4 hover:bg-gray-50">
                    <p class="font-medium">{{ $judul }}</p>
                    <p class="text-sm text-gray-500">{{ $desc }}</p>
                </a>
            @endforeach
        </div>
    </section>
</div>
@endsection