{{-- resources/views/layouts/admin.blade.php --}}
@php
    $menu = [
        ['label' => 'Dashboard',        'route' => 'admin.dashboard',        'match' => 'admin.dashboard',   'icon' => 'M3 12l9-9 9 9M5 10v10h5v-6h4v6h5V10'],
        ['label' => 'Data Guru',        'route' => 'admin.guru.index',       'match' => 'admin.guru.*',      'icon' => 'M12 14l9-5-9-5-9 5 9 5zm0 0v6m-5-3.5v-3'],
        ['label' => 'Data Siswa',       'route' => 'admin.students.index',      'match' => 'admin.students.*',     'icon' => 'M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-4.13a4 4 0 11-8 0 4 4 0 018 0zm6 0a3 3 0 11-6 0'],
        ['label' => 'Data Kelas',       'route' => 'admin.classes.index',      'match' => 'admin.classes.*',     'icon' => 'M3 21h18M5 21V7l7-4 7 4v14M9 21v-6h6v6'],
        ['label' => 'Mata Pelajaran',   'route' => 'admin.subjects.index',      'match' => 'admin.subjects.*',     'icon' => 'M12 6.25v13m0-13C10.83 5.48 9.25 5 7.5 5S4.17 5.48 3 6.25v13C4.17 18.48 5.75 18 7.5 18s3.33.48 4.5 1.25m0-13C13.17 5.48 14.75 5 16.5 5c1.75 0 3.33.48 4.5 1.25v13C19.83 18.48 18.25 18 16.5 18c-1.75 0-3.33.48-4.5 1.25'],
        ['label' => 'Jadwal Pelajaran', 'route' => 'admin.schedules.index',     'match' => 'admin.schedules.*',    'icon' => 'M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z'],
        ['label' => 'Pengaturan',       'route' => 'profile.edit',           'match' => 'profile.*',         'icon' => 'M10.3 4.3a1.7 1.7 0 013.4 0 1.7 1.7 0 002.5 1l.1-.1a1.7 1.7 0 012.4 2.4l-.1.1a1.7 1.7 0 001 2.5 1.7 1.7 0 010 3.4 1.7 1.7 0 00-1 2.5l.1.1a1.7 1.7 0 01-2.4 2.4l-.1-.1a1.7 1.7 0 00-2.5 1 1.7 1.7 0 01-3.4 0 1.7 1.7 0 00-2.5-1l-.1.1a1.7 1.7 0 01-2.4-2.4l.1-.1a1.7 1.7 0 00-1-2.5 1.7 1.7 0 010-3.4 1.7 1.7 0 001-2.5l-.1-.1A1.7 1.7 0 016.3 5.2l.1.1a1.7 1.7 0 002.5-1z M12 9a3 3 0 100 6 3 3 0 000-6z'],
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - SIAKAD Admin</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-100 text-gray-900">
<div x-data="{ open: false }" class="min-h-screen lg:flex">

    {{-- Overlay mobile --}}
    <div x-show="open" x-cloak @click="open = false" class="fixed inset-0 z-30 bg-black/50 lg:hidden"></div>

    {{-- SIDEBAR --}}
    <aside
        class="fixed inset-y-0 left-0 z-40 flex w-72 -translate-x-full flex-col bg-[#13264b] text-white transition-transform lg:static lg:translate-x-0"
        :class="{ 'translate-x-0': open }">

        <div class="flex items-center gap-3 border-b border-white/10 px-6 py-5">
            <svg class="h-10 w-10 shrink-0 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l9 5-9 5-9-5 9-5zm0 10v8m-9-13v8l9 5m9-13v8l-9 5"/>
            </svg>
            <div class="leading-tight">
                <p class="text-sm font-bold uppercase">Sistem Informasi Akademik</p>
                <p class="text-xs text-white/80">SIAKAD - SEKOLAH MENENGAH</p>
            </div>
        </div>

        <nav class="flex-1 space-y-1 overflow-y-auto px-4 py-6">
            @foreach ($menu as $item)
                @php
                    $active = request()->routeIs($item['match']);
                    $url = \Illuminate\Support\Facades\Route::has($item['route']) ? route($item['route']) : '#';
                @endphp
                <a href="{{ $url }}"
                   class="flex items-center gap-3 rounded-lg px-4 py-3 text-base font-medium transition
                          {{ $active ? 'bg-white/10 text-white' : 'text-white/85 hover:bg-white/5 hover:text-white' }}">
                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/>
                    </svg>
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="border-t border-white/10 p-4">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="flex w-full items-center gap-3 rounded-lg bg-white/10 px-4 py-3 text-base font-medium hover:bg-white/20">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    Logout
                </button>
            </form>
        </div>
    </aside>

    {{-- KONTEN --}}
    <div class="flex min-w-0 flex-1 flex-col">
        <header class="flex items-center justify-between border-b border-gray-200 bg-white px-6 py-5 lg:px-11">
            <div class="flex items-center gap-3">
                <button @click="open = true" class="rounded-md p-2 text-gray-600 hover:bg-gray-100 lg:hidden">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <h1 class="text-3xl font-bold">@yield('title', 'Dashboard')</h1>
            </div>

            <div class="flex items-center gap-4">
                <div class="text-right leading-tight">
                    <p class="text-lg font-semibold">{{ auth()->user()->name }}</p>
                    <p class="text-sm text-gray-500">Administrator</p>
                </div>
                <div class="flex h-14 w-14 items-center justify-center rounded-full bg-gray-200 text-lg font-bold text-[#13264b]">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
            </div>
        </header>

        <main class="flex-1 px-6 py-10 lg:px-11">
            @yield('content')
        </main>
    </div>
</div>
</body>
</html>