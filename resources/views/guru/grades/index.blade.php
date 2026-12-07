<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Nilai Siswa
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm rounded-lg p-6">

                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 mb-6">
                    <div>
                        <h3 class="text-lg font-bold text-gray-800">
                            Kelompok Penilaian
                        </h3>
                        <p class="text-sm text-gray-500 mt-1">
                            Kelola komponen dan nilai siswa berdasarkan kelas dan mata pelajaran.
                        </p>
                    </div>

                    <a href="{{ route('guru.grades.create') }}"
                       class="inline-flex justify-center bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                        + Tambah Komponen
                    </a>
                </div>

                @if (session('success'))
                    <div class="bg-green-100 text-green-700 p-3 rounded-lg mb-5">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="bg-red-100 text-red-700 p-3 rounded-lg mb-5">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="overflow-x-auto">
                    <table class="w-full border-collapse">
                        <thead>
                            <tr class="bg-gray-100 text-gray-700">
                                <th class="border p-3 text-left">No.</th>
                                <th class="border p-3 text-left">Kelas</th>
                                <th class="border p-3 text-left">Mata Pelajaran</th>
                                <th class="border p-3 text-left">Semester</th>
                                <th class="border p-3 text-left">Tahun Ajaran</th>
                                <th class="border p-3 text-center">Komponen</th>
                                <th class="border p-3 text-left">Daftar Komponen</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($groups as $group)
                                <tr class="hover:bg-gray-50 align-top">
                                    <td class="border p-3">
                                        {{ $loop->iteration }}
                                    </td>

                                    <td class="border p-3 font-semibold">
                                        {{ $group->schoolClass->class_name ?? '-' }}
                                    </td>

                                    <td class="border p-3">
                                        {{ $group->subject->name ?? '-' }}
                                    </td>

                                    <td class="border p-3">
                                        {{ $group->semester }}
                                    </td>

                                    <td class="border p-3">
                                        {{ $group->academic_year }}
                                    </td>

                                    <td class="border p-3 text-center">
                                        {{ $group->total_components }}
                                    </td>

                                    <td class="border p-3">
                                        <div class="space-y-4">

                                            @foreach ($group->components as $component)
                                                <div class="border rounded-lg p-3 space-y-3">

                                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                                        <div class="flex flex-wrap items-center gap-2">
                                                            <span class="font-semibold text-gray-800">
                                                                {{ $component->name }}
                                                            </span>

                                                            <span class="text-xs px-2 py-1 rounded-full
                                                                {{ $component->type === 'uts' ? 'bg-purple-100 text-purple-700' : '' }}
                                                                {{ $component->type === 'uas' ? 'bg-orange-100 text-orange-700' : '' }}
                                                                {{ $component->type === 'tugas' ? 'bg-blue-100 text-blue-700' : '' }}">
                                                                {{ strtoupper($component->type) }}
                                                            </span>

                                                            <span class="text-xs text-gray-500">
                                                                Bobot: {{ number_format($component->weight, 2) }}%
                                                            </span>
                                                        </div>

                                                        <a href="{{ route('guru.grades.show', $component->id) }}"
                                                           class="inline-flex items-center bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded-lg text-sm">
                                                            Kelola Nilai
                                                        </a>
                                                    </div>

                                                    @if ($component->has_unassessed_students)
                                                        <div class="bg-red-50 border border-red-200 text-red-700 rounded-lg p-3 text-sm">
                                                            <div class="flex items-start gap-2">
                                                                <span class="font-bold">!</span>
                                                                <span class="font-medium">
                                                                    Penilaian Seluruh Siswa Belum Terisi, Harap Segera diisi!
                                                                </span>
                                                            </div>
                                                        </div>
                                                    @else
                                                        <div class="bg-green-50 border border-green-200 text-green-700 rounded-lg p-3 text-sm">
                                                            Seluruh siswa sudah memiliki keterangan penilaian.
                                                        </div>
                                                    @endif

                                                </div>
                                            @endforeach

                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="border p-8 text-center text-gray-500">
                                        <p class="font-semibold">
                                            Belum ada kelompok penilaian.
                                        </p>
                                        <p class="text-sm mt-1">
                                            Silakan tambahkan komponen penilaian untuk memulai.
                                        </p>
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
