
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Masuk - SMA Negeri 1 Sukamara</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Inter', ui-sans-serif, system-ui, sans-serif;
        }

        /* Background foto sekolah */
        .login-photo {
            position: absolute;
            inset: 0;
            background-image: url('{{ asset("images/bg_sekolah.jpeg") }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            animation: photoZoom 2s cubic-bezier(.22, 1, .36, 1) both;
        }

        /* Animasi masuk */
        @keyframes photoZoom {
            from {
                transform: scale(1.12);
                opacity: .3;
            }
            to {
                transform: scale(1);
                opacity: 1;
            }
        }

        @keyframes swooshIn {
            from {
                transform: translateX(-6%);
                opacity: 0;
            }
            to {
                transform: none;
                opacity: 1;
            }
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(26px);
            }
            to {
                opacity: 1;
                transform: none;
            }
        }

        @keyframes fadeLeft {
            from {
                opacity: 0;
                transform: translateX(-34px);
            }
            to {
                opacity: 1;
                transform: none;
            }
        }

        @keyframes popIn {
            from {
                opacity: 0;
                transform: translateY(14px) scale(.88);
            }
            to {
                opacity: 1;
                transform: none;
            }
        }

        @keyframes shine {
            0% {
                left: -60%;
            }
            35%, 100% {
                left: 130%;
            }
        }

        .swoosh-in {
            animation: swooshIn 1.3s cubic-bezier(.22, 1, .36, 1) .1s both;
        }

        .anim-up {
            animation: fadeUp .8s cubic-bezier(.22, 1, .36, 1) var(--d, 0s) backwards;
        }

        .anim-left {
            animation: fadeLeft .9s cubic-bezier(.22, 1, .36, 1) var(--d, 0s) backwards;
        }

        .anim-pop {
            animation: popIn .7s cubic-bezier(.34, 1.56, .64, 1) var(--d, 0s) backwards;
        }

        /* Efek tombol login */
        .btn-login {
            position: relative;
            overflow: hidden;
            transition: transform .2s ease, filter .2s ease;
        }

        .btn-login:hover {
            transform: translateY(-2px);
        }

        .btn-login:active {
            transform: none;
        }

        .btn-login::after {
            content: '';
            position: absolute;
            top: 0;
            left: -60%;
            width: 40%;
            height: 100%;
            background: linear-gradient(
                120deg,
                transparent,
                rgba(255, 255, 255, .35),
                transparent
            );
            transform: skewX(-20deg);
            animation: shine 4s ease-in-out 2.5s infinite;
        }

        /* Menghormati pengaturan animasi perangkat */
        @media (prefers-reduced-motion: reduce) {
            .login-photo,
            .swoosh-in,
            .anim-up,
            .anim-left,
            .anim-pop,
            .btn-login::after {
                animation: none !important;
            }
        }
    
        /* Panel kiri responsif */
        .brand-logo { width: 56px; height: 56px; }
        .brand-name { font-size: clamp(1rem, 4.5vw, 1.5rem); }
        .brand-title { font-size: clamp(1.875rem, 7vw, 3rem); line-height: 1.15; }

        @media (min-width: 1024px) {
            section.brand-panel {
                width: 33%;
                padding: clamp(1.25rem, 5vh, 3.5rem) 0 clamp(1.25rem, 5vh, 3.5rem) 3vw;
            }
            .brand-logo { width: clamp(44px, 4.2vw, 78px); height: clamp(44px, 4.2vw, 78px); }
            .brand-name { font-size: clamp(0.9rem, 1.5vw, 1.5rem); }
            .brand-title { font-size: clamp(1.75rem, min(2.8vw, 7vh), 3rem); }
            .brand-desc { max-width: 27vw; font-size: clamp(0.875rem, 1.2vw, 1.125rem); }
        }
    </style>
</head>

