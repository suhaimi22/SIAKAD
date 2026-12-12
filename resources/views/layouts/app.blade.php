<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SIAKAD') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet">

    {{-- Terapkan status sidebar desktop SEBELUM render agar tidak berkedip saat pindah halaman --}}
    <script>
        try {
            if (localStorage.getItem('siakad.sidebarOpen') === 'false') {
                document.documentElement.classList.add('sidebar-closed');
            }
        } catch (e) {}
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --sidebar-w: 256px;
            --header-h: 72px;
            --sidebar-bg: #0e203d;
            --sidebar-active: #243654;
            --sidebar-text: #cbd5e1;
            --sidebar-muted: #94a3b8;
            --sidebar-border: rgba(255, 255, 255, 0.08);
            --page-bg: #f4f7fc;
        }

        [x-cloak] { display: none !important; }

        /* ===== SIDEBAR DESKTOP & MOBILE ===== */
        .app-sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: var(--sidebar-w);
            background: var(--sidebar-bg);
            color: #fff;
            display: flex;
            flex-direction: column;
            z-index: 40;
            transform: translateX(0);
            transition: transform .25s cubic-bezier(.4, 0, .2, 1);
            box-shadow: 0 20px 25px -5px rgba(15, 23, 42, 0.25);
        }

        @media (min-width: 1024px) {
            .app-sidebar {
                box-shadow: none;
            }
        }

        /* ===== AREA KONTEN ===== */
        .app-content {
            margin-left: var(--sidebar-w);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin-left .25s cubic-bezier(.4, 0, .2, 1);
        }

        .app-header {
            height: var(--header-h);
            position: sticky;
            top: 0;
            z-index: 20;
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border-bottom: 1px solid #e2e8f0;
        }

        /* Status tertutup di desktop */
        .sidebar-closed .app-sidebar {
            transform: translateX(-100%);
        }
        .sidebar-closed .app-content {
            margin-left: 0;
        }

        /* Layar < 1024px: sidebar disembunyikan secara default, muncul saat .is-mobile-open */
        @media (max-width: 1023px) {
            .app-sidebar {
                transform: translateX(-100%);
            }
            .app-content {
                margin-left: 0 !important;
            }
            .is-mobile-open .app-sidebar {
                transform: translateX(0);
            }
        }
    </style>
</head>

<body class="font-sans antialiased" style="background-color: var(--page-bg);">

@php
    $user = Auth::user();
    $role = $user->role ?? null;

    $roleLabel = match ($role) {
        'admin' => 'Administrator',
        'guru'  => 'Guru',
        'siswa' => 'Siswa',
        default => ucfirst($role ?? 'Pengguna'),
    };
@endphp

@auth

    <div x-data="{
            sidebarOpen: !document.documentElement.classList.contains('sidebar-closed'),
            mobileOpen: false,
            toggle() {
                if (window.innerWidth < 1024) {
                    this.mobileOpen = !this.mobileOpen;
                    return;
                }
                this.sidebarOpen = !this.sidebarOpen;
                document.documentElement.classList.toggle('sidebar-closed', !this.sidebarOpen);
                try { localStorage.setItem('siakad.sidebarOpen', this.sidebarOpen); } catch (e) {}
            },
            closeMobile() {
                this.mobileOpen = false;
            }
         }"
         x-init="$watch('mobileOpen', value => {
             document.body.classList.toggle('overflow-hidden', value && window.innerWidth < 1024);
         })"
         :class="{ 'is-mobile-open': mobileOpen }"
         @keydown.escape.window="closeMobile()"
         @resize.window="if (window.innerWidth >= 1024) closeMobile()"
         @click="if ($event.target.closest('a[href]') && window.innerWidth < 1024) closeMobile()"
         class="min-h-screen">

        {{-- ==================== SIDEBAR (file terpisah per peran) ==================== --}}
        @if ($role === 'admin')
            @include('layouts.admin-sidebar')
        @elseif ($role === 'guru')
            @include('layouts.guru-navigation')
        @else
            @include('layouts.sidebar', [
                'roleLabel' => $roleLabel,
                'menuItems' => [
                    ['label' => 'Dashboard', 'route' => 'dashboard', 'icon' => 'home', 'active' => ['dashboard']],
                ],
            ])
        @endif

        {{-- Latar belakang gelap saat sidebar dibuka di layar < 1024px; klik di luar sidebar akan menutupnya --}}
        <div x-show="mobileOpen"
             x-cloak
             x-transition.opacity.duration.200ms
             @click="closeMobile()"
             aria-hidden="true"
             class="fixed inset-0 z-30 bg-slate-950/60 backdrop-blur-[1px] lg:hidden"></div>

        {{-- ==================== KONTEN ==================== --}}
        <div class="app-content">

            <header class="app-header flex items-center justify-between gap-4 px-4 sm:px-8">
                <div class="flex items-center gap-3 min-w-0">
                    <button @click="toggle()"
                            type="button"
                            title="Tampilkan / sembunyikan menu"
                            aria-label="Tampilkan / sembunyikan menu"
                            :aria-expanded="window.innerWidth < 1024 ? mobileOpen : sidebarOpen"
                            class="p-2 -ml-2 rounded-lg text-slate-600 hover:bg-slate-100 hover:text-slate-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none"
                             viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>

                    <h1 class="text-xl sm:text-2xl font-bold text-slate-900 truncate">
                        @isset($header)
                            {{ $header }}
                        @elseif (View::hasSection('title'))
                            @yield('title')
                        @else
                            {{ $title ?? 'Dashboard' }}
                        @endisset
                    </h1>
                </div>

                <div class="flex items-center gap-4 shrink-0">
                    <div class="hidden md:flex items-center gap-2 rounded-full border border-slate-200 bg-slate-50 px-4 py-2 text-xs font-medium text-slate-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                             stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <span class="whitespace-nowrap">
                            {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d F Y') }}
                        </span>
                    </div>

                    <div class="hidden sm:block text-right leading-tight">
                        <p class="text-sm font-semibold text-slate-800">{{ $user->name }}</p>
                        <p class="text-xs text-slate-500 mt-0.5">{{ $roleLabel }}</p>
                    </div>

                    <a href="{{ route('profile.edit') }}" title="Pengaturan Profil" aria-label="Pengaturan Profil"
                       class="w-10 h-10 rounded-full bg-slate-200 text-slate-700 text-base font-bold flex items-center justify-center hover:bg-blue-100 hover:text-blue-700 transition">
                        {{ strtoupper(mb_substr($user->name, 0, 1)) }}
                    </a>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 lg:p-8">
                {{ $slot ?? '' }}
                @yield('content')
            </main>
        </div>
    </div>

@else

    {{-- ==================== BELUM LOGIN ==================== --}}
    <div class="min-h-screen flex flex-col">
        <header class="app-header flex items-center justify-between px-4 sm:px-8">
            <div class="flex items-center gap-3 text-slate-900">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24"
                     stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
                    <polyline points="3.27 6.96 12 12.01 20.73 6.96"/>
                    <line x1="12" y1="22.08" x2="12" y2="12"/>
                </svg>
                <span class="font-bold">{{ config('app.name', 'SIAKAD') }}</span>
            </div>

            @if (Route::has('login'))
                <a href="{{ route('login') }}"
                   class="rounded-lg bg-[#0e203d] px-4 py-2 text-sm font-semibold text-white hover:bg-[#243654] transition">
                    Masuk
                </a>
            @endif
        </header>

        <main class="flex-1 p-4 sm:p-6 lg:p-8">
            {{ $slot ?? '' }}
            @yield('content')
        </main>
    </div>

@endauth

</body>
</html>
