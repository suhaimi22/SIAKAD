@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
@php
    $r = fn ($name) => \Illuminate\Support\Facades\Route::has($name) ? route($name) : '#';

    $cards = [
        [
            'label'   => 'Total Guru',
            'value'   => $totalGuru ?? 0,
            'link'    => 'Lihat guru',
            'route'   => 'admin.guru.index',
            'accent'  => 'border-l-4 border-l-[#172b4d]',
            'iconBox' => 'bg-[#eaf0f8] text-[#172b4d]',
            'btnBox'  => 'bg-[#172b4d] text-white group-hover:bg-[#234173]',
            'hover'   => 'hover:border-[#172b4d]/40',
            'icon'    => 'M12 14l9-5-9-5-9 5 9 5z M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z',
        ],
        [
            'label'   => 'Total Siswa',
            'value'   => $totalSiswa ?? 0,
            'link'    => 'Lihat siswa',
            'route'   => 'admin.students.index',
            'accent'  => 'border-l-4 border-l-[#1d4ed8]',
            'iconBox' => 'bg-blue-50 text-[#1d4ed8]',
            'btnBox'  => 'bg-[#1d4ed8] text-white group-hover:bg-[#1e40af]',
            'hover'   => 'hover:border-blue-400',
            'icon'    => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z',
        ],
        [
            'label'   => 'Total Kelas',
            'value'   => $totalKelas ?? 0,
            'link'    => 'Lihat kelas',
            'route'   => 'admin.classes.index',
            'accent'  => 'border-l-4 border-l-[#0284c7]',
            'iconBox' => 'bg-sky-50 text-[#0284c7]',
            'btnBox'  => 'bg-[#0284c7] text-white group-hover:bg-[#0369a1]',
            'hover'   => 'hover:border-sky-400',
            'icon'    => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4',
        ],
        [
            'label'   => 'Mata Pelajaran',
            'value'   => $totalMapel ?? 0,
            'link'    => 'Lihat mapel',
            'route'   => 'admin.subjects.index',
            'accent'  => 'border-l-4 border-l-[#4338ca]',
            'iconBox' => 'bg-indigo-50 text-[#4338ca]',
            'btnBox'  => 'bg-[#4338ca] text-white group-hover:bg-[#3730a3]',
            'hover'   => 'hover:border-indigo-400',
            'icon'    => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253',
        ],
    ];

    $jumlahKeluhan = !empty($keluhans) ? count($keluhans) : 0;

    $linkSelesai = fn ($id) => \Illuminate\Support\Facades\Route::has('admin.keluhan.selesai')
        ? route('admin.keluhan.selesai', $id)
        : null;

    $nomorWa = function ($kontak) {
        $kontak = (string) $kontak;
        $angka = preg_replace('/\D+/', '', $kontak);

        if (strlen($angka) < 9 || preg_match('/[A-Za-z@]/', $kontak)) {
            return null;
        }

        if (str_starts_with($angka, '0')) return '62' . substr($angka, 1);
        if (str_starts_with($angka, '62')) return $angka;
        if (str_starts_with($angka, '8')) return '62' . $angka;

        return $angka;
    };
@endphp

@if (session('success'))
    <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">
        {{ session('success') }}
    </div>
@endif

