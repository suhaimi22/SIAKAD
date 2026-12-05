
<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Jadwal Mengajar
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Daftar jadwal pelajaran yang menjadi tanggung jawab Anda.
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white rounded-xl shadow-sm p-6">

                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
                    <div>
                        <h3 class="text-lg font-bold text-gray-800">
                            Jadwal Mengajar Saya
                        </h3>

                        @if ($teacher)
                            <p class="text-sm text-gray-500 mt-1">
                                {{ $teacher->name }}
                                @if ($teacher->nip)
                                    | NIP: {{ $teacher->nip }}
                                @endif
                            </p>
                        @endif
                    </div>

                    <a href="{{ route('guru.dashboard') }}"
                       class="inline-flex items-center justify-center px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 text-sm font-medium">
                        Kembali ke Dashboard
                    </a>
                </div>

                @if (!$teacher)

                    <div class="text-center py-12">
                        <h4 class="text-lg font-semibold text-gray-700">
                            Data Guru Belum Terhubung
                        </h4>
                        <p class="text-gray-500 mt-2">
                            Akun Anda belum terhubung dengan data guru.
                            Silakan hubungi Admin sekolah.
                        </p>
                    </div>

                @elseif ($schedules->isEmpty())

                    <div class="text-center py-12">
                        <h4 class="text-lg font-semibold text-gray-700">
                            Belum Ada Jadwal Mengajar
                        </h4>
                        <p class="text-gray-500 mt-2">
                            Saat ini belum ada jadwal yang ditetapkan untuk Anda.
                        </p>
                    </div>

                @else

                    <div class="mb-5 bg-blue-50 border border-blue-100 rounded-lg p-4">
                        <p class="text-sm text-blue-800">
                            Total jadwal mengajar:
                            <strong>{{ $schedules->count() }} jadwal</strong>
                        </p>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-600">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-100">
                                <tr>
                                    <th class="px-4 py-3">No.</th>
                                    <th class="px-4 py-3">Hari</th>
                                    <th class="px-4 py-3">Waktu</th>
                                    <th class="px-4 py-3">Mata Pelajaran</th>
                                    <th class="px-4 py-3">Kelas</th>
                                    <th class="px-4 py-3">Ruangan</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($schedules as $schedule)
                                    <tr class="border-b hover:bg-gray-50">
                                        <td class="px-4 py-3">
                                            {{ $loop->iteration }}
                                        </td>

                                        <td class="px-4 py-3 font-semibold text-gray-800">
                                            {{ $schedule->day }}
                                        </td>

                                        <td class="px-4 py-3 whitespace-nowrap">
                                            {{ substr($schedule->start_time, 0, 5) }}
                                            -
                                            {{ substr($schedule->end_time, 0, 5) }}
                                        </td>

                                        <td class="px-4 py-3 font-medium text-gray-800">
                                            {{ $schedule->subject->name ?? '-' }}
                                        </td>

                                        <td class="px-4 py-3">
                                            {{ $schedule->schoolClass->class_name ?? '-' }}
                                        </td>

                                        <td class="px-4 py-3">
                                            {{ $schedule->room ?? '-' }}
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
