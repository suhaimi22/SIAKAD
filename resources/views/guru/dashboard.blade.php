
<x-app-layout>
    <div class="space-y-5">

        <!-- Judul Dashboard -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h2 class="text-xl font-bold text-gray-800">
                    Selamat Datang, {{ Auth::user()->name }}!
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Ringkasan aktivitas akademik hari ini.
                </p>
            </div>

            <div class="text-sm text-gray-600">
                {{ now()->translatedFormat('l, d F Y') }}
                <span class="mx-1 text-gray-300">|</span>
                Tahun Ajaran 2026/2027
            </div>
        </div>

        <!-- Ringkasan -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">

            <div class="bg-white border border-gray-200 rounded-lg px-4 py-4">
                <p class="text-sm text-gray-500">Jadwal Hari Ini</p>
                <div class="flex items-end justify-between mt-2">
                    <h3 class="text-2xl font-bold text-gray-800">--</h3>
                    <a href="{{ route('guru.jadwal.index') }}"
                       class="text-xs text-blue-700 hover:underline">
                        Lihat jadwal
                    </a>
                </div>
            </div>

            <div class="bg-white border border-gray-200 rounded-lg px-4 py-4">
                <p class="text-sm text-gray-500">Presensi Terisi</p>
                <div class="flex items-end justify-between mt-2">
                    <h3 class="text-2xl font-bold text-gray-800">--</h3>
                    <a href="{{ route('guru.absensi.index') }}"
                       class="text-xs text-blue-700 hover:underline">
                        Lihat absensi
                    </a>
                </div>
            </div>

            <div class="bg-white border border-gray-200 rounded-lg px-4 py-4">
                <p class="text-sm text-gray-500">Nilai Belum Final</p>
                <div class="flex items-end justify-between mt-2">
                    <h3 class="text-2xl font-bold text-gray-800">--</h3>
                    <a href="{{ route('guru.grades.index') }}"
                       class="text-xs text-blue-700 hover:underline">
                        Lihat nilai
                    </a>
                </div>
            </div>

        </div>

        <!-- Jadwal dan Informasi -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">

            <!-- Jadwal Mengajar -->
            <div class="lg:col-span-2 bg-white border border-gray-200 rounded-lg">

                <div class="px-4 py-3 border-b border-gray-200 flex items-center justify-between">
                    <div>
                        <h3 class="font-semibold text-gray-800">
                            Jadwal Mengajar Hari Ini
                        </h3>
                        <p class="text-xs text-gray-500 mt-1">
                            Daftar kegiatan belajar mengajar.
                        </p>
                    </div>

                    <a href="{{ route('guru.jadwal.index') }}"
                       class="text-xs font-medium text-blue-700 hover:underline">
                        Lihat semua
                    </a>
                </div>

                <div class="px-4 py-5">
                    <div class="text-center py-5">
                        <p class="text-sm text-gray-500">
                            Belum ada informasi jadwal yang ditampilkan.
                        </p>
                    </div>
                </div>

            </div>

            <!-- Tindak Lanjut -->
            <div class="bg-white border border-gray-200 rounded-lg">

                <div class="px-4 py-3 border-b border-gray-200">
                    <h3 class="font-semibold text-gray-800">
                        Tindak Lanjut & Informasi
                    </h3>
                    <p class="text-xs text-gray-500 mt-1">
                        Informasi yang perlu diperhatikan.
                    </p>
                </div>

                <div class="divide-y divide-gray-100">

                    <a href="{{ route('guru.jadwal.index') }}"
                       class="block px-4 py-3 hover:bg-gray-50">
                        <p class="text-sm font-medium text-gray-800">
                            Jadwal Mengajar
                        </p>
                        <p class="text-xs text-gray-500 mt-1">
                            Periksa jadwal mengajar hari ini.
                        </p>
                    </a>

                    <a href="{{ route('guru.absensi.index') }}"
                       class="block px-4 py-3 hover:bg-gray-50">
                        <p class="text-sm font-medium text-gray-800">
                            Absensi Siswa
                        </p>
                        <p class="text-xs text-gray-500 mt-1">
                            Pastikan kehadiran siswa sudah dicatat.
                        </p>
                    </a>

                    <a href="{{ route('guru.grades.index') }}"
                       class="block px-4 py-3 hover:bg-gray-50">
                        <p class="text-sm font-medium text-gray-800">
                            Penilaian Siswa
                        </p>
                        <p class="text-xs text-gray-500 mt-1">
                            Periksa kelengkapan nilai siswa.
                        </p>
                    </a>

                    <div class="px-4 py-3">
                        <p class="text-sm font-medium text-gray-800">
                            Informasi Sekolah
                        </p>
                        <p class="text-xs text-gray-500 mt-1">
                            Informasi dan pengumuman terbaru sekolah.
                        </p>
                    </div>

                </div>
            </div>

        </div>

    </div>
</x-app-layout>