<div class="space-y-6">

    {{-- BANNER SAMBUTAN --}}
    <section class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#0f2347] via-[#1c3d75] to-[#2b59a2] p-7 text-white shadow-md">

        <div class="pointer-events-none absolute -right-12 -top-20 h-64 w-64 rounded-full border-[30px] border-white/[0.06]"></div>
        <div class="pointer-events-none absolute right-24 -bottom-24 h-56 w-56 rounded-full border-[24px] border-sky-200/[0.06]"></div>

        <div class="relative z-10 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <span class="inline-flex items-center gap-1.5 rounded-full border border-white/15 bg-white/10 px-3 py-1 text-xs font-semibold text-blue-100 backdrop-blur-xs">
                    <span class="h-1.5 w-1.5 rounded-full bg-sky-300"></span>
                    Panel Administrator
                </span>

                <h2 class="mt-2.5 text-2xl font-extrabold tracking-tight text-white">
                    Selamat Datang, {{ auth()->user()->name }}!
                </h2>

                <p class="mt-1 text-sm text-blue-100/90">
                    Ringkasan data akademik sekolah hari ini.
                </p>
            </div>

            <div class="rounded-xl border border-white/15 bg-white/10 px-4 py-3 text-left backdrop-blur-sm sm:text-right">
                <p class="text-xs font-medium text-blue-100">
                    {{ now()->locale('id')->translatedFormat('l, d F Y') }}
                </p>

                <p class="mt-0.5 text-sm font-bold text-white">
                    Tahun Ajaran {{ $tahunAjaran ?? (now()->month >= 7 ? now()->year . '/' . (now()->year + 1) : (now()->year - 1) . '/' . now()->year) }}
                </p>
            </div>
        </div>
    </section>

    {{-- RINGKASAN DATA --}}
    <section class="grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($cards as $c)
            <a href="{{ $r($c['route']) }}"
               class="group flex flex-col justify-between rounded-2xl border border-slate-200/90 bg-white p-6 shadow-xs transition-all duration-200 hover:-translate-y-1 hover:shadow-lg focus:outline-none focus-visible:ring-2 focus-visible:ring-[#1c3d75] {{ $c['accent'] }} {{ $c['hover'] }}">

                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-sm font-semibold text-slate-500 transition-colors group-hover:text-slate-700">
                            {{ $c['label'] }}
                        </p>

                        <span class="counter-angka text-3xl font-extrabold tracking-tight text-[#172b4d]"
                              data-target="{{ (int) $c['value'] }}">
                            {{ (int) $c['value'] }}
                        </span>
                    </div>

                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl transition-transform duration-200 group-hover:scale-105 {{ $c['iconBox'] }}">
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="h-5 w-5"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor"
                             stroke-width="1.8"
                             aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $c['icon'] }}"/>
                        </svg>
                    </div>
                </div>

                <div class="mt-5 flex items-center justify-between rounded-xl px-4 py-2.5 text-xs font-bold shadow-2xs transition-colors duration-200 {{ $c['btnBox'] }}">
                    <span>{{ $c['link'] }}</span>
                    <span class="transition-transform duration-200 group-hover:translate-x-1" aria-hidden="true">&rarr;</span>
                </div>
            </a>
        @endforeach
    </section>

    {{-- KELUHAN & TINDAK LANJUT --}}
    <section class="grid grid-cols-1 lg:grid-cols-3 gap-5 items-start">

        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden">

            <div class="px-6 py-4 border-t-[3px] border-[#1c3d75] border-b border-b-slate-100 bg-gradient-to-r from-[#f8fbff] to-white flex items-center justify-between gap-2">
                <div>
                    <h3 class="font-bold text-[#172b4d]">
                        Keluhan &amp; Permintaan Akun Masuk
                    </h3>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Daftar pesan yang dikirim melalui halaman login
                    </p>
                </div>

                @if ($jumlahKeluhan > 0)
                    <span class="inline-flex items-center gap-1.5 text-xs font-bold rounded-full bg-blue-50 text-[#1c3d75] border border-blue-200/80 px-3 py-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#1d4ed8]" aria-hidden="true"></span>
                        {{ $jumlahKeluhan }} Pesan
                    </span>
                @endif
            </div>

            @if ($jumlahKeluhan > 0)
                <div class="divide-y divide-slate-100" id="daftar-keluhan">

                    @foreach ($keluhans as $item)
                        <div class="keluhan-item px-6 py-4 transition-colors hover:bg-[#f8fbff]"
                             x-data="{ tersalin: false }">

                            <div class="flex items-center justify-between gap-2">
                                <p class="text-sm font-bold text-[#172b4d]">
                                    {{ $item->nama }}
                                </p>

                                <span class="text-xs text-slate-500">
                                    {{ optional($item->created_at)->diffForHumans() ?? '-' }}
                                </span>
                            </div>

                            <p class="mt-0.5 text-xs font-semibold text-[#1c3d75]">
                                Kontak: {{ $item->kontak }}
                            </p>

                            <p class="mt-2 rounded-xl bg-slate-50/90 border border-slate-200/70 px-3.5 py-2.5 text-sm text-slate-700">
                                {{ $item->pesan }}
                            </p>

                            <div class="mt-3 flex flex-wrap items-center gap-2 text-xs font-semibold">

                                <button type="button"
                                        class="rounded-full border border-slate-200 bg-white px-4 py-2 text-slate-700 hover:bg-slate-50 transition"
                                        @click="salinTeks(@js($item->kontak)).then(() => { tersalin = true; setTimeout(() => tersalin = false, 2000) })">
                                    <span x-text="tersalin ? 'Tersalin!' : 'Salin Kontak'">Salin Kontak</span>
                                </button>

                                {{-- BALAS WHATSAPP --}}
                                @if ($wa = $nomorWa($item->kontak))
                                    <a href="https://wa.me/{{ $wa }}?text={{ rawurlencode('Halo ' . $item->nama . ', kami admin SIAKAD menanggapi pesan Anda.') }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="rounded-full border border-emerald-200 bg-emerald-50 px-4 py-2 text-emerald-700 hover:bg-emerald-100/70 transition">
                                        Balas WhatsApp
                                    </a>
                                @endif

                                {{-- BALAS EMAIL --}}
                                @if (filter_var($item->kontak, FILTER_VALIDATE_EMAIL))
                                    <a href="https://mail.google.com/mail/?view=cm&amp;fs=1&amp;to={{ rawurlencode($item->kontak) }}&amp;su={{ rawurlencode('Balasan dari Admin SIAKAD') }}&amp;body={{ rawurlencode('Halo ' . $item->nama . ', kami admin SIAKAD menanggapi pesan Anda: "' . $item->pesan . '"') }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="rounded-full border border-blue-200 bg-blue-50 px-4 py-2 text-blue-700 hover:bg-blue-100/70 transition">
                                        Balas Email
                                    </a>
                                @endif

                                {{-- TOMBOL TANDAI SELESAI --}}
                                @if ($urlSelesai = $linkSelesai($item->id))
                                    <form method="POST"
                                          action="{{ $urlSelesai }}"
                                          class="ml-auto form-tandai-selesai">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="rounded-full bg-[#172b4d] px-4 py-2 text-white hover:bg-[#294b78] transition">
                                            Tandai Selesai
                                        </button>
                                    </form>
                                @endif

                            </div>
                        </div>
                    @endforeach

                </div>
            @else
                <div class="p-4">
                    <div class="min-h-[230px] rounded-xl border border-blue-100 bg-gradient-to-b from-[#f4f8ff] to-white flex flex-col items-center justify-center text-center p-6">

                        <div class="w-12 h-12 rounded-xl bg-white border border-blue-100 text-[#1c3d75] flex items-center justify-center mb-3 shadow-2xs">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="w-6 h-6"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor"
                                 stroke-width="1.6"
                                 stroke-linecap="round"
                                 stroke-linejoin="round"
                                 aria-hidden="true">
                                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                            </svg>
                        </div>

                        <h4 class="font-bold text-[#172b4d]">
                            Belum ada pesan masuk
                        </h4>

                        <p class="text-sm text-slate-500 mt-1">
                            Permintaan bantuan akun dari halaman login akan tampil di sini.
                        </p>
                    </div>
                </div>
            @endif

        </div>

        {{-- KALENDER AKADEMIK --}}
        @include('partials.kalender-akademik')

    </section>
