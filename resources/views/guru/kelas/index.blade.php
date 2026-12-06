
<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Kelas yang Saya Ajar
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Daftar kelas berdasarkan jadwal mengajar Anda.
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white rounded-xl shadow-sm p-6">

                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
                    <div>
                        <h3 class="text-lg font-bold text-gray-800">
                            Daftar Kelas
                        </h3>

                        @if ($teacher)
                            <p class="text-sm text-gray-500 mt-1">
                                Guru: {{ $teacher->name }}
                            </p>
                        @endif
                    </div>

                    <a href="{{ route('guru.dashboard') }}"
                       class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 text-sm font-medium text-center">
                        Kembali ke Dashboard
                    </a>
                </div>

                @if (!$teacher)

                    <div class="text-center py-12">
                        <h4 class="text-lg font-semibold text-gray-700">
                            Data Guru Belum Terhubung
                        </h4>
                        <p class="text-gray-500 mt-2">
                            Silakan hubungi Admin sekolah.
                        </p>
                    </div>

                @elseif ($classes->isEmpty())

                    <div class="text-center py-12">
                        <h4 class="text-lg font-semibold text-gray-700">
                            Belum Ada Kelas
                        </h4>
                        <p class="text-gray-500 mt-2">
                            Belum ada kelas yang tercantum dalam jadwal mengajar Anda.
                        </p>
                    </div>

                @else

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">

                        @foreach ($classes as $class)
                            <div class="border border-gray-200 rounded-xl p-5 hover:shadow-md transition">

                                <div class="flex items-center justify-between mb-4">
                                    <div class="bg-blue-100 text-blue-700 p-3 rounded-lg">
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                             class="w-7 h-7"
                                             fill="none"
                                             viewBox="0 0 24 24"
                                             stroke="currentColor">
                                            <path stroke-linecap="round"
                                                  stroke-linejoin="round"
                                                  stroke-width="2"
                                                  d="M12 14l9-5-9-5-9 5 9 5z" />
                                            <path stroke-linecap="round"
                                                  stroke-linejoin="round"
                                                  stroke-width="2"
                                                  d="M12 14l6.16-3.42A12.08 12.08 0 0118 20H6a12.08 12.08 0 01-.16-9.42L12 14z" />
                                        </svg>
                                    </div>

                                    <span class="text-xs bg-green-100 text-green-700 px-3 py-1 rounded-full">
                                        Kelas Aktif
                                    </span>
                                </div>

                                <h4 class="text-lg font-bold text-gray-800">
                                    {{ $class->class_name }}
                                </h4>

                                <p class="text-sm text-gray-500 mt-1">
                                    Tingkat {{ $class->grade }}
                                </p>

                                <div class="mt-4 pt-4 border-t border-gray-100">
                                    <p class="text-sm text-gray-600">
                                        Jumlah siswa:
                                        <strong>{{ $class->students_count }} siswa</strong>
                                    </p>

                                    <a href="{{ route('guru.kelas.show', $class->id) }}"
                                        style="display:block; width:100%; background-color:#263b60; color:white;
                                            padding:12px; margin-top:16px; border-radius:8px;
                                            text-align:center; font-size:14px; font-weight:600;
                                            text-decoration:none;">
                                        Lihat Daftar Siswa
                                    </a>
                                </div>

                            </div>
                        @endforeach

                    </div>

                @endif

            </div>
        </div>
    </div>
</x-app-layout>
