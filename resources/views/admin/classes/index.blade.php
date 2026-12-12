@php
    $rt = fn (string $nama, $param = []) => \Illuminate\Support\Facades\Route::has($nama) ? route($nama, $param) : '#';

    $rExport   = $rt('admin.classes.export');
    $rImport   = $rt('admin.classes.import');
    $rTemplate = $rt('admin.classes.template') !== '#' ? $rt('admin.classes.template') : $rExport;
@endphp

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Data Kelas') }}
        </h2>
    </x-slot>

    <div class="py-8" x-data="{ importOpen: false }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-2xl p-6 sm:p-8">

                {{-- Judul & Deskripsi --}}
                <h1 class="text-2xl font-extrabold text-[#1f3057]">Data Kelas</h1>
                <p class="mt-1 text-sm text-slate-500">
                    Kelola informasi dan daftar kelas dalam sistem informasi akademik.
                </p>

                @if (session('success'))
                    <div class="mt-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error') || $errors->any())
                    <div class="mt-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                        {{ session('error') ?? $errors->first() }}
                    </div>
                @endif

                {{-- Baris Pencarian & Tombol Aksi --}}
                <div class="mt-6 flex flex-wrap items-center justify-between gap-3">
                    <form action="{{ route('admin.classes.index') }}" method="GET" class="flex flex-wrap items-center gap-3">
                        <input type="text"
                               name="search"
                               value="{{ request('search') }}"
                               placeholder="Cari nama kelas atau wali kelas..."
                               class="w-72 rounded-lg border-slate-300 text-sm shadow-sm focus:border-[#234a7d] focus:ring-[#234a7d]">

                        <button type="submit"
                                class="rounded-lg bg-[#234a7d] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#1c3c66] transition">
                            Cari
                        </button>

                        @if (request('search'))
                            <a href="{{ route('admin.classes.index') }}"
                               class="text-sm text-slate-500 hover:text-slate-700 px-1">
                                Reset
                            </a>
                        @endif
                    </form>

                    <div class="flex items-center gap-3">
                        <a href="{{ route('dashboard') }}"
                           class="rounded-lg bg-slate-500 px-5 py-2.5 text-sm font-semibold text-white hover:bg-slate-600 transition">
                            Kembali
                        </a>
                        <a href="{{ route('admin.classes.create') }}"
                           class="rounded-lg bg-green-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-green-800 transition">
                            + Tambah Kelas
                        </a>
                    </div>
                </div>

                {{-- Tabel Data --}}
                <div class="mt-5 overflow-x-auto rounded-xl border border-slate-200">
                    <table class="min-w-full text-sm">
                        <thead class="bg-[#1f3258] text-white">
                            <tr>
                                <th class="px-5 py-4 text-left font-semibold w-16">No</th>
                                <th class="px-5 py-4 text-left font-semibold">Nama Kelas</th>
                                <th class="px-5 py-4 text-left font-semibold">Wali Kelas</th>
                                <th class="px-5 py-4 text-left font-semibold">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 bg-white">
                            @forelse ($classes as $class)
                                @php
                                    $namaKelas = $class->name ?? $class->class_name ?? '-';
                                    $detailUrl = \Illuminate\Support\Facades\Route::has('admin.classes.show')
                                        ? route('admin.classes.show', $class->id)
                                        : '#';
                                @endphp
                                <tr class="hover:bg-slate-50">
                                    <td class="px-5 py-4 text-slate-600">{{ $loop->iteration }}</td>
                                    <td class="px-5 py-4 font-semibold">
                                        <a href="{{ $detailUrl }}" class="rounded bg-blue-50 px-2.5 py-1 text-[13px] font-semibold text-[#1f3057] hover:bg-blue-100 transition">
                                            {{ $namaKelas }}
                                        </a>
                                    </td>
                                    <td class="px-5 py-4 font-semibold text-[#1f3057]">
                                        {{ $class->homeroomTeacher->name ?? $class->teacher_name ?? '-' }}
                                    </td>
                                    <td class="px-5 py-4 text-slate-600">{{ $class->description ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-5 py-10 text-center text-slate-500">
                                        Belum ada data kelas.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                {{-- Export / Import di bawah tabel, kanan (seragam dengan Data Murid) --}}
                <div class="mt-6 flex flex-wrap justify-end gap-4">
                    <a href="{{ $rExport }}"
                       class="inline-flex items-center gap-2 rounded-lg bg-white px-5 py-3 text-sm font-semibold text-slate-900 shadow-md ring-1 ring-slate-100 hover:bg-slate-50">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none">
                            <path d="M4 14v4a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-4" stroke="#3b6fd8" stroke-width="2" stroke-linecap="round"/>
                            <path d="M12 4v10m0 0-3.5-3.5M12 14l3.5-3.5" stroke="#e11d48" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        Export Excel
                    </a>
                    <button type="button"
                            @click="importOpen = true"
                            class="inline-flex items-center gap-2 rounded-lg bg-white px-5 py-3 text-sm font-semibold text-slate-900 shadow-md ring-1 ring-slate-100 hover:bg-slate-50">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none">
                            <path d="M4 14v4a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-4" stroke="#3b6fd8" stroke-width="2" stroke-linecap="round"/>
                            <path d="M12 14V4m0 0-3.5 3.5M12 4l3.5 3.5" stroke="#e11d48" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        Import Excel
                    </button>
                </div>
            </div>
        </div>

        {{-- ===== Modal Import Data Kelas (seragam dengan Data Murid) ===== --}}
        <div x-show="importOpen" x-cloak x-transition.opacity
             class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4"
             @keydown.escape.window="importOpen = false">
            <div @click.outside="importOpen = false" class="w-full max-w-2xl overflow-hidden rounded-2xl bg-white shadow-xl">
                <div class="bg-[#1f3258] px-6 py-4 text-white">
                    <h3 class="font-semibold">Import Data Kelas</h3>
                    <p class="mt-0.5 text-xs text-slate-200">Tambahkan banyak data kelas sekaligus menggunakan file Excel.</p>
                </div>

                <form method="POST" action="{{ $rImport }}" enctype="multipart/form-data" class="space-y-5 p-6">
                    @csrf

                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-sm font-semibold text-slate-800">Gunakan format template yang telah disediakan.</p>
                            <p class="mt-1 text-xs text-slate-500">Format file: XLSX, XLS, atau CSV. Maksimal 5 MB.</p>
                        </div>
                        <a href="{{ $rTemplate }}"
                           class="shrink-0 rounded-lg border border-blue-200 bg-blue-50 px-4 py-2 text-sm font-semibold text-[#1f3057] hover:bg-blue-100">
                            Download Template Excel
                        </a>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-800">File Data Kelas</label>
                        <input type="file" name="file" accept=".xlsx,.xls,.csv" required
                               class="mt-1.5 block w-full rounded-lg border border-slate-300 text-sm">
                    </div>

                    <div class="rounded-lg border border-blue-100 bg-blue-50/70 p-4 text-xs text-slate-700">
                        <p class="font-semibold text-[#1f3057]">Petunjuk pengisian template:</p>
                        <ul class="mt-2 list-disc space-y-1 pl-5">
                            <li>Nama kelas wajib diisi dan tidak boleh duplikat.</li>
                            <li>Kolom wali kelas dan keterangan bersifat opsional.</li>
                        </ul>
                    </div>

                    <div class="flex justify-end gap-3">
                        <button type="button" @click="importOpen = false"
                                class="rounded-lg bg-slate-100 px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-200">
                            Batal
                        </button>
                        <button type="submit"
                                class="rounded-lg bg-[#234a7d] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#1c3c66]">
                            Import Data Kelas
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
