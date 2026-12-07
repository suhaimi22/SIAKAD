
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SIAKAD') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased">

    @if (Auth::check() && Auth::user()->role === 'guru')

        <!-- LAYOUT KHUSUS GURU -->
        <div class="min-h-screen bg-gray-100">

            <!-- Sidebar Guru -->
            @include('layouts.guru-navigation')

            <!-- Area Konten -->
            <div class="min-h-screen ml-72">

                <!-- Header Atas -->
                <header class="h-20 bg-white border-b border-gray-200 flex items-center justify-between px-8">

                    <div>
                        <h1 class="text-2xl font-bold text-gray-800">
                            Dashboard
                        </h1>
                    </div>

                    <div class="flex items-center gap-5">

                        <div class="text-right">
                            <p class="font-semibold text-gray-800">
                                {{ Auth::user()->name }}
                            </p>

                            <p class="text-sm text-gray-500">
                                Guru
                            </p>
                        </div>

                        <a href="{{ route('profile.edit') }}"
                           class="w-10 h-10 rounded-full bg-gray-200 flex items-center justify-center text-gray-600 hover:bg-gray-300"
                           title="Pengaturan Profil">
                            ⚙
                        </a>

                    </div>

                </header>

                <!-- Judul Halaman -->
                @isset($header)
                    <div class="bg-white border-b border-gray-200 px-8 py-5">
                        {{ $header }}
                    </div>
                @endisset

                <!-- Isi Halaman -->
                <main class="p-6 md:p-8">
                    {{ $slot ?? '' }}
                    @yield('content')
                </main>

            </div>
        </div>

    @else

        <!-- LAYOUT ADMIN / PENGGUNA LAIN -->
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
                {{ $slot ?? '' }}
                @yield('content')
            </main>

        </div>

    @endif

</body>
</html>
