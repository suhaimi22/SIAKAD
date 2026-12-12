@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
@php
    $r = fn ($name) => \Illuminate\Support\Facades\Route::has($name) ? route($name) : '#';

    $cards = [
        [
            'label'   => 'Total Guru',
            'value'   => $totalGuru  ?? 0,
            'link'    => 'Lihat guru',
            'route'   => 'admin.guru.index',
            'accent'  => 'border-l-4 border-l-[#1e3a8a]',
            'iconBox' => 'bg-blue-50 text-[#1e3a8a]',
            'icon'    => 'M12 14l9-5-9-5-9 5 9 5z M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z',
        ],
        [
            'label'   => 'Total Siswa',
            'value'   => $totalSiswa ?? 0,
            'link'    => 'Lihat siswa',
            'route'   => 'admin.students.index',
            'accent'  => 'border-l-4 border-l-emerald-600',
            'iconBox' => 'bg-emerald-50 text-emerald-700',
            'icon'    => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z',
        ],
        [
            'label'   => 'Total Kelas',
            'value'   => $totalKelas ?? 0,
            'link'    => 'Lihat kelas',
            'route'   => 'admin.classes.index',
            'accent'  => 'border-l-4 border-l-amber-500',
            'iconBox' => 'bg-amber-50 text-amber-700',
            'icon'    => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4',
        ],
        [
            'label'   => 'Mata Pelajaran',
            'value'   => $totalMapel ?? 0,
            'link'    => 'Lihat mapel',
            'route'   => 'admin.subjects.index',
            'accent'  => 'border-l-4 border-l-indigo-600',
            'iconBox' => 'bg-indigo-50 text-indigo-700',
            'icon'    => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253',
        ],
    ];

    $tindakLanjut = [
        ['Data Guru',      'Kelola akun dan data guru.',                'admin.guru.index',     'bg-blue-50 text-[#1e3a8a]'],
        ['Data Siswa',     'Kelola identitas dan data akademik siswa.', 'admin.students.index', 'bg-emerald-50 text-emerald-700'],
        ['Data Kelas',     'Kelola kelas dan tahun ajaran.',            'admin.classes.index',  'bg-amber-50 text-amber-700'],
        ['Mata Pelajaran', 'Kelola data mata pelajaran sekolah.',       'admin.subjects.index', 'bg-indigo-50 text-indigo-700'],
    ];
@endphp

{{-- Banner Sambutan --}}
<div class="mb-7 rounded-2xl border border-slate-200/80 bg-gradient-to-r from-[#0e203d] via-[#17305c] to-[#234a7d] p-6 text-white shadow-sm">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <span class="inline-block rounded-full bg-white/15 px-3 py-1 text-xs font-medium text-blue-100">
                Panel Administrator
            </span>
            <h2 class="mt-2 text-2xl font-bold tracking-tight">
                Selamat Datang, {{ auth()->user()->name }}!
            </h2>
            <p class="mt-1 text-sm text-blue-100/90">
                Ringkasan data akademik sekolah hari ini.
            </p>
        </div>

        <div class="rounded-xl bg-white/10 px-4 py-3 text-left sm:text-right">
            <p class="text-xs font-medium text-blue-100">
                {{ now()->locale('id')->translatedFormat('l, d F Y') }}
            </p>
            <p class="mt-0.5 text-sm font-semibold text-white">
                Tahun Ajaran {{ $tahunAjaran ?? '-' }}
            </p>
        </div>
    </div>
</div>

