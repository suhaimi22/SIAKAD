<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SIAKAD') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700|source-serif-4:600,700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* Judul halaman memakai font serif seperti di desain */
        .font-title {
            font-family: 'Source Serif 4', Georgia, 'Times New Roman', serif;
            letter-spacing: -0.01em;
        }

        /* Latar area konten: biru muda lembut */
        .guru-shell {
            background: linear-gradient(180deg, #eef3fa 0%, #e6edf7 100%);
        }

        .guru-header {
            background: rgba(244, 247, 252, 0.85);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border-bottom: 1px solid #dbe3ef;
        }

        .header-btn {
            transition: background-color .2s, color .2s, border-color .2s;
        }

        .header-btn:focus-visible {
            outline: 2px solid #2563eb;
            outline-offset: 2px;
        }
    </style>
</head>

<body class="font-sans antialiased bg-gray-100">

    @if (Auth::check() && Auth::user()->role === 'guru')

        <div class="min-h-screen guru-shell">

            {{-- SIDEBAR GURU --}}
            @include('layouts.guru-navigation')

            {{-- AREA KONTEN --}}
            <div style="margin-left:224px; width:calc(100% - 224px); min-height:100vh;">

                {{-- HEADER DASHBOARD --}}
                <header class="guru-header h-[70px] box-border flex items-center justify-between px-8 sticky top-0 z-30">

                    {{-- JUDUL HALAMAN --}}
                    <h1 class="font-title text-2xl font-semibold text-[#17243a]">
                        {{-- DIUBAH (1 dari 3): judul bisa dari @section('title') atau $title --}}
                        @hasSection('title')
                            @yield('title')
                        @else
                            {{ $title ?? 'Dashboard' }}
                        @endif
                    </h1>

                    {{-- BAGIAN KANAN --}}
                    <div class="flex items-center gap-4">

                        {{-- TANGGAL DAN TAHUN AJARAN --}}
                        <div class="flex items-center gap-2 rounded-full border border-slate-300 bg-white/80 px-4 py-2 text-xs text-slate-700">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-slate-600" fill="none"
                                 viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"
                                 stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="3" y="5" width="18" height="16" rx="2"/>
                                <path d="M16 3v4M8 3v4M3 10h18"/>
                            </svg>

                            <span class="font-medium whitespace-nowrap">
                                {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d F Y') }}
                            </span>

                            <span class="text-slate-400">•</span>

                            <span class="whitespace-nowrap">Tahun Ajaran 2026/2027</span>
                        </div>

                        {{-- NAMA GURU --}}
                        <div class="text-right leading-tight">
                            <p class="text-sm font-semibold text-slate-800">{{ Auth::user()->name }}</p>
                            <p class="text-xs text-slate-500 mt-0.5">Guru</p>
                        </div>

                        {{-- PENGATURAN PROFIL --}}
                        <a href="{{ route('profile.edit') }}"
                           title="Pengaturan Profil"
                           aria-label="Pengaturan Profil"
                           class="header-btn w-10 h-10 rounded-full border border-slate-300 bg-white/80 text-slate-600 flex items-center justify-center hover:bg-blue-50 hover:text-blue-700 hover:border-blue-300">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-[18px] h-[18px]" fill="none"
                                 viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"
                                 stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="3"/>
                                <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09a1.65 1.65 0 0 0-1-1.51 1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09a1.65 1.65 0 0 0 1.51-1 1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33h0a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51h0a1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82v0a1.65 1.65 0 0 0 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/>
                            </svg>
                        </a>

                    </div>
                </header>

                {{-- KONTEN HALAMAN --}}
                <main class="p-6 md:p-8">
                    {{-- DIUBAH (2 dari 3): terima <x-app-layout> ($slot) dan @extends (@yield) --}}
                    {{ $slot ?? '' }}
                    @yield('content')
                </main>

            </div>
        </div>

    @else

        {{-- LAYOUT ADMIN / PENGGUNA LAIN --}}
        <div class="min-h-screen bg-gray-100">

            @include('layouts.navigation')

            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <main>
                {{-- DIUBAH (3 dari 3): sama seperti di atas --}}
                {{ $slot ?? '' }}
                @yield('content')
            </main>

        </div>

    @endif

</body>
</html>