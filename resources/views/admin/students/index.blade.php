{{-- resources/views/admin/students/index.blade.php --}}
@php
    // Nama route dan variabel disesuaikan dengan StudentController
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
                       <a href="{{ $rBack }}" class="rounded-lg bg-gray-500 px-5 py-2.5 text-sm font-semibold text-white hover:bg-gray-600">Kembali</a>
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
                                <th class="px-5 py-4 text-left font-semibold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 bg-white">
                            @forelse ($daftar as $m)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-5 py-4 text-slate-600">{{ $mulai + $loop->index }}</td>
                                    <td class="px-5 py-4">
                                        <span class="rounded bg-blue-50 px-2 py-1 text-[13px] text-slate-700">{{ $m->nis ?? '-' }}</span>
                                    </td>
                                    <td class="px-5 py-4 font-semibold text-[#1f3057]">{{ $nilaiNama($m) }}</td>
                                    <td class="px-5 py-4 text-slate-600">{{ $nilaiJk($m) }}</td>
                                    <td class="px-5 py-4 text-slate-600">{{ $nilaiKelas($m) }}</td>
                                    <td class="px-5 py-4">
                                        <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $warnaStatus($m->status ?? '') }}">{{ ucfirst((string) ($m->status ?? '-')) }}</span>
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-2">
                                            <a href="{{ $rt('admin.students.show', $m->id) }}" class="rounded-md bg-blue-100 px-3 py-1.5 text-xs font-semibold text-blue-700 hover:bg-blue-200">Detail</a>
                                            <a href="{{ $rt('admin.students.edit', $m->id) }}" class="rounded-md bg-amber-100 px-3 py-1.5 text-xs font-semibold text-amber-700 hover:bg-amber-200">Edit</a>
                                            <form method="POST" action="{{ $rt('admin.students.destroy', $m->id) }}" onsubmit="return confirm('Hapus data murid ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="rounded-md bg-rose-100 px-3 py-1.5 text-xs font-semibold text-rose-600 hover:bg-rose-200">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="px-5 py-10 text-center text-slate-500">Belum ada data murid.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if (method_exists($daftar, 'links'))
                    <div class="mt-4">{{ $daftar->links() }}</div>
                @endif

                {{-- Export / Import di bawah tabel, kanan (sama seperti Data Guru) --}}
                <div class="mt-6 flex justify-end gap-4">
                    <a href="{{ $rExport }}" class="inline-flex items-center gap-2 rounded-lg bg-white px-5 py-3 text-sm font-semibold text-slate-900 shadow-md ring-1 ring-slate-100 hover:bg-slate-50">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"><path d="M4 14v4a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-4" stroke="#3b6fd8" stroke-width="2" stroke-linecap="round"/><path d="M12 4v10m0 0-3.5-3.5M12 14l3.5-3.5" stroke="#e11d48" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        Export Excel
                    </a>
                    <button type="button" @click="importOpen = true" class="inline-flex items-center gap-2 rounded-lg bg-white px-5 py-3 text-sm font-semibold text-slate-900 shadow-md ring-1 ring-slate-100 hover:bg-slate-50">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"><path d="M4 14v4a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-4" stroke="#3b6fd8" stroke-width="2" stroke-linecap="round"/><path d="M12 14V4m0 0-3.5 3.5M12 4l3.5 3.5" stroke="#e11d48" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        Import Excel
                    </button>
                </div>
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