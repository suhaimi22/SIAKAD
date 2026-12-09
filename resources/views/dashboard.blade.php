
<x-app-layout>
    <div class="space-y-6">

        {{-- Banner Selamat Datang --}}
        <section class="relative overflow-hidden rounded-2xl bg-[#102747] min-h-[260px] flex items-center">
            <div class="absolute inset-0">
                <img
                    src="{{ asset('images/foto_guru.jpeg') }}"
                    alt="Foto kegiatan sekolah"
                    class="w-full h-full object-cover opacity-25"
                >
                <div class="absolute inset-0 bg-gradient-to-r from-[#102747] via-[#102747]/90 to-[#102747]/30"></div>
            </div>

            <div class="relative z-10 grid grid-cols-1 md:grid-cols-2 items-center w-full gap-6 p-7 md:p-9">
                <div class="text-white">
                    <p class="text-sm font-semibold tracking-wider text-blue-200 uppercase">
                        Sistem Informasi Akademik
                    </p>

                    <h2 class="text-2xl md:text-3xl font-bold mt-3">
                        Selamat Datang, {{ Auth::user()->name }}!
                    </h2>

                    <p class="text-sm md:text-base text-blue-100 mt-3 leading-relaxed">
                        Selamat beraktivitas. Mari bersama meningkatkan kualitas pendidikan dan kegiatan akademik sekolah.
                    </p>

                    <p class="text-xs text-blue-200 mt-5">
                        {{ now()->translatedFormat('l, d F Y') }} | Tahun Ajaran 2026/2027
                    </p>
                </div>

                <div class="hidden md:flex justify-end items-center">
                    <div class="w-full max-w-[380px] h-[190px] rounded-xl overflow-hidden border border-white/20 shadow-lg bg-white/10">
                        <img
                            src="{{ asset('images/foto_guru.jpeg') }}"
                            alt="Guru dan kegiatan sekolah"
                            class="w-full h-full object-contain"
                        >
                    </div>
                </div>
            </div>
        </section>

        {{-- Ringkasan Akademik --}}
        <section>
            <div class="mb-5">
                <h2 class="text-xl font-bold text-gray-800">
                    Ringkasan Akademik
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Informasi aktivitas akademik Anda.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">

                {{-- Jadwal --}}
                <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500">Jadwal Hari Ini</p>
                            <h3 class="text-3xl font-bold text-[#102747] mt-3">--</h3>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center text-2xl">
                            ▦
                        </div>
                    </div>
                    <a href="{{ route('guru.jadwal.index') }}"
                       class="inline-block text-sm font-medium text-blue-700 mt-5 hover:underline">
                        Lihat jadwal →
                    </a>
                </div>

                {{-- Presensi --}}
                <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500">Presensi Terisi</p>
                            <h3 class="text-3xl font-bold text-green-700 mt-3">--</h3>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-green-100 text-green-700 flex items-center justify-center text-2xl">
                            ✓
                        </div>
                    </div>
                    <a href="{{ route('guru.absensi.index') }}"
                       class="inline-block text-sm font-medium text-blue-700 mt-5 hover:underline">
                        Lihat absensi →
                    </a>
                </div>

                {{-- Nilai --}}
                <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500">Nilai Belum Final</p>
                            <h3 class="text-3xl font-bold text-orange-600 mt-3">--</h3>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-orange-100 text-orange-600 flex items-center justify-center text-2xl">
                            ▤
                        </div>
                    </div>
                    <a href="{{ route('guru.grades.index') }}"
                       class="inline-block text-sm font-medium text-blue-700 mt-5 hover:underline">
                        Lihat nilai →
                    </a>
                </div>

            </div>
        </section>

        {{-- Jadwal dan Informasi --}}
        <section class="grid grid-cols-1 xl:grid-cols-3 gap-6">

            {{-- Jadwal Mengajar --}}
            <div class="xl:col-span-2 bg-white rounded-xl shadow-sm border border-gray-200 p-6">

                <div class="flex items-center justify-between mb-5">
                    <div>
                        <h3 class="text-lg font-bold text-gray-800">
                            Jadwal Mengajar Hari Ini
                        </h3>
                        <p class="text-sm text-gray-500 mt-1">
                            Daftar kegiatan mengajar Anda.
                        </p>
                    </div>

                    <a href="{{ route('guru.jadwal.index') }}"
                       class="text-sm font-medium text-blue-700 hover:underline">
                        Lihat Semua →
                    </a>
                </div>

                <div class="border border-dashed border-gray-300 rounded-xl p-8 text-center">
                    <div class="text-4xl text-gray-300 mb-3">▦</div>
                    <p class="font-semibold text-gray-700">
                        Informasi Jadwal Mengajar
                    </p>
                    <p class="text-sm text-gray-500 mt-2">
                        Jadwal mengajar hari ini akan ditampilkan di sini.
                    </p>
                </div>

            </div>

            {{-- Tindak Lanjut --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">

                <h3 class="text-lg font-bold text-gray-800">
                    Tindak Lanjut & Informasi
                </h3>

                <p class="text-sm text-gray-500 mt-1 mb-6">
                    Informasi yang perlu diperhatikan.
                </p>

                <div class="space-y-5">

                    <div class="flex gap-3 items-start">
                        <div class="w-10 h-10 shrink-0 rounded-lg bg-blue-100 text-blue-700 flex items-center justify-center text-xl">
                            ▦
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-800">Jadwal Mengajar</p>
                            <p class="text-xs text-gray-500 mt-1">
                                Periksa jadwal kegiatan mengajar Anda.
                            </p>
                        </div>
                    </div>

                    <div class="flex gap-3 items-start">
                        <div class="w-10 h-10 shrink-0 rounded-lg bg-green-100 text-green-700 flex items-center justify-center text-xl">
                            ✓
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-800">Absensi Siswa</p>
                            <p class="text-xs text-gray-500 mt-1">
                                Pastikan kehadiran siswa sudah dicatat.
                            </p>
                        </div>
                    </div>

                    <div class="flex gap-3 items-start">
                        <div class="w-10 h-10 shrink-0 rounded-lg bg-orange-100 text-orange-600 flex items-center justify-center text-xl">
                            ▤
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-800">Penilaian Siswa</p>
                            <p class="text-xs text-gray-500 mt-1">
                                Periksa kelengkapan nilai siswa.
                            </p>
                        </div>
                    </div>

                    <div class="flex gap-3 items-start">
                        <div class="w-10 h-10 shrink-0 rounded-lg bg-purple-100 text-purple-700 flex items-center justify-center text-xl">
                            !
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-800">Informasi Sekolah</p>
                            <p class="text-xs text-gray-500 mt-1">
                                Informasi dan pengumuman sekolah.
                            </p>
                        </div>
                    </div>

                </div>
            </div>

        </section>

    </div>
</x-app-layout>