</div>

{{-- FUNGSI SALIN KE CLIPBOARD --}}
<script>
    window.salinTeks = async function (teks) {
        try {
            await navigator.clipboard.writeText(teks);
        } catch (e) {
            var a = document.createElement('textarea');
            a.value = teks;
            document.body.appendChild(a);
            a.select();
            document.execCommand('copy');
            a.remove();
        }
    };
</script>

{{-- SWEETALERT2 --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('submit', function (event) {
    const form = event.target.closest('.form-tandai-selesai');

    if (!form) return;

    event.preventDefault();

    if (form.dataset.processing === 'true') return;

    const item = form.closest('.keluhan-item');
    const tombol = form.querySelector('button');

    form.dataset.processing = 'true';
    tombol.disabled = true;

    Swal.fire({
        title: 'Selesaikan Permintaan?',
        text: 'Apakah kamu yakin ingin menandai keluhan atau permintaan akun ini sebagai selesai?',
        icon: 'warning',

        showCancelButton: true,
        confirmButtonText: 'Ya, Tandai Selesai',
        cancelButtonText: 'Batal',

        confirmButtonColor: '#1c3d75',
        cancelButtonColor: '#94a3b8',
        reverseButtons: true,
        focusCancel: true,

        showLoaderOnConfirm: true,

        allowOutsideClick: () => !Swal.isLoading(),
        allowEscapeKey: () => !Swal.isLoading(),

        preConfirm: async () => {
            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    body: new FormData(form),
                    credentials: 'same-origin',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                });

                if (!response.ok) {
                    throw new Error('Gagal memproses permintaan.');
                }

                const contentType = response.headers.get('content-type') || '';

                if (contentType.includes('application/json')) {
                    const data = await response.json();

                    if (data.success === false) {
                        throw new Error(data.message || 'Permintaan gagal diproses.');
                    }
                }

                Swal.hideLoading();

                Swal.update({
                    title: 'Berhasil!',
                    text: 'Keluhan atau permintaan akun berhasil diselesaikan.',
                    icon: 'success',
                    iconColor: '#16a34a',

                    showCancelButton: false,
                    showConfirmButton: false,
                    showLoaderOnConfirm: false,

                    allowOutsideClick: false,
                    allowEscapeKey: false
                });

                if (item) {
                    setTimeout(() => {
                        item.style.transition = 'opacity 350ms ease, transform 350ms ease';
                        item.style.opacity = '0';
                        item.style.transform = 'translateX(20px)';

                        setTimeout(() => {
                            item.remove();

                            const daftar = document.getElementById('daftar-keluhan');

                            if (daftar && daftar.querySelectorAll('.keluhan-item').length === 0) {
                                daftar.innerHTML = `
                                    <div class="p-4">
                                        <div class="min-h-[230px] rounded-xl border border-blue-100 bg-gradient-to-b from-[#f4f8ff] to-white flex flex-col items-center justify-center text-center p-6">
                                            <div class="w-12 h-12 rounded-xl bg-white border border-blue-100 text-[#1c3d75] flex items-center justify-center mb-3 shadow-2xs">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                                                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                                                </svg>
                                            </div>
                                            <h4 class="font-bold text-[#172b4d]">Belum ada pesan masuk</h4>
                                            <p class="text-sm text-slate-500 mt-1">Semua pesan sudah diselesaikan.</p>
                                        </div>
                                    </div>
                                `;
                            }
                        }, 350);
                    }, 300);
                }

                setTimeout(() => {
                    Swal.close();
                }, 1800);

                return false;

            } catch (error) {
                form.dataset.processing = 'false';
                tombol.disabled = false;

                Swal.hideLoading();

                Swal.showValidationMessage(
                    error.message || 'Terjadi kesalahan. Silakan coba lagi.'
                );

                return false;
            }
        }

    }).then((hasil) => {
        if (hasil.dismiss) {
            form.dataset.processing = 'false';
            tombol.disabled = false;
        }
    });
});
</script>

{{-- ANIMASI ANGKA --}}
<script>
(function () {
    const counters = document.querySelectorAll('.counter-angka');
    const durasi = 600;

    counters.forEach(counter => {
        const target = parseInt(counter.getAttribute('data-target'), 10) || 0;

        if (target <= 1) return;

        const mulai = performance.now();

        function langkah(sekarang) {
            const progres = Math.min((sekarang - mulai) / durasi, 1);
            const easeOut = 1 - Math.pow(1 - progres, 3);

            counter.textContent = Math.max(1, Math.round(easeOut * target)).toLocaleString('id-ID');

            if (progres < 1) {
                requestAnimationFrame(langkah);
            } else {
                counter.textContent = target.toLocaleString('id-ID');
            }
        }

        requestAnimationFrame(langkah);
    });
})();
</script>

@endsection
