@php
    // Tombol Detail hanya tampil jika fungsi show() dan halaman detail jadwal sudah ada
    $adaDetail = method_exists(\App\Http\Controllers\ScheduleController::class, 'show')
        && view()->exists('admin.schedules.show');

    // Nama kelas: mendukung kolom teks "class" maupun relasi ke tabel kelas
    $namaKelas = function ($s) {
        $k = $s->class ?? null;
        if (is_object($k)) {
            return $k->class_name ?? $k->name ?? '-';
        }
        return $k ?: (optional($s->schoolClass ?? null)->class_name ?? '-');
    };

    // Nomor urut tetap berlanjut di halaman 2, 3, dst.
    $mulai = method_exists($schedules, 'firstItem') ? ($schedules->firstItem() ?? 1) : 1;
@endphp

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Data Jadwal Pelajaran') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl p-8">
                
                {{-- Judul & Deskripsi --}}
                <div class="mb-6">
                    <h1 class="text-2xl font-bold text-[#1E325C]">Data Jadwal Pelajaran</h1>
                    <p class="text-sm text-gray-500 mt-1">
                        Kelola informasi jadwal pelajaran, guru, kelas, dan ruangan.
                    </p>
                </div>

                @if(session('success'))
                    <div class="mb-4 p-4 bg-green-100 border border-green-300 text-green-800 rounded-lg text-sm">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Baris Pencarian & Tombol Aksi --}}
                <div class="flex flex-col md:flex-row justify-between items-center gap-4 mb-6">
                    <form action="{{ route('admin.schedules.index') }}" method="GET" class="flex items-center gap-2 w-full md:w-auto">
                        <input 
                            type="text" 
                            name="search" 
                            value="{{ request('search') }}" 
                            placeholder="Cari kelas, mata pelajaran, atau guru..." 
                            class="w-full md:w-80 rounded-lg border-gray-300 shadow-sm focus:border-blue-600 focus:ring-blue-600 text-sm py-2.5 px-4"
                        >
                        <button type="submit" class="bg-[#21467A] hover:bg-[#19355c] text-white font-medium text-sm px-5 py-2.5 rounded-lg transition">
                            Cari
                        </button>
                        @if(request('search'))
                            <a href="{{ route('admin.schedules.index') }}" class="text-sm text-gray-500 hover:text-gray-700 px-2">
                                Reset
                            </a>
                        @endif
                    </form>

                    <div class="flex items-center gap-2.5 w-full md:w-auto justify-end">
                        <a href="{{ route('admin.dashboard') }}" class="bg-[#6B7280] hover:bg-[#4B5563] text-white font-medium text-sm px-4 py-2.5 rounded-lg transition">
                            Kembali
                        </a>
                        <a href="{{ route('admin.schedules.create') }}" class="bg-[#15803D] hover:bg-[#166534] text-white font-medium text-sm px-4 py-2.5 rounded-lg transition">
                            + Tambah Jadwal
                        </a>
                    </div>
                </div>

                {{-- Tabel Data --}}
                <div class="overflow-x-auto border border-gray-200 rounded-lg">
                    <table class="min-w-full divide-y divide-gray-200 text-sm text-left">
                        <thead class="bg-[#1E325C] text-white">
                            <tr>
                                <th class="px-5 py-3.5 font-semibold w-16">No</th>
                                <th class="px-5 py-3.5 font-semibold">Kelas</th>
                                <th class="px-5 py-3.5 font-semibold">Mata Pelajaran</th>
                                <th class="px-5 py-3.5 font-semibold">Guru</th>
                                <th class="px-5 py-3.5 font-semibold">Hari</th>
                                <th class="px-5 py-3.5 font-semibold">Waktu</th>
                                <th class="px-5 py-3.5 font-semibold">Ruangan</th>
                                <th class="px-5 py-3.5 font-semibold w-64">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @forelse($schedules as $schedule)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-5 py-4 text-gray-700">{{ $mulai + $loop->index }}</td>
                                    <td class="px-5 py-4">
                                        <span class="bg-blue-50 text-[#1E325C] font-semibold px-2.5 py-1 rounded text-xs">
                                            {{ $namaKelas($schedule) }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 font-semibold text-[#1E325C]">{{ $schedule->subject->name ?? '-' }}</td>
                                    <td class="px-5 py-4 text-gray-600">{{ $schedule->teacher->name ?? '-' }}</td>
                                    <td class="px-5 py-4 text-gray-600">{{ $schedule->day }}</td>
                                    <td class="px-5 py-4 text-gray-600">{{ $schedule->start_time }} - {{ $schedule->end_time }}</td>
                                    <td class="px-5 py-4 text-gray-600">{{ $schedule->room }}</td>
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-2">
                                            @if ($adaDetail)
                                                <a href="{{ route('admin.schedules.show', $schedule->id) }}"
                                                   class="bg-blue-100 text-blue-700 hover:bg-blue-200 font-semibold text-xs px-3.5 py-2 rounded-md transition">
                                                    Detail
                                                </a>
                                            @endif
                                            <a href="{{ route('admin.schedules.edit', $schedule->id) }}"
                                               class="bg-amber-100 text-amber-800 hover:bg-amber-200 font-semibold text-xs px-3.5 py-2 rounded-md transition">
                                                Edit
                                            </a>
                                            <form action="{{ route('admin.schedules.destroy', $schedule->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data jadwal ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="bg-rose-100 text-rose-700 hover:bg-rose-200 font-semibold text-xs px-3.5 py-2 rounded-md transition">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-5 py-8 text-center text-gray-500">
                                        Belum ada data jadwal pelajaran.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if (method_exists($schedules, 'links'))
                    <div class="mt-4">{{ $schedules->links() }}</div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>