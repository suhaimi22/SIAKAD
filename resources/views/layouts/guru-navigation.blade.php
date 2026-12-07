
<aside class="fixed top-0 left-0 z-40 w-72 h-screen bg-[#102747] text-white flex flex-col">

    <!-- Logo -->
    <div class="h-20 px-5 flex items-center gap-3 border-b border-white/10">
        <x-application-logo class="w-12 h-12 text-white fill-current" />

        <div>
            <h2 class="font-bold text-sm">SISTEM INFORMASI AKADEMIK</h2>
            <p class="text-xs text-gray-300">SIAKAD - SEKOLAH MENENGAH</p>
        </div>
    </div>

    <!-- Menu -->
    <nav class="flex-1 px-3 py-6 space-y-2">

        <a href="{{ route('guru.dashboard') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-white/10 {{ request()->routeIs('guru.dashboard') ? 'bg-white/10' : '' }}">
            <span>⌂</span>
            Dashboard
        </a>

        <a href="{{ route('guru.jadwal.index') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-white/10">
            <span>▣</span>
            Jadwal Mengajar
        </a>

        <a href="{{ route('guru.kelas.index') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-white/10">
            <span>♧</span>
            Kelas & Data Siswa
        </a>

        <a href="{{ route('guru.absensi.index') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-white/10">
            <span>✓</span>
            Absensi Siswa
        </a>

        <a href="{{ route('guru.grades.index') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-white/10">
            <span>▤</span>
            Nilai Siswa
        </a>

        <a href="{{ route('profile.edit') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-white/10">
            <span>⚙</span>
            Pengaturan
        </a>

    </nav>

    <!-- Logout -->
    <div class="p-4 border-t border-white/10">
        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit"
                    class="w-full flex items-center gap-3 px-4 py-3 rounded-lg bg-white/10 hover:bg-white/20">
                <span>⇥</span>
                Logout
            </button>
        </form>
    </div>

</aside>
