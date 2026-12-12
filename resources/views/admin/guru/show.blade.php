<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detail Akun Guru') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl p-8">
                
                {{-- Header & Tombol Navigasi --}}
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 pb-6 border-b border-gray-200">
                    <div>
                        <h1 class="text-2xl font-bold text-[#1E325C]">Detail Informasi Guru</h1>
                        <p class="text-sm text-gray-500 mt-1">
                            Informasi lengkap identitas dan akun guru dalam sistem akademik.
                        </p>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <a href="{{ route('admin.guru.index') }}" class="bg-[#6B7280] hover:bg-[#4B5563] text-white font-medium text-sm px-4 py-2.5 rounded-lg transition">
                            Kembali
                        </a>
                        <a href="{{ route('admin.guru.edit', $teacher->id) }}" class="bg-[#EAB308] hover:bg-[#CA8A04] text-white font-medium text-sm px-4 py-2.5 rounded-lg transition">
                            Edit Data
                        </a>
                        @if (\Illuminate\Support\Facades\Route::has('admin.guru.destroy'))
                            <form method="POST"
                                  action="{{ route('admin.guru.destroy', $teacher->id) }}"
                                  onsubmit="return confirm('Yakin ingin menghapus data guru ini? Tindakan ini tidak bisa dibatalkan.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-medium text-sm px-4 py-2.5 rounded-lg transition cursor-pointer">
                                    Hapus
                                </button>
                            </form>
                        @endif
                    </div>
                </div>

                {{-- Informasi Detail Guru --}}
                <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-gray-50 p-4 rounded-lg border border-gray-100">
                        <span class="block text-xs font-semibold uppercase tracking-wider text-gray-400">Nama Lengkap</span>
                        <span class="mt-1 block text-base font-bold text-[#1E325C]">{{ $teacher->name }}</span>
                    </div>

                    <div class="bg-gray-50 p-4 rounded-lg border border-gray-100">
                        <span class="block text-xs font-semibold uppercase tracking-wider text-gray-400">NIP</span>
                        <span class="mt-1 inline-block bg-blue-100 text-[#1E325C] font-semibold px-3 py-1 rounded text-sm">
                            {{ $teacher->nip ?? '-' }}
                        </span>
                    </div>

                    <div class="bg-gray-50 p-4 rounded-lg border border-gray-100">
                        <span class="block text-xs font-semibold uppercase tracking-wider text-gray-400">Alamat Email</span>
                        <span class="mt-1 block text-base font-medium text-gray-800">{{ $teacher->email }}</span>
                    </div>

                    <div class="bg-gray-50 p-4 rounded-lg border border-gray-100">
                        <span class="block text-xs font-semibold uppercase tracking-wider text-gray-400">No. Telepon / HP</span>
                        <span class="mt-1 block text-base font-medium text-gray-800">{{ $teacher->phone ?? '-' }}</span>
                    </div>

                    <div class="bg-gray-50 p-4 rounded-lg border border-gray-100">
                        <span class="block text-xs font-semibold uppercase tracking-wider text-gray-400">Jenis Kelamin</span>
                        <span class="mt-1 block text-base font-medium text-gray-800">{{ $teacher->gender ?? '-' }}</span>
                    </div>

                    <div class="bg-gray-50 p-4 rounded-lg border border-gray-100">
                        <span class="block text-xs font-semibold uppercase tracking-wider text-gray-400">Tanggal Terdaftar</span>
                        <span class="mt-1 block text-base font-medium text-gray-800">
                            {{ $teacher->created_at ? $teacher->created_at->format('d M Y, H:i') : '-' }}
                        </span>
                    </div>

                    <div class="bg-gray-50 p-4 rounded-lg border border-gray-100 md:col-span-2">
                        <span class="block text-xs font-semibold uppercase tracking-wider text-gray-400">Alamat</span>
                        <span class="mt-1 block text-base font-medium text-gray-800">{{ $teacher->address ?? '-' }}</span>
                    </div>
                </div>

                {{-- Daftar Jadwal Mengajar Guru (Opsional jika ada relasi schedules) --}}
                @if(isset($teacher->schedules) && $teacher->schedules->count() > 0)
                    <div class="mt-8 pt-6 border-t border-gray-200">
                        <h2 class="text-lg font-bold text-[#1E325C] mb-4">Jadwal Mengajar</h2>
                        <div class="overflow-x-auto border border-gray-200 rounded-lg">
                            <table class="min-w-full divide-y divide-gray-200 text-sm text-left">
                                <thead class="bg-[#1E325C] text-white">
                                    <tr>
                                        <th class="px-4 py-3 font-semibold w-14">No</th>
                                        <th class="px-4 py-3 font-semibold">Hari</th>
                                        <th class="px-4 py-3 font-semibold">Waktu</th>
                                        <th class="px-4 py-3 font-semibold">Mata Pelajaran</th>
                                        <th class="px-4 py-3 font-semibold">Kelas</th>
                                        <th class="px-4 py-3 font-semibold">Ruangan</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 bg-white">
                                    @foreach($teacher->schedules as $schedule)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-4 py-3 text-gray-700">{{ $loop->iteration }}</td>
                                            <td class="px-4 py-3 font-medium text-gray-800">{{ $schedule->day }}</td>
                                            <td class="px-4 py-3 text-gray-600">{{ $schedule->start_time }} - {{ $schedule->end_time }}</td>
                                            <td class="px-4 py-3 font-semibold text-[#1E325C]">{{ $schedule->subject->name ?? '-' }}</td>
                                            <td class="px-4 py-3 text-gray-600">{{ $schedule->class }}</td>
                                            <td class="px-4 py-3 text-gray-600">{{ $schedule->room }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>
