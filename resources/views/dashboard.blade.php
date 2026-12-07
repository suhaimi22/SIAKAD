
<x-app-layout>
    <div class="space-y-6">

        <!-- Sambutan -->
        <div>
            <h2 class="text-2xl font-bold text-gray-800">
                Selamat Datang, {{ Auth::user()->name }}!
            </h2>
            <p class="text-gray-500 mt-1">
                Berikut informasi aktivitas akademik Anda hari ini.
            </p>
            <p class="text-sm text-gray-500 mt-1">
                Tahun Ajaran 2026/2027
            </p>
        </div>

        <!-- Ringkasan Informasi -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

            <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Jadwal Hari Ini</p>
                        <h3 class="text-2xl font-bold text-blue-900 mt-2">--</h3>
                        <p class="text-xs text-gray-400 mt-1">Jadwal mengajar</p>
                    </div>
                    <div class="text-3xl text-blue-700">▦</div>
                </div>
            </div>

            <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Presensi Terisi</p>
                        <h3 class="text-2xl font-bold text-green-700 mt-2">--</h3>
                        <p class="text-xs text-gray-400 mt-1">Kehadiran siswa</p>
                    </div>
                    <div class="text-3xl text-green-700">✓</div>
                </div>
            </div>

            <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Nilai Belum Final</p>
                        <h3 class="text-2xl font-bold text-orange-600 mt-2">--</h3>
                        <p class="text-xs text-gray-400 mt-1">Penilaian siswa</p>
                    </div>
                    <div class="text-3xl text-orange-600">▤</div>
                </div>
            </div>

        </div>

        <!-- Jadwal dan Informasi -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- Jadwal Mengajar -->
            <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100 p-6">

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
                       class="text-sm text-blue-700 hover:underline">
                        Lihat Semua
                    </a>
                </div>

                <div class="border border-dashed border-gray-300 rounded-lg p-8 text-center">
                    <div class="text-3xl text-gray-400 mb-3">▦</div>
                    <p class="font-medium text-gray-700">
                        Informasi Jadwal Mengajar
                    </p>
                    <p class="text-sm text-gray-500 mt-1">
                        Jadwal mengajar hari ini akan ditampilkan di sini.
                    </p>
                </div>

            </div>

            <!-- Tindak Lanjut -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">

                <h3 class="text-lg font-bold text-gray-800">
                    Tindak Lanjut & Informasi
                </h3>

                <p class="text-sm text-gray-500 mt-1 mb-5">
                    Informasi yang perlu diperhatikan.
                </p>

                <div class="space-y-4">

                    <div class="flex gap-3">
                        <div class="w-9 h-9 rounded-lg bg-blue-100 text-blue-700 flex items-center justify-center">
                            ▦
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-800">
                                Jadwal Mengajar
                            </p>
                            <p class="text-xs text-gray-500 mt-1">
                                Periksa jadwal kegiatan mengajar Anda.
                            </p>
                        </div>
                    </div>

                    <div class="flex gap-3">
                        <div class="w-9 h-9 rounded-lg bg-green-100 text-green-700 flex items-center justify-center">
                            ✓
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-800">
                                Absensi Siswa
                            </p>
                            <p class="text-xs text-gray-500 mt-1">
                                Pastikan kehadiran siswa sudah dicatat.
                            </p>
                        </div>
                    </div>

                    <div class="flex gap-3">
                        <div class="w-9 h-9 rounded-lg bg-orange-100 text-orange-700 flex items-center justify-center">
                            ▤
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-800">
                                Penilaian Siswa
                            </p>
                            <p class="text-xs text-gray-500 mt-1">
                                Periksa kelengkapan nilai siswa.
                            </p>
                        </div>
                    </div>

                    <div class="flex gap-3">
                        <div class="w-9 h-9 rounded-lg bg-purple-100 text-purple-700 flex items-center justify-center">
                            !
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-800">
                                Informasi Sekolah
                            </p>
                            <p class="text-xs text-gray-500 mt-1">
                                Informasi dan pengumuman sekolah.
                            </p>
                        </div>
                    </div>

                </div>

            </div>

        </div>

    </div>
</x-app-layout>