{{-- Kartu Ringkasan (Seluruh area card langsung bisa diklik) --}}
<div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
    @foreach ($cards as $c)
        <a href="{{ $r($c['route']) }}"
           class="group block rounded-2xl border border-slate-200/90 bg-white p-6 shadow-xs transition-all duration-200 hover:-translate-y-0.5 hover:border-slate-300 hover:shadow-md focus:outline-none focus-visible:ring-2 focus-visible:ring-[#234a7d] {{ $c['accent'] }}">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-sm font-medium text-slate-500 transition-colors group-hover:text-slate-700">
                        {{ $c['label'] }}
                    </p>
                    <p class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900">
                        {{ $c['value'] }}
                    </p>
                </div>

                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl transition-transform duration-200 group-hover:scale-105 {{ $c['iconBox'] }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                         stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $c['icon'] }}"/>
                    </svg>
                </div>
            </div>

            <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-3.5 text-xs font-semibold text-slate-600 group-hover:text-[#1e3a8a]">
                <span>{{ $c['link'] }}</span>
                <span class="transition-transform duration-200 group-hover:translate-x-1" aria-hidden="true">&rarr;</span>
            </div>
        </a>
    @endforeach
</div>

{{-- Panel Bawah --}}
<div class="mt-6 grid gap-6 lg:grid-cols-3">

    {{-- Kotak Keluhan & Permintaan Akun Masuk --}}
    <section class="overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-xs lg:col-span-2">
        <div class="flex items-center justify-between border-b border-slate-100 bg-slate-50/70 px-6 py-4">
            <div>
                <h3 class="text-base font-bold text-slate-900">Keluhan &amp; Permintaan Akun Masuk</h3>
                <p class="text-xs text-slate-500">Daftar pesan yang dikirim melalui halaman login.</p>
            </div>
            @if (!empty($keluhans) && count($keluhans))
                <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-800">
                    {{ count($keluhans) }} Pesan
                </span>
            @endif
        </div>

        @if (!empty($keluhans) && count($keluhans))
            <div class="divide-y divide-slate-100">
                @foreach ($keluhans as $item)
                    <div class="px-6 py-4 transition-colors hover:bg-slate-50/70">
                        <div class="flex items-center justify-between gap-2">
                            <p class="font-semibold text-slate-900">{{ $item->nama }}</p>
                            <span class="rounded-md bg-slate-100 px-2.5 py-1 text-xs text-slate-500">
                                {{ $item->created_at->diffForHumans() }}
                            </span>
                        </div>
                        <p class="mt-1 text-xs font-medium text-[#1e3a8a]">Kontak: {{ $item->kontak }}</p>
                        <p class="mt-2 rounded-xl bg-slate-50 px-3.5 py-2.5 text-sm text-slate-700">{{ $item->pesan }}</p>
                    </div>
                @endforeach
            </div>
        @else
            <div class="flex min-h-[260px] flex-col items-center justify-center p-6 text-center">
                <p class="text-sm font-medium text-slate-500">Belum ada keluhan atau permintaan akun yang masuk.</p>
            </div>
        @endif
    </section>

    {{-- Akses Cepat --}}
    <section class="overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-xs">
        <div class="border-b border-slate-100 bg-slate-50/70 px-6 py-4">
            <h3 class="text-base font-bold text-slate-900">Tindak Lanjut &amp; Informasi</h3>
            <p class="text-xs text-slate-500">Akses cepat pengelolaan data.</p>
        </div>
        <div class="divide-y divide-slate-100">
            @foreach ($tindakLanjut as [$judul, $desc, $route, $badge])
                <a href="{{ $r($route) }}"
                   class="group flex items-center justify-between gap-3 px-6 py-4 transition-colors hover:bg-slate-50">
                    <div class="flex items-center gap-3.5">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg text-xs font-bold {{ $badge }}">
                            {{ strtoupper(mb_substr($judul, 5, 1) ?: mb_substr($judul, 0, 1)) }}
                        </span>
                        <div>
                            <p class="text-sm font-semibold text-slate-800 transition-colors group-hover:text-[#1e3a8a]">
                                {{ $judul }}
                            </p>
                            <p class="text-xs text-slate-500">{{ $desc }}</p>
                        </div>
                    </div>
                    <span class="text-slate-400 transition-transform duration-200 group-hover:translate-x-1 group-hover:text-[#1e3a8a]" aria-hidden="true">
                        &rsaquo;
                    </span>
                </a>
            @endforeach
        </div>
    </section>
</div>
@endsection
