<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Kelola Data Murid') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl p-8">
                
                {{-- Judul & Deskripsi --}}
                <div class="mb-6">
                    <h1 class="text-2xl font-bold text-[#1E325C]">Data Murid</h1>
                    <p class="text-sm text-gray-500 mt-1">
                        Kelola data identitas dan akademik murid dalam sistem informasi akademik.
                    </p>
                </div>

                {{-- Alert Sukses (Opsional) --}}
                @if(session('success'))
                    <div class="mb-4 p-4 bg-green-100 border border-green-300 text-green-800 rounded-lg text-sm">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Baris Pencarian & Tombol Aksi --}}
                <div class="flex flex-col md:flex-row justify-between items-center gap-4 mb-6">
                    {{-- Form Pencarian --}}
                    <form action="{{ route('admin.students.index') }}" method="GET" class="flex items-center gap-2 w-full md:w-auto">
                        <input 
                            type="text" 
                            name="search" 
                            value="{{ request('search') }}" 
                            placeholder="Cari NIS atau nama murid..." 
                            class="w-full md:w-80 rounded-lg border-gray-300 shadow-sm focus:border-blue-600 focus:ring-blue-600 text-sm py-2.5 px-4"
                        >
                        <button type="submit" class="bg-[#21467A] hover:bg-[#19355c] text-white font-medium text-sm px-5 py-2.5 rounded-lg transition">
                            Cari
                        </button>
                        @if(request('search'))
                            <a href="{{ route('admin.students.index') }}" class="text-sm text-gray-500 hover:text-gray-700 px-2">
                                Reset
                            </a>
                        @endif
                    </form>

                    {{-- Tombol Kembali & Tambah --}}
                    <div class="flex items-center gap-2.5 w-full md:w-auto justify-end">
                        <a href="{{ route('dashboard') }}" class="bg-[#6B7280] hover:bg-[#4B5563] text-white font-medium text-sm px-4 py-2.5 rounded-lg transition">
                            Kembali
                        </a>
                        <a href="{{ route('admin.students.create') }}" class="bg-[#15803D] hover:bg-[#166534] text-white font-medium text-sm px-4 py-2.5 rounded-lg transition">
                            + Tambah Murid
                        </a>
                    </div>
                </div>

                {{-- Tabel Data --}}
                <div class="overflow-x-auto border border-gray-200 rounded-lg">
                    <table class="min-w-full divide-y divide-gray-200 text-sm text-left">
                        <thead class="bg-[#1E325C] text-white">
                            <tr>
                                <th class="px-5 py-3.5 font-semibold w-16">No</th>
                                <th class="px-5 py-3.5 font-semibold">NIS</th>
                                <th class="px-5 py-3.5 font-semibold">Nama Murid</th>
                                <th class="px-5 py-3.5 font-semibold">Jenis Kelamin</th>
                                <th class="px-5 py-3.5 font-semibold">Kelas</th>
                                <th class="px-5 py-3.5 font-semibold">Status</th>
                                <th class="px-5 py-3.5 font-semibold w-64">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @forelse($students as $index => $student)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-5 py-4 text-gray-700">{{ $loop->iteration }}</td>
                                    <td class="px-5 py-4">
                                        <span class="bg-blue-50 text-[#1E325C] font-semibold px-2.5 py-1 rounded text-xs">
                                            {{ $student->nis }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 font-semibold text-[#1E325C]">{{ $student->name }}</td>
                                    <td class="px-5 py-4 text-gray-600">{{ $student->gender }}</td>
                                    <td class="px-5 py-4 text-gray-600">{{ $student->schoolClass?->class_name ?? '-' }}</td>
                                    <td class="px-5 py-4">
                                        @if($student->status === 'aktif')
                                            <span class="bg-green-100 text-green-800 font-semibold text-xs px-3 py-1.5 rounded-full">
                                                Aktif
                                            </span>
                                        @elseif($student->status === 'berhenti')
                                            <span class="bg-red-100 text-red-800 font-semibold text-xs px-3 py-1.5 rounded-full">
                                                Berhenti
                                            </span>
                                        @else
                                            <span class="bg-blue-100 text-blue-800 font-semibold text-xs px-3 py-1.5 rounded-full">
                                                Alumni
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-2">
                                            <a href="{{ route('admin.students.show', $student->id) }}" 
                                            class="bg-blue-100 text-blue-700 hover:bg-blue-200 font-semibold text-xs px-3.5 py-2 rounded-md transition">
                                                Detail
                                            </a>
                                            <a href="{{ route('admin.students.edit', $student->id) }}" 
                                            class="bg-amber-100 text-amber-800 hover:bg-amber-200 font-semibold text-xs px-3.5 py-2 rounded-md transition">
                                                Edit
                                            </a>
                                            <form action="{{ route('admin.students.destroy', $student->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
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
                                    <td colspan="6" class="px-5 py-8 text-center text-gray-500">
                                        Belum ada data murid.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Export dan Import --}}
                    <div class="mt-6 flex flex-wrap items-center justify-end gap-3">

                        <a href="{{ route('admin.students.export') }}"
                        class="bg-green-600 hover:bg-green-700 text-white px-4 py-2.5 rounded-lg text-sm font-semibold shadow-sm transition">
                            📥 Export Excel
                        </a>

                        <button type="button"
                                onclick="document.getElementById('modalImportMurid').classList.remove('hidden')"
                                class="bg-yellow-400 hover:bg-yellow-500 text-blue-950 px-4 py-2.5 rounded-lg text-sm font-bold shadow-sm transition">
                            📤 Import Excel
                        </button>

                    </div>
            </div>
        </div>
    </div>
</x-app-layout>
