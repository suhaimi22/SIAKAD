@php
    // Ikon garis tipis (gaya Lucide). Route dan pola aktif sama seperti sebelumnya.
    $menu = [
        [
            'label'  => 'Dashboard',
            'route'  => 'guru.dashboard',
            'active' => 'guru.dashboard',
            'icon'   => '<path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><path d="M9 22V12h6v10"/>',
        ],
        [
            'label'  => 'Jadwal Mengajar',
            'route'  => 'guru.jadwal.index',
            'active' => 'guru.jadwal.*',
            'icon'   => '<rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>',
        ],
        [
            'label'  => 'Kelas & Data Siswa',
            'route'  => 'guru.kelas.index',
            'active' => 'guru.kelas.*',
            'icon'   => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>',
        ],
        [
            'label'  => 'Absensi Siswa',
            'route'  => 'guru.absensi.index',
            'active' => 'guru.absensi.*',
            'icon'   => '<path d="M20 6 9 17l-5-5"/>',
        ],
        [
            'label'  => 'Nilai Siswa',
            'route'  => 'guru.grades.index',
            'active' => 'guru.grades.*',
            'icon'   => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M16 13H8M16 17H8M10 9H8"/>',
        ],
        [
            'label'  => 'Pengaturan',
            'route'  => 'profile.edit',
            'active' => 'profile.*',
            'icon'   => '<circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09a1.65 1.65 0 0 0-1-1.51 1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09a1.65 1.65 0 0 0 1.51-1 1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33h0a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51h0a1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82v0a1.65 1.65 0 0 0 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/>',
        ],
    ];
@endphp

<aside
    class="fixed top-0 left-0 h-screen flex flex-col text-white"
    style="width:224px; background-color:#0f2447; z-index:50;"
>

    {{-- LOGO DAN IDENTITAS SIAKAD --}}
    <div class="px-4 h-[70px] flex items-center border-b border-white/10">
        <div class="flex items-center gap-3 min-w-0">

            <img
                src="{{ asset('images/logo_sekolah.png') }}"
                alt="Logo sekolah"
                class="w-10 h-10 shrink-0 object-contain"
            >

            <div class="min-w-0 leading-tight">
                <p class="text-[12px] font-bold text-white tracking-wide">
                    SISTEM INFORMASI AKADEMIK
                </p>
                <p class="text-[10px] text-blue-200/80 mt-0.5">
                    SIAKAD - SEKOLAH MENENGAH
                </p>
            </div>

        </div>
    </div>

    {{-- MENU NAVIGASI --}}
    <nav class="flex-1 px-3 pt-5 overflow-y-auto space-y-1.5">

        @foreach ($menu as $item)
            @php $isActive = request()->routeIs($item['active']); @endphp

            <a href="{{ route($item['route']) }}"
               @if ($isActive) aria-current="page" @endif
               class="relative flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors
                      focus-visible:outline focus-visible:outline-2 focus-visible:outline-blue-400
                      {{ $isActive ? 'bg-white/10 text-white' : 'text-blue-100/90 hover:bg-white/5 hover:text-white' }}">

                {{-- Strip biru penanda menu aktif --}}
                @if ($isActive)
                    <span class="absolute left-[-12px] top-1 bottom-1 w-[3px] rounded-r bg-blue-500"></span>
                @endif

                <svg xmlns="http://www.w3.org/2000/svg" class="w-[18px] h-[18px] shrink-0" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"
                     stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    {!! $item['icon'] !!}
                </svg>

                <span>{{ $item['label'] }}</span>
            </a>
        @endforeach

    </nav>

    {{-- TOMBOL KELUAR --}}
    <div class="p-3 border-t border-white/10">
        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button
                type="submit"
                class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg border border-white/15 bg-white/5 text-sm font-medium text-blue-50 hover:bg-white/10 transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-blue-400"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="w-[18px] h-[18px] shrink-0" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"
                     stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                    <path d="m16 17 5-5-5-5M21 12H9"/>
                </svg>
                <span>Logout</span>
            </button>
        </form>
    </div>

</aside>