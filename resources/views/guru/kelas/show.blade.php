<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Daftar Siswa
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Informasi siswa pada kelas yang Anda ajar.
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white rounded-xl shadow-sm p-6">

                <!-- Informasi Kelas -->
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
                    <div>
                        <h3 class="text-xl font-bold text-gray-800">
                            Kelas {{ $schoolClass->class_name }}
                        </h3>

                        <p class="text-sm text-gray-500 mt-1">
                            Tingkat {{ $schoolClass->grade }}
                            | Tahun Ajaran {{ $schoolClass->academic_year }}
                        </p>
                    </div>

                    <a href="{{ route('guru.kelas.index') }}"
                       class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 text-sm font-medium text-center">
                        Kembali ke Daftar Kelas
                    </a>
                </div>

                <!-- Ringkasan Jumlah Siswa -->
                <div class="bg-blue-50 border border-blue-100 rounded-lg p-4 mb-6">
                    <p class="text-sm text-blue-800">
                        Total siswa:
                        <strong>{{ $students->count() }} siswa</strong>
                    </p>
                </div>

                @if ($students->isEmpty())

                    <div class="text-center py-12">
                        <h4 class="text-lg font-semibold text-gray-700">
                            Belum Ada Siswa
                        </h4>
                        <p class="text-gray-500 mt-2">
                            Belum terdapat siswa yang terdaftar pada kelas ini.
                        </p>
                    </div>

                @else

                    <!-- Tabel Siswa -->
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-600">

                            <thead class="text-xs text-gray-700 uppercase bg-gray-100">
                                <tr>
                                    <th class="px-4 py-3">No.</th>
                                    <th class="px-4 py-3">NIS</th>
                                    <th class="px-4 py-3">Nama Siswa</th>
                                    <th class="px-4 py-3">Jenis Kelamin</th>
                                    <th class="px-4 py-3">Tanggal Lahir</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($students as $student)
                                    <tr class="border-b hover:bg-gray-50">

                                        <td class="px-4 py-3">
                                            {{ $loop->iteration }}
                                        </td>

                                        <td class="px-4 py-3">
                                            {{ $student->nis }}
                                        </td>

                                        <td class="px-4 py-3 font-medium text-gray-800">
                                            {{ $student->name }}
                                        </td>

                                        <td class="px-4 py-3">
                                            {{ $student->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}
                                        </td>

                                        <td class="px-4 py-3 whitespace-nowrap">
                                            {{ $student->birth_date
                                                ? \Carbon\Carbon::parse($student->birth_date)->format('d-m-Y')
                                                : '-' }}
                                        </td>

                                    </tr>
                                @endforeach
                            </tbody>

                        </table>
                    </div>

                @endif

            </div>
        </div>
    </div>
</x-app-layout>
