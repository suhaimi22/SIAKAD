<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('judul', 'Lupa Password') - SMA Negeri 1 Sukamara</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Inter', ui-sans-serif, system-ui, sans-serif; }

        /* Foto sekolah. Simpan di: public/images/bg_sekolah.jpeg
           Kalau gerbang kurang pas, ubah "center" jadi mis. "60% center" */
        .login-photo {
            position: absolute;
            inset: 0;
            background-image: url('{{ asset("images/bg_sekolah.jpeg") }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            animation: photoZoom 2s cubic-bezier(.22, 1, .36, 1) both;
        }

        /* ===== Animasi masuk ===== */
        @keyframes photoZoom { from { transform: scale(1.12); opacity: .3; } to { transform: scale(1); opacity: 1; } }
        @keyframes swooshIn  { from { transform: translateX(-6%); opacity: 0; } to { transform: none; opacity: 1; } }
        @keyframes fadeUp    { from { opacity: 0; transform: translateY(26px); } to { opacity: 1; transform: none; } }
        @keyframes fadeLeft  { from { opacity: 0; transform: translateX(-34px); } to { opacity: 1; transform: none; } }
        @keyframes popIn     { from { opacity: 0; transform: translateY(14px) scale(.88); } to { opacity: 1; transform: none; } }
        @keyframes shine     { 0% { left: -60%; } 35%, 100% { left: 130%; } }

        .swoosh-in { animation: swooshIn 1.3s cubic-bezier(.22, 1, .36, 1) .1s both; }
        .anim-up   { animation: fadeUp .8s cubic-bezier(.22, 1, .36, 1) var(--d, 0s) backwards; }
        .anim-left { animation: fadeLeft .9s cubic-bezier(.22, 1, .36, 1) var(--d, 0s) backwards; }
        .anim-pop  { animation: popIn .7s cubic-bezier(.34, 1.56, .64, 1) var(--d, 0s) backwards; }

        /* Efek tombol: naik sedikit saat disentuh + kilau berkala */
        .btn-login { position: relative; overflow: hidden; transition: transform .2s ease, filter .2s ease; }
        .btn-login:hover { transform: translateY(-2px); }
        .btn-login:active { transform: none; }
        .btn-login::after {
            content: '';
            position: absolute;
            top: 0; left: -60%;
            width: 40%; height: 100%;
            background: linear-gradient(120deg, transparent, rgba(255, 255, 255, .35), transparent);
            transform: skewX(-20deg);
            animation: shine 4s ease-in-out 2.5s infinite;
        }

        /* Hormati pengguna yang mematikan animasi di perangkatnya */
        @media (prefers-reduced-motion: reduce) {
            .login-photo, .swoosh-in, .anim-up, .anim-left, .anim-pop, .btn-login::after { animation: none !important; }
        }
    </style>
</head>

<body class="antialiased text-slate-800">

    {{-- Bentuk lengkung pemotong panel kiri (hanya dipakai di layar besar) --}}
    <svg width="0" height="0" class="absolute" aria-hidden="true">
        <defs>
            <clipPath id="leftClip" clipPathUnits="objectBoundingBox">
                <path d="M0,0 H0.36 C0.30,0.28 0.37,0.7 0.46,1 H0 Z"/>
            </clipPath>
        </defs>
    </svg>

    <div class="relative min-h-screen overflow-hidden bg-slate-200">

        <div class="login-photo"></div>

        {{-- Panel kiri berkaca buram dengan tepi lengkung --}}
        <div class="swoosh-in hidden lg:block absolute inset-0 bg-white/75 backdrop-blur-md" style="clip-path: url(#leftClip)"></div>

        {{-- Garis lengkung biru + emas --}}
        <svg class="swoosh-in hidden lg:block pointer-events-none absolute inset-0 h-full w-full" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true">
            <path d="M36,0 C30,28 37,70 46,100" fill="none" stroke="#ffffff" stroke-opacity=".45" stroke-width="44" vector-effect="non-scaling-stroke"/>
            <path d="M36.6,0 C30.6,28 37.6,70 46.6,100" fill="none" stroke="#1e3a8a" stroke-width="18" vector-effect="non-scaling-stroke"/>
            <path d="M38,0 C32,28 39,70 48,100" fill="none" stroke="#d6b25e" stroke-width="3" vector-effect="non-scaling-stroke"/>
        </svg>

        <div class="relative z-10 flex min-h-screen flex-col lg:flex-row">

            {{-- ============ KIRI: branding ============ --}}
            <section class="flex flex-col justify-between gap-10 bg-white/80 p-6 backdrop-blur-md sm:p-10 lg:w-[42%] lg:bg-transparent lg:p-14 lg:backdrop-blur-none">

                <div class="anim-left flex items-center gap-4" style="--d:.4s">
                    {{-- Ganti dengan <img src="{{ asset('images/logo.png') }}" class="h-[78px] w-[78px]"> jika punya logo sendiri --}}
                    <svg class="h-[78px] w-[78px] shrink-0" viewBox="0 0 80 80" fill="none">
                        <circle cx="40" cy="40" r="38" fill="#1e3a8a" stroke="#c9a24b" stroke-width="3"/>
                        <circle cx="40" cy="40" r="28" fill="#fff"/>
                        <path d="M40 17 24 24.5l16 7.5 16-7.5L40 17Z" fill="#1e3a8a"/>
                        <path d="M31 28.5v5c0 2 4 4 9 4s9-2 9-4v-5l-9 4-9-4Z" fill="#12306e"/>
                        <path d="M28 41c4-2 8-2 12 0 4-2 8-2 12 0v12c-4-2-8-2-12 0-4-2-8-2-12 0V41Z" fill="#dbe6ff" stroke="#1e3a8a" stroke-width="1.6"/>
                    </svg>
                    <div class="leading-tight">
                        <div class="text-xl font-extrabold text-slate-900 sm:text-2xl">SMA NEGERI 1 SUKAMARA</div>
                        <div class="mt-0.5 text-sm text-slate-600">SIAKAD &bull; Portal Akademik Terpadu</div>
                    </div>
                </div>

                <div class="anim-left" style="--d:.65s">
                    <p class="text-2xl font-light text-slate-700">@yield('kiri-kecil')</p>
                    <h1 class="mt-1 text-4xl font-extrabold leading-tight text-[#0f1f3d] sm:text-5xl">@yield('kiri-judul')</h1>
                    <p class="mt-4 max-w-md text-lg leading-snug text-slate-700">@yield('kiri-teks')</p>
                </div>

                <div></div>
            </section>

            {{-- ============ KANAN: kartu (isi berbeda tiap halaman) ============ --}}
            <section class="flex items-center justify-center px-4 py-10 sm:px-8 lg:ml-auto lg:w-[38%] lg:py-10 lg:pl-0 lg:pr-14">
                <div class="anim-up w-full max-w-md rounded-3xl border border-white/70 bg-white/75 p-7 shadow-[0_20px_50px_-12px_rgba(15,23,42,.35)] backdrop-blur-xl sm:p-8" style="--d:.6s">
                    @yield('kartu')
                </div>
            </section>
        </div>
    </div>

</body>
</html>