<body class="antialiased text-slate-800">

    {{-- Bentuk lengkung pemotong panel kiri --}}
    <svg width="0" height="0" class="absolute" aria-hidden="true">
        <defs>
            <clipPath id="leftClip" clipPathUnits="objectBoundingBox">
                <path d="M0,0 H0.36 C0.30,0.28 0.37,0.7 0.46,1 H0 Z"/>
            </clipPath>
        </defs>
    </svg>

    <div class="relative min-h-screen overflow-hidden bg-slate-200">

        {{-- Background foto sekolah --}}
        <div class="login-photo"></div>

        {{-- Panel kiri berkaca buram --}}
        <div
            class="swoosh-in hidden lg:block absolute inset-0 bg-white/75 backdrop-blur-md"
            style="clip-path: url(#leftClip)"
        ></div>

        {{-- Garis lengkung biru dan emas --}}
        <svg
            class="swoosh-in hidden lg:block pointer-events-none absolute inset-0 h-full w-full"
            viewBox="0 0 100 100"
            preserveAspectRatio="none"
            aria-hidden="true"
        >
            <path
                d="M36,0 C30,28 37,70 46,100"
                fill="none"
                stroke="#ffffff"
                stroke-opacity=".45"
                stroke-width="44"
                vector-effect="non-scaling-stroke"
            />

            <path
                d="M36.6,0 C30.6,28 37.6,70 46.6,100"
                fill="none"
                stroke="#1e3a8a"
                stroke-width="18"
                vector-effect="non-scaling-stroke"
            />

            <path
                d="M38,0 C32,28 39,70 48,100"
                fill="none"
                stroke="#d6b25e"
                stroke-width="3"
                vector-effect="non-scaling-stroke"
            />
        </svg>

        <div class="relative z-10 flex min-h-screen flex-col lg:flex-row">

            {{-- ============ KIRI: BRANDING ============ --}}
            <section class="brand-panel flex flex-col justify-between gap-10 bg-white/80 p-6 backdrop-blur-md sm:p-10 lg:bg-transparent lg:backdrop-blur-none">

                {{-- Logo dan nama sekolah --}}
                <div class="anim-left flex items-center gap-3" style="--d:.4s">

                    {{-- Logo sekolah --}}
                    <svg
                        class="brand-logo shrink-0"
                        viewBox="0 0 80 80"
                        fill="none"
                    >
                        <circle
                            cx="40"
                            cy="40"
                            r="38"
                            fill="#1e3a8a"
                            stroke="#c9a24b"
                            stroke-width="3"
                        />

                        <circle cx="40" cy="40" r="28" fill="#fff"/>

                        <path
                            d="M40 17 24 24.5l16 7.5 16-7.5L40 17Z"
                            fill="#1e3a8a"
                        />

                        <path
                            d="M31 28.5v5c0 2 4 4 9 4s9-2 9-4v-5l-9 4-9-4Z"
                            fill="#12306e"
                        />

                        <path
                            d="M28 41c4-2 8-2 12 0 4-2 8-2 12 0v12c-4-2-8-2-12 0-4-2-8-2-12 0V41Z"
                            fill="#dbe6ff"
                            stroke="#1e3a8a"
                            stroke-width="1.6"
                        />
                    </svg>

                    <div class="leading-tight">
                        <div class="brand-name font-extrabold text-slate-900">
                            SMA NEGERI 1 SUKAMARA
                        </div>

                        <div class="mt-0.5 text-sm text-slate-600">
                            SIAKAD &bull; Portal Akademik Terpadu
                        </div>
                    </div>
                </div>

                {{-- Sambutan --}}
                <div class="anim-left" style="--d:.65s">

                    <p class="text-2xl font-light text-slate-700">
                        Selamat Datang
                    </p>

                    <h1 class="brand-title mt-1 font-extrabold text-[#0f1f3d]">
                        Portal Akademik<br>
                        Terpadu (SIAKAD)
                    </h1>

                    <p class="brand-desc mt-4 max-w-md text-lg leading-snug text-slate-700">
                        Akses informasi akademik, nilai, presensi, dan administrasi sekolah dalam satu platform.
                    </p>
                </div>

            </section>

            {{-- ============ KANAN: FORM LOGIN ============ --}}
            <section class="flex items-center justify-center px-4 py-10 sm:px-8 lg:ml-auto lg:w-[38%] lg:py-10 lg:pl-0 lg:pr-14">

                <div
                    class="anim-up w-full max-w-md rounded-3xl border border-white/70 bg-white/75 p-7 shadow-[0_20px_50px_-12px_rgba(15,23,42,.35)] backdrop-blur-xl sm:p-8"
                    x-data="{ show: false }"
                    style="--d:.6s"
                >

                    {{-- Judul form --}}
                    <div
                        class="anim-up flex items-start justify-between gap-3"
                        style="--d:.95s"
                    >
                        <div>
                            <h2 class="text-2xl font-extrabold uppercase tracking-tight text-[#14307a]">
                                Masuk Akun
                            </h2>

                            <div class="mt-1.5 h-1 w-12 rounded-full bg-[#d6b25e]"></div>
                        </div>

                        <span class="rounded-full border border-slate-300 bg-white/70 px-3 py-1 text-[11px] text-slate-600">
                            Admin &amp; Guru &bull; Portal Resmi
                        </span>
                    </div>

                    {{-- Session Status --}}
                    <x-auth-session-status
                        class="mt-4"
                        :status="session('status')"
                    />

                    {{-- Form Login --}}

                    @if (session('success'))
                        <div class="mb-4 p-3 rounded-lg bg-green-100 border border-green-400 text-green-800 text-sm text-center">
                            {{ session('success') }}
                        </div>
                    @endif
                    <form method="POST" action="{{ route('login') }}" class="mt-6">

                        @csrf

                        {{-- Email --}}
                        <div class="anim-up" style="--d:1.1s">

                            <label
                                for="email"
                                class="block text-sm font-medium text-slate-800"
                            >
                                Email
                            </label>

                            <div class="relative mt-1.5">

                                <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-blue-800">
                                    <svg
                                        class="h-5 w-5"
                                        viewBox="0 0 24 24"
                                        fill="currentColor"
                                    >
                                        <path d="M3 5h18a1 1 0 0 1 1 1v.4l-10 6.2L2 6.4V6a1 1 0 0 1 1-1Zm19 3.7V18a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V8.7l10 6.2 10-6.2Z"/>
                                    </svg>
                                </span>

                                <input
                                    id="email"
                                    type="text"
                                    name="email"
                                    value="{{ old('email') }}"
                                    required
                                    autofocus
                                    autocomplete="username"
                                    placeholder="nama@siakad.com"
                                    class="block w-full rounded-full border-slate-200 bg-white py-3 pl-12 pr-4 text-sm shadow-md focus:border-blue-800 focus:ring-blue-800"
                                />
                            </div>

                            <x-input-error
                                :messages="$errors->get('email')"
                                class="mt-2"
                            />
                        </div>

                        {{-- Password --}}
                        <div class="mt-5 anim-up" style="--d:1.25s">

                            <label
                                for="password"
                                class="block text-sm font-medium text-slate-800"
                            >
                                Kata Sandi
                            </label>

                            <div class="relative mt-1.5">

                                <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-blue-800">
                                    <svg
                                        class="h-5 w-5"
                                        viewBox="0 0 24 24"
                                        fill="currentColor"
                                    >
                                        <path d="M12 2a5 5 0 0 0-5 5v3H6a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8a2 2 0 0 0-2-2h-1V7a5 5 0 0 0-5-5Zm-3 8V7a3 3 0 1 1 6 0v3H9Z"/>
                                    </svg>
                                </span>

                                <input
                                    id="password"
                                    :type="show ? 'text' : 'password'"
                                    name="password"
                                    required
                                    autocomplete="current-password"
                                    placeholder="Masukkan password"
                                    class="block w-full rounded-full border-slate-200 bg-white py-3 pl-12 pr-12 text-sm shadow-md focus:border-blue-800 focus:ring-blue-800"
                                />

                                {{-- Tombol tampil/sembunyikan password --}}
                                <button
                                    type="button"
                                    @click="show = !show"
                                    class="absolute inset-y-0 right-0 flex items-center pr-4 text-slate-500 hover:text-slate-800"
                                    aria-label="Tampilkan atau sembunyikan password"
                                >
                                    <svg
                                        class="h-5 w-5"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.8"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"
                                        />

                                        <circle
                                            cx="12"
                                            cy="12"
                                            r="3"
                                            fill="currentColor"
                                        />
                                    </svg>
                                </button>
                            </div>

                            <x-input-error
                                :messages="$errors->get('password')"
                                class="mt-2"
                            />
                        </div>

                        {{-- Ingat saya dan lupa password --}}
                        <div
                            class="mt-5 flex items-center justify-between anim-up"
                            style="--d:1.4s"
                        >

                            <label
                                for="remember_me"
                                class="inline-flex items-center"
                            >
                                <input
                                    id="remember_me"
                                    type="checkbox"
                                    name="remember"
                                    class="rounded border-slate-300 text-blue-800 shadow-sm focus:ring-blue-800"
                                >

                                <span class="ms-2 text-sm text-slate-700">
                                    Ingat Saya
                                </span>
                            </label>

                            @if (Route::has('password.request'))
                                <a
                                    class="rounded-md text-sm font-medium text-blue-800 hover:underline focus:outline-none focus:ring-2 focus:ring-blue-800"
                                    href="{{ route('password.request') }}"
                                >
                                    Lupa Password?
                                </a>
                            @endif

                        </div>

                        {{-- Tombol Masuk --}}
                        <button
                            type="submit"
                            style="--d:1.55s"
                            class="btn-login anim-up mt-6 inline-flex w-full items-center justify-center gap-2 rounded-full bg-gradient-to-b from-[#2459b8] to-[#0f3a7d] px-4 py-3.5 text-sm font-bold uppercase tracking-wide text-white shadow-lg ring-2 ring-[#e0c07a]/80 transition hover:brightness-110 focus:outline-none focus:ring-offset-2 focus:ring-[#d6b25e]"
                        >
                            Masuk

                            <svg
                                class="h-4 w-4"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2.2"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M5 12h14M13 6l6 6-6 6"
                                />
                            </svg>
                        </button>

                    </form>

                    {{-- Bantuan akun --}}
                    <p
                        class="anim-up mt-5 text-center text-sm text-slate-600"
                        style="--d:1.7s"
                    >
                        Belum punya akun?

                        <button
                            type="button"
                            onclick="document.getElementById('modalKeluhan').classList.remove('hidden')"
                            class="font-medium text-blue-800 hover:underline"
                        >
                            Hubungi Admin Sekolah
                        </button>
                    </p>

                    <p
                        class="anim-up mt-2 text-center text-sm"
                        style="--d:1.8s"
                    >
                        <a
                            href="{{ route('panduan') }}"
                            class="font-medium text-blue-800 hover:underline"
                        >
                            Bantuan &amp; Panduan
                        </a>
                    </p>

                </div>
            </section>

            {{-- Pop-up Modal Keluhan --}}
            <div id="modalKeluhan" class="hidden fixed inset-0 z-50 flex items-center justify-center px-4" style="background-color: rgba(15, 23, 42, 0.65); backdrop-filter: blur(4px);">
                <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl overflow-hidden text-left border border-slate-200">
                    
                    {{-- Header Modal Biru Navy --}}
                    <div style="background-color: #1e3a8a;" class="px-6 py-4 flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-bold text-white">Hubungi Admin Sekolah</h3>
                            <p class="text-xs" style="color: #bfdbfe;">Permintaan pembuatan akun atau bantuan kendala login</p>
                        </div>
                    </div>

                    {{-- Form Isi Keluhan --}}
                    <form action="{{ route('keluhan.store') }}" method="POST" class="p-6 space-y-4">
                        @csrf
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Lengkap / NISN</label>
                            <input type="text" name="nama" required placeholder="Contoh: Budi Santoso (12345678)" 
                                class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:border-blue-800">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">No. WhatsApp / Email Aktif</label>
                            <input type="text" name="kontak" required placeholder="Contoh: 081234567890" 
                                class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:border-blue-800">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Keluhan / Permasalahan</label>
                            <textarea name="pesan" rows="3" required placeholder="Jelaskan kendala login atau akun Anda..." 
                                    class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:border-blue-800"></textarea>
                        </div>

                        {{-- Tombol Aksi --}}
                        <div class="pt-2 flex items-center justify-end gap-3 border-t border-slate-100">
                            <button type="button" 
                                    onclick="document.getElementById('modalKeluhan').classList.add('hidden')" 
                                    style="background-color: #f1f5f9; color: #334155;"
                                    class="px-4 py-2.5 rounded-lg text-sm font-semibold hover:opacity-85 transition">
                                Batal
                            </button>
                            <button type="submit" 
                                    style="background-color: #1e3a8a; color: #ffffff;"
                                    class="px-5 py-2.5 rounded-lg text-sm font-semibold shadow-md hover:opacity-90 transition">
                                Kirim Keluhan →
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>

</body>
</html>
