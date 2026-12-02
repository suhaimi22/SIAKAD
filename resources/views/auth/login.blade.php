<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Masuk - SIAKAD Sekolah</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Inter', ui-sans-serif, system-ui, sans-serif; }
        .bg-grid {
            background-image:
                linear-gradient(to right, rgb(203 213 225 / .45) 1px, transparent 1px),
                linear-gradient(to bottom, rgb(203 213 225 / .45) 1px, transparent 1px);
            background-size: 35px 35px;
        }
    </style>
</head>

<body class="min-h-screen flex flex-col bg-slate-50 text-slate-800 antialiased">

    {{-- ================= HEADER ================= --}}
    <header class="bg-white/80 backdrop-blur border-b border-slate-200 relative z-10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-[75px] flex items-center justify-between">
            <div class="flex items-center gap-3">
                {{-- Ganti dengan <img src="{{ asset('images/logo.png') }}" class="h-10"> jika punya logo sendiri --}}
                <svg class="h-10 w-10 text-slate-800" viewBox="0 0 40 40" fill="none">
                    <path d="M20 3 6 8v11c0 9 6 15 14 18 8-3 14-9 14-18V8L20 3Z" fill="#1e3a8a" stroke="#1e293b" stroke-width="2"/>
                    <path d="M12 16h7v10h-7zM21 16h7v10h-7z" fill="#fff"/>
                </svg>
                <div class="leading-tight">
                    <div class="font-bold text-[17px] text-slate-900">SIAKAD SEKOLAH</div>
                    <div class="text-[13px] text-slate-500">Sistem Informasi Akademik</div>
                </div>
            </div>

            <div class="hidden sm:flex items-center gap-6 text-sm">
                <span class="px-3 py-1.5 rounded-full border border-slate-300 bg-white font-medium text-slate-800">
                    Tahun Ajaran: 2026/2027 &bull; Ganjil
                </span>
                <a href="#" class="text-slate-500 hover:text-slate-900">Bantuan</a>
            </div>
        </div>
    </header>

    {{-- ================= MAIN ================= --}}
    <main class="flex-1 relative overflow-hidden flex items-center justify-center px-4 py-10">

        {{-- Dekorasi latar --}}
        <div class="pointer-events-none absolute -top-24 -right-24 w-[420px] h-[420px] hidden md:block">
            <div class="absolute inset-0 rounded-full border border-slate-200 overflow-hidden">
                <div class="absolute inset-0 bg-grid"></div>
            </div>
        </div>
        <div class="pointer-events-none absolute -bottom-40 -left-32 w-[520px] h-[520px] rounded-full border border-slate-200 hidden md:block"></div>

        {{-- Gambar gedung (opsional): taruh file di public/images/gedung.png --}}
        <img src="{{ asset('images/gedung.png') }}" alt=""
             class="pointer-events-none absolute bottom-0 left-0 w-[420px] opacity-40 hidden lg:block"
             onerror="this.style.display='none'">

        {{-- ============ CARD ============ --}}
        <div class="relative w-full max-w-4xl bg-white rounded-2xl shadow-[0_20px_50px_-12px_rgba(15,23,42,.18)] border border-slate-200 overflow-hidden grid md:grid-cols-2">

            {{-- Panel kiri: branding --}}
            <div class="hidden md:flex flex-col justify-center p-10 bg-gradient-to-br from-white to-blue-50/60 relative">
                <div class="pointer-events-none absolute -top-12 right-0 w-40 h-40 rounded-full border border-slate-200"></div>
                <div class="pointer-events-none absolute -bottom-16 right-10 w-44 h-44 rounded-full border border-slate-200"></div>

                <div class="relative">
                    <div class="h-[72px] w-[72px] rounded-full bg-white shadow-md border border-slate-200 flex items-center justify-center mb-8">
                        <svg class="h-10 w-10" viewBox="0 0 40 40" fill="none">
                            <path d="M20 8 5 15l15 7 15-7-15-7Z" fill="#1d4ed8"/>
                            <path d="M11 19v6c0 2 4 4 9 4s9-2 9-4v-6l-9 4-9-4Z" fill="#1e3a8a"/>
                            <path d="M8 29h24v3H8z" fill="#d6b98a"/>
                        </svg>
                    </div>

                    <h1 class="text-[34px] font-extrabold tracking-tight text-slate-900 leading-tight">SIAKAD Sekolah</h1>
                    <p class="mt-1 text-slate-500">Portal Akademik Terpadu</p>

                    <h2 class="mt-8 font-semibold text-slate-900">Selamat Datang di SIAKAD</h2>
                    <p class="mt-1 text-sm text-slate-600">Sistem Informasi Akademik Terpadu Sekolah</p>
                </div>
            </div>

            {{-- Panel kanan: form login --}}
            <div class="p-8 sm:p-10" x-data="{ role: 'admin', show: false }">

                <h2 class="text-2xl font-bold text-slate-900">Masuk Akun</h2>
                <p class="text-sm text-slate-500 mt-1">Silakan pilih peran untuk melanjutkan</p>

                <!-- Session Status -->
                <x-auth-session-status class="mt-4" :status="session('status')" />

                {{-- Tab peran (tampilan saja, tidak mengubah proses login) --}}
                <div class="mt-6 grid grid-cols-2 gap-1 p-1 rounded-lg bg-slate-100">
                    <button type="button" @click="role = 'admin'"
                        :class="role === 'admin' ? 'bg-slate-900 text-white shadow' : 'text-slate-500 hover:text-slate-800'"
                        class="py-2 rounded-md text-sm font-semibold transition">Admin</button>
                    <button type="button" @click="role = 'guru'"
                        :class="role === 'guru' ? 'bg-slate-900 text-white shadow' : 'text-slate-500 hover:text-slate-800'"
                        class="py-2 rounded-md text-sm font-semibold transition">Guru</button>
                </div>

                <form method="POST" action="{{ route('login') }}" class="mt-6">
                    @csrf
                    <input type="hidden" name="role" :value="role">

                    <!-- Email Address -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-slate-800">Email</label>
                        <div class="relative mt-1.5">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 7l9 6 9-6M4 5h16a1 1 0 011 1v12a1 1 0 01-1 1H4a1 1 0 01-1-1V6a1 1 0 011-1z"/></svg>
                            </span>
                            <input id="email" type="email" name="email" value="{{ old('email') }}"
                                required autofocus autocomplete="username" placeholder="nama@siakad.com"
                                class="block w-full rounded-lg border-slate-300 bg-white pl-10 py-2.5 text-sm shadow-sm focus:border-slate-900 focus:ring-slate-900" />
                        </div>
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <!-- Password -->
                    <div class="mt-5">
                        <label for="password" class="block text-sm font-medium text-slate-800">Password</label>
                        <div class="relative mt-1.5">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><rect x="5" y="11" width="14" height="9" rx="2"/><path stroke-linecap="round" d="M8 11V8a4 4 0 118 0v3"/></svg>
                            </span>
                            <input id="password" :type="show ? 'text' : 'password'" name="password"
                                required autocomplete="current-password" placeholder="Masukkan password"
                                class="block w-full rounded-lg border-slate-300 bg-white pl-10 pr-11 py-2.5 text-sm shadow-sm focus:border-slate-900 focus:ring-slate-900" />
                            <button type="button" @click="show = !show"
                                class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-700"
                                aria-label="Tampilkan atau sembunyikan password">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                            </button>
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <!-- Remember Me + Forgot -->
                    <div class="mt-5 flex items-center justify-between">
                        <label for="remember_me" class="inline-flex items-center">
                            <input id="remember_me" type="checkbox" name="remember"
                                class="rounded border-slate-300 text-slate-900 shadow-sm focus:ring-slate-900">
                            <span class="ms-2 text-sm text-slate-700">{{ __('Remember me') }}</span>
                        </label>

                        @if (Route::has('password.request'))
                            <a class="text-sm text-blue-800 hover:underline rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-slate-900"
                               href="{{ route('password.request') }}">
                                {{ __('Forgot your password?') }}
                            </a>
                        @endif
                    </div>

                    <!-- Submit -->
                    <button type="submit"
                        class="mt-6 w-full inline-flex items-center justify-center gap-2 rounded-lg bg-slate-900 px-4 py-3 text-sm font-semibold text-white hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-slate-900 transition">
                        LOG IN / MASUK
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </button>
                </form>
            </div>
        </div>
    </main>

    {{-- ================= FOOTER ================= --}}
    <footer class="border-t border-slate-200 bg-white/80 py-4 text-center text-sm text-slate-500">
        &copy; {{ date('Y') }} SIAKAD Sekolah &bull; Sistem Informasi Akademik &bull; Hak Cipta Dilindungi
    </footer>

</body>
</html>