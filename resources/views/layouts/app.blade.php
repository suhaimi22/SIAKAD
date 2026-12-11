<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SIAKAD') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet">

    {{-- Terapkan status sidebar SEBELUM halaman tampil, supaya tidak berkedip saat pindah halaman --}}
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

        /* ===== SIDEBAR (sama untuk guru & admin) ===== */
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
            transition: transform .25s ease;
        }
        .app-sidebar__brand {
            height: var(--header-h);
            flex-shrink: 0;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 20px;
            border-bottom: 1px solid var(--sidebar-border);
        }
        .app-sidebar__nav {
            flex: 1;
            overflow-y: auto;
            padding: 20px 16px;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        .app-sidebar__label {
            padding: 12px 16px 6px;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: var(--sidebar-muted);
        }
        .nav-link {
            display: flex;
            align-items: center;
            gap: 14px;
            height: 44px;
            padding: 0 16px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 500;
            color: var(--sidebar-text);
            transition: background-color .15s, color .15s;
        }
        .nav-link svg { width: 20px; height: 20px; flex-shrink: 0; }
        .nav-link:hover { background: rgba(255, 255, 255, 0.08); color: #fff; }
        .nav-link.is-active { background: var(--sidebar-active); color: #fff; font-weight: 600; }
        .nav-link:focus-visible { outline: 2px solid #60a5fa; outline-offset: 2px; }
        .nav-link--danger:hover { background: rgba(239, 68, 68, 0.18); color: #fecaca; }

        /* ===== AREA KONTEN ===== */
        .app-content {
            margin-left: var(--sidebar-w);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin-left .25s ease;
        }
        .app-header {
            height: var(--header-h);
            position: sticky;
            top: 0;
            z-index: 30;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border-bottom: 1px solid #e2e8f0;
        }

        /* Sidebar disembunyikan (desktop) */
        .sidebar-closed .app-sidebar { transform: translateX(-100%); }
        .sidebar-closed .app-content { margin-left: 0; }

        /* Layar kecil: sidebar jadi laci yang bisa dibuka-tutup */
        @media (max-width: 1023px) {
            .app-sidebar { transform: translateX(-100%); }
            .app-content { margin-left: 0 !important; }
            .sidebar-mobile-open .app-sidebar { transform: translateX(0); }
        }
    </style>
</head>

<body class="font-sans antialiased" style="background-color: var(--page-bg);">

@php
    $user = Auth::user();
    $role = $user->role ?? null;
@endphp

@if (Auth::check())

    @php
        /*
         | Daftar menu per peran.
         | 'icon' berisi satu atau beberapa path SVG (stroke).
         | 'active' berisi pola URL untuk menandai menu yang sedang dibuka.
         */
        $icons = [
            'home'     => ['M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
            'teacher'  => ['M12 14l9-5-9-5-9 5 9 5z', 'M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z'],
            'users'    => ['M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
            'building' => ['M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4'],
            'book'     => ['M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253'],
            'calendar' => ['M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
            'clipboard'=> ['M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4'],
            'chart'    => ['M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
            'settings' => ['M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z', 'M15 12a3 3 0 11-6 0 3 3 0 016 0z'],
            'logout'   => ['M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1'],
        ];

        /*
         | Menu memakai NAMA ROUTE dari routes/web.php (bukan URL ketikan),
         | jadi tidak akan 404 selama route-nya ada.
         | 'route'  = nama route tujuan
         | 'active' = pola nama route yang membuat menu ini menyala
         */
        $menus = [
            'admin' => [
                ['label' => 'Dashboard',      'route' => 'admin.dashboard',       'icon' => 'home',     'active' => ['admin.dashboard']],
                ['label' => 'Data Guru',      'route' => 'admin.guru.index',      'icon' => 'teacher',  'active' => ['admin.guru.*']],
                ['label' => 'Data Siswa',     'route' => 'admin.students.index',  'icon' => 'users',    'active' => ['admin.students.*']],
                ['label' => 'Data Kelas',     'route' => 'admin.classes.index',   'icon' => 'building', 'active' => ['admin.classes.*']],
                ['label' => 'Mata Pelajaran', 'route' => 'admin.subjects.index',  'icon' => 'book',     'active' => ['admin.subjects.*']],
                ['label' => 'Jadwal',         'route' => 'admin.schedules.index', 'icon' => 'calendar', 'active' => ['admin.schedules.*']],
            ],
            'guru' => [
                ['label' => 'Dashboard',       'route' => 'guru.dashboard',     'icon' => 'home',      'active' => ['guru.dashboard']],
                ['label' => 'Jadwal Mengajar', 'route' => 'guru.jadwal.index',  'icon' => 'calendar',  'active' => ['guru.jadwal.*']],
                ['label' => 'Kelas & Siswa',   'route' => 'guru.kelas.index',   'icon' => 'building',  'active' => ['guru.kelas.*']],
                ['label' => 'Absensi',         'route' => 'guru.absensi.index', 'icon' => 'clipboard', 'active' => ['guru.absensi.*']],
                ['label' => 'Nilai Siswa',     'route' => 'guru.grades.index',  'icon' => 'chart',     'active' => ['guru.grades.*']],
            ],
        ];

        // Peran lain mendapat menu dasar: Dashboard
        $menuItems = $menus[$role] ?? [
            ['label' => 'Dashboard', 'route' => 'dashboard', 'icon' => 'home', 'active' => ['dashboard']],
        ];

        // Lewati menu yang route-nya belum terdaftar, supaya halaman tidak error
        $menuItems = array_filter($menuItems, fn ($item) => Route::has($item['route']));

        $roleLabel = match ($role) {
            'admin' => 'Administrator',
            'guru'  => 'Guru',
            'siswa' => 'Siswa',
            default => ucfirst($role ?? 'Pengguna'),
        };
    @endphp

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
            }
         }"
         :class="{ 'sidebar-mobile-open': mobileOpen }"
         @keydown.escape.window="mobileOpen = false"
         class="min-h-screen">

        {{-- ==================== SIDEBAR ==================== --}}
        <aside class="app-sidebar select-none" aria-label="Navigasi utama">

            {{-- Logo & nama aplikasi (tinggi sama dengan header) --}}
            <div class="app-sidebar__brand">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 shrink-0" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
                    <polyline points="3.27 6.96 12 12.01 20.73 6.96"/>
                    <line x1="12" y1="22.08" x2="12" y2="12"/>
                </svg>
                <div class="min-w-0">
                    <div class="text-[12px] font-bold leading-snug tracking-wide uppercase">Sistem Informasi Akademik</div>
                    <div class="text-[10px] mt-0.5 tracking-wide" style="color: var(--sidebar-muted);">SIAKAD - Sekolah Menengah</div>
                </div>
            </div>

            {{-- Menu --}}
            <nav class="app-sidebar__nav">
                <div class="app-sidebar__label">Menu {{ $roleLabel }}</div>

                @foreach ($menuItems as $item)
                    @php $isActive = request()->routeIs(...$item['active']); @endphp
                    <a href="{{ route($item['route']) }}"
                       class="nav-link {{ $isActive ? 'is-active' : '' }}"
                       @if ($isActive) aria-current="page" @endif>
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                             stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            @foreach ($icons[$item['icon']] as $d)
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $d }}"/>
                            @endforeach
                        </svg>
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach

                <div class="app-sidebar__label mt-3">Akun</div>

                @php $isProfile = request()->routeIs('profile.*'); @endphp
                <a href="{{ route('profile.edit') }}"
                   class="nav-link {{ $isProfile ? 'is-active' : '' }}"
                   @if ($isProfile) aria-current="page" @endif>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                         stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        @foreach ($icons['settings'] as $d)
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $d }}"/>
                        @endforeach
                    </svg>
                    <span>Pengaturan</span>
                </a>
            </nav>

            {{-- Logout --}}
            <div class="p-4 shrink-0" style="border-top: 1px solid var(--sidebar-border);">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="nav-link nav-link--danger w-full">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                             stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $icons['logout'][0] }}"/>
                        </svg>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- Latar gelap saat sidebar dibuka di layar kecil --}}
        <div x-show="mobileOpen" x-cloak x-transition.opacity
             @click="mobileOpen = false"
             class="fixed inset-0 z-30 bg-slate-900/50 lg:hidden"></div>

        {{-- ==================== KONTEN ==================== --}}
        <div class="app-content">

            <header class="app-header flex items-center justify-between gap-4 px-4 sm:px-8">
                <div class="flex items-center gap-3 min-w-0">
                    <button @click="toggle()" type="button"
                            title="Tampilkan / sembunyikan menu"
                            aria-label="Tampilkan / sembunyikan menu"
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
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $icons['calendar'][0] }}"/>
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

{{-- ==================== BELUM LOGIN ==================== --}}
@else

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

@endif

</body>
</html>