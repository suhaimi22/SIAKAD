
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Nilai Siswa
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm rounded-lg p-6">

                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h3 class="text-lg font-bold text-gray-800">
                            Daftar Nilai Siswa
                        </h3>
                        <p class="text-sm text-gray-500">
                            Kelola dan lihat nilai siswa yang Anda berikan.
                        </p>
                    </div>

                    <a href="{{ route('guru.grades.create') }}"
                       class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                        + Tambah Nilai
                    </a>
                </div>

                @if (session('success'))
                    <div class="bg-green-100 text-green-700 p-3 rounded-lg mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="overflow-x-auto">
                    <table class="w-full border-collapse">
                        <thead>
                            <tr class="bg-gray-100 text-gray-700">
                                <th class="border p-3 text-left">No</th>
                                <th class="border p-3 text-left">Nama Siswa</th>
                                <th class="border p-3 text-left">Kelas</th>
                                <th class="border p-3 text-left">Mata Pelajaran</th>
                                <th class="border p-3 text-left">Nilai</th>
                                <th class="border p-3 text-left">Semester</th>
                                <th class="border p-3 text-left">Tahun Ajaran</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($grades as $grade)
                                <tr class="hover:bg-gray-50">
                                    <td class="border p-3">
                                        {{ $loop->iteration }}
                                    </td>

                                    <td class="border p-3">
                                        {{ $grade->student->name ?? '-' }}
                                    </td>

                                    <td class="border p-3">
                                        {{ $grade->student->schoolClass->class_name ?? '-' }}
                                    </td>

                                    <td class="border p-3">
                                        {{ $grade->subject->name ?? '-' }}
                                    </td>

                                    <td class="border p-3 font-semibold">
                                        {{ $grade->score }}
                                    </td>

                                    <td class="border p-3">
                                        {{ $grade->semester }}
                                    </td>

                                    <td class="border p-3">
                                        {{ $grade->academic_year }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7"
                                        class="border p-6 text-center text-gray-500">
                                        Belum ada data nilai siswa.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
