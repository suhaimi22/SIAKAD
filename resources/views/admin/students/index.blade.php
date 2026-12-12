{{-- resources/views/admin/students/index.blade.php --}}
@php

    $rt = fn (string $nama, $param = []) => \Illuminate\Support\Facades\Route::has($nama) ? route($nama, $param) : '#';

    $daftar    = $students ?? collect();   // dari StudentController@index
    $daftarKls = $classes ?? collect();    // daftar kelas untuk "Kelas Tujuan"

    $rIndex  = $rt('admin.students.index');
    $rCreate = $rt('admin.students.create');
    $rExport = $rt('admin.students.export');
    $rImport = $rt('admin.students.import');
    $rBack   = $rt('admin.dashboard');

    // Route unduh template: dicoba beberapa kemungkinan nama
    $namaTemplate = collect([
        'admin.students.template',
        'admin.students.download-template',
        'admin.students.downloadTemplate',
        'admin.students.template.download',
    ])->first(fn ($n) => \Illuminate\Support\Facades\Route::has($n));
    $rTemplate = $namaTemplate ? route($namaTemplate) : '#';

    $nilaiNama  = fn ($m) => $m->name ?? '-';
    $nilaiJk    = fn ($m) => $m->gender ?? '-';
    $nilaiKelas = fn ($m) => optional($m->schoolClass)->class_name ?? '-';
    $warnaStatus = fn ($s) => match (strtolower((string) $s)) {
        'aktif'   => 'bg-green-100 text-green-700',
        'berhenti' => 'bg-red-100 text-red-700',
        'alumni' => 'bg-blue-100 text-blue-700',
        default   => 'bg-slate-100 text-slate-600',
    };
    $mulai = method_exists($daftar, 'firstItem') ? ($daftar->firstItem() ?? 1) : 1;
