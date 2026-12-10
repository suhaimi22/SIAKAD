
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Kelola Akun Guru') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl p-8">

                {{-- Judul --}}
                <div class="mb-6">
                    <h1 class="text-2xl font-bold text-[#1E325C]">
                        Data Akun Guru
                    </h1>
                    <p class="text-sm text-gray-500 mt-1">
                        Kelola informasi akun dan identitas guru yang terdaftar dalam sistem akademik.
                    </p>
                </div>

                {{-- Notifikasi --}}
                @if(session('success'))
                    <div class="mb-4 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-lg text-sm">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-4 p-4 bg-rose-50 border border-rose-200 text-rose-700 rounded-lg text-sm">
                        {{ session('error') }}
                    </div>
                @endif

                {{-- Pencarian dan Tombol Aksi --}}
                <div class="flex flex-col md:flex-row justify-between items-center gap-4 mb-6">

                    <form action="{{ route('admin.guru.index') }}"
                          method="GET"
                          class="flex items-center gap-2 w-full md:w-auto">

                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Cari NIP, nama guru, atau email..."
                            class="w-full md:w-80 rounded-lg border-gray-300 shadow-sm focus:border-blue-600 focus:ring-blue-600 text-sm py-2.5 px-4"
                        >

                        <button type="submit"
                                class="bg-[#21467A] hover:bg-[#19355c] text-white font-medium text-sm px-5 py-2.5 rounded-lg transition">
                            Cari
                        </button>

                        @if(request('search'))
                            <a href="{{ route('admin.guru.index') }}"
                               class="text-sm text-gray-500 hover:text-gray-700 px-2">
                                Reset
                            </a>
                        @endif
                    </form>

                    <div class="flex items-center gap-2.5 w-full md:w-auto justify-end">
                        <a href="{{ route('dashboard') }}"
                           class="bg-gray-500 hover:bg-gray-600 text-white font-medium text-sm px-4 py-2.5 rounded-lg transition">
                            Kembali
                        </a>

                        <a href="{{ route('admin.guru.create') }}"
                           class="bg-green-700 hover:bg-green-800 text-white font-medium text-sm px-4 py-2.5 rounded-lg transition">
                            + Tambah Guru
                        </a>
                    </div>
                </div>

                {{-- Tabel Data Guru --}}
                <div class="overflow-x-auto border border-gray-200 rounded-lg">
                    <table class="min-w-full divide-y divide-gray-200 text-sm text-left">

                        <thead class="bg-[#1E325C] text-white">
                            <tr>
                                <th class="px-5 py-3.5 font-semibold w-16">No</th>
                                <th class="px-5 py-3.5 font-semibold">NIP</th>
                                <th class="px-5 py-3.5 font-semibold">Nama Guru</th>
                                <th class="px-5 py-3.5 font-semibold">Email</th>
                                <th class="px-5 py-3.5 font-semibold w-64">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200 bg-white">

                            @forelse($gurus as $guru)
                                <tr class="hover:bg-gray-50 transition">

                                    <td class="px-5 py-4 text-gray-700">
                                        {{ $loop->iteration }}
                                    </td>

                                    <td class="px-5 py-4">
                                        <span class="bg-blue-50 text-[#1E325C] font-semibold px-2.5 py-1 rounded text-xs">
                                            {{ $guru->teacher->nip ?? ($guru->nip ?? '-') }}
                                        </span>
                                    </td>

                                    <td class="px-5 py-4 font-semibold text-[#1E325C]">
                                        {{ $guru->name }}
                                    </td>

                                    <td class="px-5 py-4 text-gray-600">
                                        {{ $guru->email }}
                                    </td>

                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-2">

                                            <a href="{{ route('admin.guru.show', $guru->id) }}"
                                               class="bg-blue-100 text-blue-700 hover:bg-blue-200 font-semibold text-xs px-3.5 py-2 rounded-md transition">
                                                Detail
                                            </a>

                                            <a href="{{ route('admin.guru.edit', $guru->id) }}"
                                               class="bg-amber-100 text-amber-800 hover:bg-amber-200 font-semibold text-xs px-3.5 py-2 rounded-md transition">
                                                Edit
                                            </a>

                                            <form action="{{ route('admin.guru.destroy', $guru->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Yakin ingin menghapus data guru ini?');">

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
                                    <td colspan="5" class="px-5 py-8 text-center text-gray-500">
                                        Belum ada data guru.
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                @if(method_exists($gurus, 'links'))
                    <div class="mt-5">
                        {{ $gurus->links() }}
                    </div>
                @endif

                {{-- Export dan Import --}}
                <div class="mt-6 flex flex-wrap items-center justify-end gap-3">

                    <a href="{{ route('admin.guru.export') }}"
                       class="bg-green-600 hover:bg-green-700 text-black px-4 py-2.5 rounded-lg text-sm font-semibold shadow-sm transition">
                        📥 Export Excel
                    </a>

                    <button type="button"
                            onclick="document.getElementById('modalImportGuru').classList.remove('hidden')"
                            class="bg-yellow-400 hover:bg-yellow-500 text-blue-950 px-4 py-2.5 rounded-lg text-sm font-bold shadow-sm transition">
                        📤 Import Excel
                    </button>

                </div>

            </div>
        </div>
    </div>

    {{-- Modal Import Guru --}}
    <div id="modalImportGuru"
         class="hidden fixed inset-0 z-50 flex items-center justify-center px-4"
         style="background-color: rgba(15, 23, 42, 0.65); backdrop-filter: blur(4px);">

        <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl overflow-hidden text-left border border-slate-200">

            {{-- Header Modal --}}
            <div class="bg-blue-900 px-6 py-4 flex items-center justify-between">

                <div>
                    <h3 class="text-lg font-bold text-white">
                        Import Data Guru
                    </h3>
                    <p class="text-xs text-blue-200">
                        Unggah file Excel format CSV (.csv)
                    </p>
                </div>

                <button type="button"
                        onclick="document.getElementById('modalImportGuru').classList.add('hidden')"
                        class="text-white hover:opacity-75 text-xl font-bold leading-none">
                    &times;
                </button>

            </div>

            {{-- Form Upload --}}
            <form action="{{ route('admin.guru.import') }}"
                  method="POST"
                  enctype="multipart/form-data"
                  class="p-6 space-y-4">

                @csrf

                <div class="p-3.5 rounded-xl bg-blue-50 border border-blue-100 text-xs text-slate-700 leading-relaxed">
                    <strong>Tips:</strong>
                    Klik tombol Export Excel terlebih dahulu jika belum memiliki template file yang sesuai.
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Pilih File (.csv)
                    </label>

                    <input type="file"
                           name="file"
                           accept=".csv"
                           required
                           class="w-full text-sm text-slate-700 border border-slate-300 rounded-lg p-2 bg-slate-50">
                </div>

                {{-- Tombol Modal --}}
                <div class="pt-3 flex items-center justify-end gap-3 border-t border-slate-100">

                    <button type="button"
                            onclick="document.getElementById('modalImportGuru').classList.add('hidden')"
                            class="bg-slate-100 text-slate-700 px-4 py-2.5 rounded-lg text-sm font-semibold hover:bg-slate-200 transition">
                        Batal
                    </button>

                    <button type="submit"
                            class="bg-blue-800 hover:bg-blue-900 text-white px-4 py-2.5 rounded-lg text-sm font-semibold transition">
                        Import Sekarang
                    </button>

                </div>

            </form>

        </div>
    </div>

</x-app-layout>
