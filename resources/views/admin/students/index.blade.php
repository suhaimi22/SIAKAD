<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Kelola Data Murid') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl p-8">

                {{-- Judul --}}
                <div class="mb-6">
                    <h1 class="text-2xl font-bold text-[#1E325C]">Data Murid</h1>
                    <p class="text-sm text-gray-500 mt-1">
                        Kelola data identitas dan akademik murid dalam sistem informasi akademik.
                    </p>
                </div>

                {{-- Alert Sukses --}}
                @if(session('success'))
                    <div class="mb-5 p-4 bg-green-100 border border-green-300 text-green-800 rounded-lg text-sm">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Alert Error --}}
                @if($errors->any())
                    <div class="mb-5 p-4 bg-red-50 border border-red-200 text-red-800 rounded-lg text-sm">
                        <p class="font-semibold mb-2">Import gagal. Periksa kembali data berikut:</p>
                        <ul class="list-disc list-inside space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Import Data Siswa --}}
                <div class="mb-7 border border-gray-200 rounded-xl overflow-hidden">
                    <div class="bg-[#1E325C] px-5 py-4">
                        <h3 class="text-white font-semibold text-base">
                            Import Data Murid
                        </h3>
                        <p class="text-blue-100 text-xs mt-1">
                            Tambahkan banyak data murid sekaligus menggunakan file Excel.
                        </p>
                    </div>

                    <div class="p-5">

                        {{-- Informasi dan Template --}}
                        <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 mb-5">
                            <div>
                                <p class="text-sm font-semibold text-gray-700">
                                    Gunakan format template yang telah disediakan.
                                </p>
                                <p class="text-xs text-gray-500 mt-1">
                                    Format file: XLSX, XLS, atau CSV. Maksimal 5 MB.
                                </p>
                            </div>

                            <a href="{{ route('admin.students.template') }}"
                                class="inline-flex items-center justify-center bg-blue-50 hover:bg-blue-100 text-[#1E325C] font-semibold text-sm px-4 py-2.5 rounded-lg transition border border-blue-200">
                                Download Template Excel
                            </a>
                        </div>

                        {{-- Form Import --}}
                        <form action="{{ route('admin.students.import') }}"
                              method="POST"
                              enctype="multipart/form-data">

                            @csrf

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                                {{-- Pilih Kelas --}}
                                <div>
                                    <label for="class_id" class="block text-sm font-semibold text-gray-700 mb-2">
                                        Kelas Tujuan
                                    </label>

                                    <select name="class_id"
                                            id="class_id"
                                            required
                                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-600 focus:ring-blue-600 text-sm">

                                        <option value="">-- Pilih Kelas --</option>

                                        @foreach($classes as $class)
                                            <option value="{{ $class->id }}"
                                                {{ old('class_id') == $class->id ? 'selected' : '' }}>
                                                {{ $class->class_name }}
                                            </option>
                                        @endforeach
                                    </select>

                                    @error('class_id')
                                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- Upload File --}}
                                <div>
                                    <label for="file" class="block text-sm font-semibold text-gray-700 mb-2">
                                        File Data Murid
                                    </label>

                                    <input type="file"
                                           name="file"
                                           id="file"
                                           accept=".xlsx,.xls,.csv"
                                           required
                                           class="w-full rounded-lg border border-gray-300 text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:border-0 file:bg-blue-50 file:text-[#1E325C] file:font-semibold hover:file:bg-blue-100">

                                    @error('file')
                                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div class="flex justify-end mt-5">
                                <button type="submit"
                                        onclick="return confirm('Yakin ingin mengimpor data murid ke kelas yang dipilih?')"
                                        class="bg-[#21467A] hover:bg-[#19355c] text-white font-semibold text-sm px-6 py-2.5 rounded-lg transition">
                                    Import Data Murid
                                </button>
                            </div>
                        </form>

                        {{-- Petunjuk Format --}}
                        <div class="mt-5 bg-blue-50 border border-blue-100 rounded-lg p-4">
                            <p class="text-xs font-semibold text-[#1E325C] mb-2">
                                Petunjuk pengisian template:
                            </p>
                            <ul class="text-xs text-gray-600 list-disc list-inside space-y-1">
                                <li>NIS wajib diisi dan tidak boleh duplikat.</li>
                                <li>Nama murid wajib diisi.</li>
                                <li>Jenis kelamin diisi dengan L atau P.</li>
                                <li>Tanggal lahir menggunakan format YYYY-MM-DD.</li>
                                <li>Alamat boleh dikosongkan.</li>
                                <li>Status murid saat import otomatis menjadi Aktif.</li>
                            </ul>
                        </div>
                    </div>
                </div>

                {{-- Pencarian dan Tombol Aksi --}}
                <div class="flex flex-col md:flex-row justify-between items-center gap-4 mb-6">

                    <form action="{{ route('admin.students.index') }}"
                          method="GET"
                          class="flex items-center gap-2 w-full md:w-auto">

                        <input type="text"
                               name="search"
                               value="{{ request('search') }}"
                               placeholder="Cari NIS atau nama murid..."
                               class="w-full md:w-80 rounded-lg border-gray-300 shadow-sm focus:border-blue-600 focus:ring-blue-600 text-sm py-2.5 px-4">

                        <button type="submit"
                                class="bg-[#21467A] hover:bg-[#19355c] text-white font-medium text-sm px-5 py-2.5 rounded-lg transition">
                            Cari
                        </button>

                        @if(request('search'))
                            <a href="{{ route('admin.students.index') }}"
                               class="text-sm text-gray-500 hover:text-gray-700 px-2">
                                Reset
                            </a>
                        @endif
                    </form>

                    <div class="flex items-center gap-2.5 w-full md:w-auto justify-end">

                        <a href="{{ route('admin.students.export') }}"
                           class="bg-blue-100 hover:bg-blue-200 text-blue-800 font-medium text-sm px-4 py-2.5 rounded-lg transition">
                            Export Excel
                        </a>

                        <a href="{{ route('dashboard') }}"
                           class="bg-[#6B7280] hover:bg-[#4B5563] text-white font-medium text-sm px-4 py-2.5 rounded-lg transition">
                            Kembali
                        </a>

                        <a href="{{ route('admin.students.create') }}"
                           class="bg-[#15803D] hover:bg-[#166534] text-white font-medium text-sm px-4 py-2.5 rounded-lg transition">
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

                                    <td class="px-5 py-4 text-gray-700">
                                        {{ $loop->iteration }}
                                    </td>

                                    <td class="px-5 py-4">
                                        <span class="bg-blue-50 text-[#1E325C] font-semibold px-2.5 py-1 rounded text-xs">
                                            {{ $student->nis }}
                                        </span>
                                    </td>

                                    <td class="px-5 py-4 font-semibold text-[#1E325C]">
                                        {{ $student->name }}
                                    </td>

                                    <td class="px-5 py-4 text-gray-600">
                                        {{ $student->gender }}
                                    </td>

                                    <td class="px-5 py-4 text-gray-600">
                                        {{ $student->schoolClass?->class_name ?? '-' }}
                                    </td>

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

                                            <form action="{{ route('admin.students.destroy', $student->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Yakin ingin menghapus data ini?');">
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
                                    <td colspan="7" class="px-5 py-8 text-center text-gray-500">
                                        Belum ada data murid.
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>
                    </table>
                </div>

<<<<<<< HEAD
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
=======
                <div class="mt-4 text-xs text-gray-500">
                    Menampilkan {{ $students->count() }} data murid.
                </div>

>>>>>>> 0968a7ec836d6a4c58879bd0cc1e70f19737768d
            </div>
        </div>
    </div>
</x-app-layout>