@endphp

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Kelola Data Murid</h2>
    </x-slot>

    <div class="py-8" x-data="{ importOpen: false }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-2xl p-6 sm:p-8">

                {{-- Judul --}}
                <h1 class="text-2xl font-extrabold text-[#1f3057]">Data Murid</h1>
                <p class="mt-1 text-sm text-slate-500">Kelola data identitas dan akademik murid dalam sistem informasi akademik.</p>

                @if (session('success'))
                    <div class="mt-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('success') }}</div>
                @endif
                @if (session('error') || $errors->any())
                    <div class="mt-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                        {{ session('error') ?? $errors->first() }}
                    </div>
                @endif

                {{-- Pencarian + tombol atas --}}
                <div class="mt-6 flex flex-wrap items-center justify-between gap-3">
                    <form method="GET" action="{{ $rIndex }}" class="flex items-center gap-3">
                        <input type="text" name="search" value="{{ request('search') }}"
                               placeholder="Cari NIS atau nama murid..."
                               class="w-72 rounded-lg border-slate-300 text-sm shadow-sm focus:border-[#234a7d] focus:ring-[#234a7d]">
                        <button type="submit" class="rounded-lg bg-[#234a7d] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#1c3c66]">Cari</button>
                    </form>

                    <div class="flex items-center gap-3">
                        <a href="{{ $rCreate }}" class="rounded-lg bg-green-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-green-800">+ Tambah Murid</a>
                    </div>
                </div>

                {{-- Tabel --}}
            <div class="mt-5 overflow-x-auto rounded-xl border border-slate-200">
                <table class="min-w-full text-sm">
                    <thead class="bg-[#1f3258] text-white">
                        <tr>
                            <th class="px-5 py-4 text-left font-semibold">No</th>
                            <th class="px-5 py-4 text-left font-semibold">NIS</th>
                            <th class="px-5 py-4 text-left font-semibold">Nama Murid</th>
                            <th class="px-5 py-4 text-left font-semibold">Jenis Kelamin</th>
                            <th class="px-5 py-4 text-left font-semibold">Kelas</th>
                            <th class="px-5 py-4 text-left font-semibold">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 bg-white">
                        @forelse ($daftar as $m)
                            @php
                                $detailUrl = \Illuminate\Support\Facades\Route::has('admin.students.show')
                                    ? route('admin.students.show', $m->id)
                                    : '#';
                            @endphp
                            <tr class="hover:bg-slate-50">
                                <td class="px-5 py-4 text-slate-600">{{ $mulai + $loop->index }}</td>
                                <td class="px-5 py-4">
                                    <span class="rounded bg-blue-50 px-2 py-1 text-[13px] text-slate-700">{{ $m->nis ?? '-' }}</span>
                                </td>
                                <td class="px-5 py-4 font-semibold">
                                    <a href="{{ $detailUrl }}" class="text-[#1f3057] hover:text-[#234a7d] hover:underline transition">
                                        {{ $nilaiNama($m) }}
                                    </a>
                                </td>
                                <td class="px-5 py-4 text-slate-600">{{ $nilaiJk($m) }}</td>
                                <td class="px-5 py-4 text-slate-600">{{ $nilaiKelas($m) }}</td>
                                <td class="px-5 py-4">
                                    <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $warnaStatus($m->status ?? '') }}">
                                        {{ ucfirst((string) ($m->status ?? '-')) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-10 text-center text-slate-500">Belum ada data murid.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
        {{-- ===== Jendela Import (muncul saat tombol Import Excel diklik) ===== --}}
        <div x-show="importOpen" x-cloak x-transition.opacity
             class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4"
             @keydown.escape.window="importOpen = false">
            <div @click.outside="importOpen = false" class="w-full max-w-2xl overflow-hidden rounded-2xl bg-white shadow-xl">
                <div class="bg-[#1f3258] px-6 py-4 text-white">
                    <h3 class="font-semibold">Import Data Murid</h3>
                    <p class="mt-0.5 text-xs text-slate-200">Tambahkan banyak data murid sekaligus menggunakan file Excel.</p>
                </div>

                <form method="POST" action="{{ $rImport }}" enctype="multipart/form-data" class="space-y-5 p-6">
                    @csrf

                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-sm font-semibold text-slate-800">Gunakan format template yang telah disediakan.</p>
                            <p class="mt-1 text-xs text-slate-500">Format file: XLSX, XLS, atau CSV. Maksimal 5 MB.</p>
                        </div>
                        <a href="{{ $rTemplate }}" class="shrink-0 rounded-lg border border-blue-200 bg-blue-50 px-4 py-2 text-sm font-semibold text-[#1f3057] hover:bg-blue-100">Download Template Excel</a>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="block text-sm font-semibold text-slate-800">Kelas Tujuan</label>
                            <select name="class_id" class="mt-1.5 block w-full rounded-lg border-slate-300 text-sm shadow-sm">
                                <option value="">-- Pilih Kelas --</option>
                                @foreach ($daftarKls as $k)
                                    <option value="{{ $k->id }}">{{ $k->class_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-800">File Data Murid</label>
                            <input type="file" name="file" accept=".xlsx,.xls,.csv" required
                                   class="mt-1.5 block w-full rounded-lg border border-slate-300 text-sm">
                        </div>
                    </div>

                    <div class="rounded-lg border border-blue-100 bg-blue-50/70 p-4 text-xs text-slate-700">
                        <p class="font-semibold text-[#1f3057]">Petunjuk pengisian template:</p>
                        <ul class="mt-2 list-disc space-y-1 pl-5">
                            <li>NIS wajib diisi dan tidak boleh duplikat.</li>
                            <li>Nama murid wajib diisi.</li>
                            <li>Jenis kelamin diisi dengan L atau P.</li>
                            <li>Tanggal lahir menggunakan format YYYY-MM-DD.</li>
                            <li>Alamat boleh dikosongkan.</li>
                            <li>Status murid saat import otomatis menjadi Aktif.</li>
                        </ul>
                    </div>

                    <div class="flex justify-end gap-3">
                        <button type="button" @click="importOpen = false" class="rounded-lg bg-slate-100 px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-200">Batal</button>
                        <button type="submit" class="rounded-lg bg-[#234a7d] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#1c3c66]">Import Data Murid</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>