<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Daftar Siswa
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Informasi siswa pada kelas yang Anda ajar.
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white rounded-xl shadow-sm p-6">

                <!-- Informasi Kelas -->
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
                    <div>
                        <h3 class="text-xl font-bold text-gray-800">
                            Kelas {{ $schoolClass->class_name }}
                        </h3>

                        <p class="text-sm text-gray-500 mt-1">
                            Tingkat {{ $schoolClass->grade }}
                            | Tahun Ajaran {{ $schoolClass->academic_year }}
                        </p>
                    </div>

                    <a href="{{ route('guru.kelas.index') }}"
                       class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 text-sm font-medium text-center">
                        Kembali ke Daftar Kelas
                    </a>
                </div>

                <!-- Ringkasan Jumlah Siswa -->
                <div class="bg-blue-50 border border-blue-100 rounded-lg p-4 mb-6">
                    <p class="text-sm text-blue-800">
                        Total siswa:
                        <strong>{{ $students->count() }} siswa</strong>
                    </p>
                </div>

                <!-- Notifikasi Berhasil -->
                @if (session('success'))
                    <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-lg">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- Notifikasi Kesalahan -->
                @if ($errors->any())
                    <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-lg">
                        <p class="font-semibold mb-2">
                            Data belum berhasil diproses:
                        </p>

                        <ul class="list-disc list-inside text-sm space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                {{-- Contoh Pengisian Template --}}
                <div style="background:#eff6ff; border:1px solid #bfdbfe; border-radius:12px; padding:18px; margin-bottom:20px;">
                    <h3 style="font-size:16px; font-weight:700; color:#263b60; margin-bottom:8px;">
                        Contoh Pengisian Template Excel
                    </h3>

                    <p style="font-size:13px; color:#475569; margin-bottom:12px;">
                        Isi data siswa sesuai kolom pada template Excel yang telah disediakan.
                        Berikut contoh pengisiannya:
                    </p>

                    <div style="overflow-x:auto;">
                        <table style="width:100%; border-collapse:collapse; background:white; font-size:12px;">
                            <thead>
                                <tr style="background:#dbeafe; color:#263b60;">
                                    <th style="padding:9px; border:1px solid #cbd5e1;">NIS</th>
                                    <th style="padding:9px; border:1px solid #cbd5e1;">Nama</th>
                                    <th style="padding:9px; border:1px solid #cbd5e1;">Jenis Kelamin</th>
                                    <th style="padding:9px; border:1px solid #cbd5e1;">Tanggal Lahir</th>
                                    <th style="padding:9px; border:1px solid #cbd5e1;">Alamat</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td style="padding:9px; border:1px solid #cbd5e1;">00123</td>
                                    <td style="padding:9px; border:1px solid #cbd5e1;">Andi Saputra</td>
                                    <td style="padding:9px; border:1px solid #cbd5e1;">L</td>
                                    <td style="padding:9px; border:1px solid #cbd5e1;">2009-05-12</td>
                                    <td style="padding:9px; border:1px solid #cbd5e1;">Sukamara</td>
                                </tr>
                                <tr>
                                    <td style="padding:9px; border:1px solid #cbd5e1;">00124</td>
                                    <td style="padding:9px; border:1px solid #cbd5e1;">Siti Rahma</td>
                                    <td style="padding:9px; border:1px solid #cbd5e1;">P</td>
                                    <td style="padding:9px; border:1px solid #cbd5e1;">2009-08-20</td>
                                    <td style="padding:9px; border:1px solid #cbd5e1;">Jelai</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div style="font-size:12px; color:#475569; margin-top:12px; line-height:1.7;">
                        <strong>Catatan pengisian:</strong>
                        <ul style="padding-left:18px; margin-top:5px;">
                            <li>Jenis kelamin diisi dengan <strong>L</strong> untuk laki-laki atau <strong>P</strong> untuk perempuan.</li>
                            <li>Format tanggal lahir menggunakan <strong>YYYY-MM-DD</strong>.</li>
                            <li>NIS harus unik dan tidak boleh sama dengan siswa lain.</li>
                            <li>Jangan mengubah nama kolom pada baris pertama template.</li>
                            <li>Contoh data di atas hanya ilustrasi, silakan ganti dengan data siswa sebenarnya.</li>
                        </ul>
                    </div>
                </div>
                <!-- Fitur Import Excel -->
                <div style="margin-bottom:24px; padding:24px; border:1px solid #d1d5db; border-radius:12px; background:#f8fafc;">

                    <h4 style="font-size:18px; font-weight:700; color:#263b60; margin-bottom:8px;">
                        Import Data Siswa
                    </h4>

                    <p style="font-size:14px; color:#64748b; margin-bottom:20px;">
                        Tambahkan data siswa secara sekaligus menggunakan file Excel.
                        Pastikan format file sesuai dengan template yang disediakan.
                    </p>

                    <!-- Download Template -->
                    <div style="margin-bottom:24px;">
                        <a href="{{ route('guru.kelas.template', $schoolClass->id) }}"
                           style="display:inline-block; background:#263b60; color:white; padding:11px 18px; border-radius:8px; text-decoration:none; font-size:14px; font-weight:600;">
                            Download Template Excel
                        </a>
                    </div>

                    <!-- Form Import -->
                    <form action="{{ route('guru.kelas.import', $schoolClass->id) }}"
                          method="POST"
                          enctype="multipart/form-data">

                        @csrf

                        <div style="margin-bottom:16px;">
                            <label for="file"
                                   style="display:block; font-size:14px; font-weight:600; color:#374151; margin-bottom:10px;">
                                Pilih File Excel
                            </label>

                            <input type="file"
                                   name="file"
                                   id="file"
                                   accept=".xlsx,.xls,.csv"
                                   required
                                   style="display:block; width:100%; padding:12px; border:1px solid #cbd5e1; border-radius:8px; background:white; color:#374151; font-size:14px;">

                            <p style="font-size:12px; color:#64748b; margin-top:8px;">
                                Format XLSX, XLS, atau CSV. Ukuran maksimal 5 MB.
                            </p>
                        </div>

                        <button type="submit"
                                style="display:inline-block; background:#15803d; color:white; padding:12px 22px; border:0; border-radius:8px; font-size:14px; font-weight:600; cursor:pointer;">
                            Import Data Siswa
                        </button>

                    </form>
                </div>
                {{-- Form Tambah Siswa Manual --}}
                <div style="margin-bottom:24px; padding:24px; border:1px solid #d1d5db; border-radius:12px; background:#ffffff;">

                    <h4 style="font-size:18px; font-weight:700; color:#263b60; margin-bottom:8px;">
                        Tambah Siswa Manual
                    </h4>

                    <p style="font-size:14px; color:#64748b; margin-bottom:20px;">
                        Tambahkan data seorang siswa secara langsung ke kelas ini.
                    </p>

                    <form action="{{ route('guru.kelas.student.store', $schoolClass->id) }}"
                        method="POST">
                        @csrf

                        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:16px;">

                            {{-- NIS --}}
                            <div>
                                <label for="nis" style="display:block; font-size:14px; font-weight:600; margin-bottom:7px; color:#374151;">
                                    NIS <span style="color:red;">*</span>
                                </label>
                                <input type="text"
                                    id="nis"
                                    name="nis"
                                    value="{{ old('nis') }}"
                                    required
                                    maxlength="50"
                                    placeholder="Masukkan NIS siswa"
                                    style="width:100%; padding:11px; border:1px solid #cbd5e1; border-radius:8px;">
                            </div>

                            {{-- Nama --}}
                            <div>
                                <label for="name" style="display:block; font-size:14px; font-weight:600; margin-bottom:7px; color:#374151;">
                                    Nama Lengkap <span style="color:red;">*</span>
                                </label>
                                <input type="text"
                                    id="name"
                                    name="name"
                                    value="{{ old('name') }}"
                                    required
                                    maxlength="255"
                                    placeholder="Masukkan nama lengkap"
                                    style="width:100%; padding:11px; border:1px solid #cbd5e1; border-radius:8px;">
                            </div>

                            {{-- Jenis Kelamin --}}
                            <div>
                                <label for="gender" style="display:block; font-size:14px; font-weight:600; margin-bottom:7px; color:#374151;">
                                    Jenis Kelamin <span style="color:red;">*</span>
                                </label>
                                <select id="gender"
                                        name="gender"
                                        required
                                        style="width:100%; padding:11px; border:1px solid #cbd5e1; border-radius:8px; background:white;">
                                    <option value="">Pilih jenis kelamin</option>
                                    <option value="L" {{ old('gender') === 'L' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="P" {{ old('gender') === 'P' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                            </div>

                            {{-- Tanggal Lahir --}}
                            <div>
                                <label for="birth_date" style="display:block; font-size:14px; font-weight:600; margin-bottom:7px; color:#374151;">
                                    Tanggal Lahir
                                </label>
                                <input type="date"
                                    id="birth_date"
                                    name="birth_date"
                                    value="{{ old('birth_date') }}"
                                    style="width:100%; padding:11px; border:1px solid #cbd5e1; border-radius:8px;">
                            </div>

                        </div>

                        {{-- Alamat --}}
                        <div style="margin-top:16px;">
                            <label for="address" style="display:block; font-size:14px; font-weight:600; margin-bottom:7px; color:#374151;">
                                Alamat
                            </label>
                            <textarea id="address"
                                    name="address"
                                    rows="3"
                                    maxlength="1000"
                                    placeholder="Masukkan alamat siswa"
                                    style="width:100%; padding:11px; border:1px solid #cbd5e1; border-radius:8px;">{{ old('address') }}</textarea>
                        </div>

                        <button type="submit"
                                style="display:inline-block; margin-top:18px; background:#263b60; color:white; padding:12px 22px; border:0; border-radius:8px; font-size:14px; font-weight:600; cursor:pointer;">
                            + Tambah Siswa
                        </button>

                    </form>
                </div>
                <!-- Tabel Data Siswa -->
                @if ($students->isEmpty())

                    <div class="text-center py-12">
                        <h4 class="text-lg font-semibold text-gray-700">
                            Belum Ada Siswa
                        </h4>

                        <p class="text-gray-500 mt-2">
                            Belum terdapat siswa yang terdaftar pada kelas ini.
                        </p>
                    </div>

                @else

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-600">

                            <thead class="text-xs text-gray-700 uppercase bg-gray-100">
                                <tr>
                                    <th class="px-4 py-3">No.</th>
                                    <th class="px-4 py-3">NIS</th>
                                    <th class="px-4 py-3">Nama Siswa</th>
                                    <th class="px-4 py-3">Jenis Kelamin</th>
                                    <th class="px-4 py-3">Tanggal Lahir</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($students as $student)
                                    <tr class="border-b hover:bg-gray-50">

                                        <td class="px-4 py-3">
                                            {{ $loop->iteration }}
                                        </td>

                                        <td class="px-4 py-3">
                                            {{ $student->nis }}
                                        </td>

                                        <td class="px-4 py-3 font-medium text-gray-800">
                                            {{ $student->name }}
                                        </td>

                                        <td class="px-4 py-3">
                                            {{ $student->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}
                                        </td>

                                        <td class="px-4 py-3 whitespace-nowrap">
                                            {{ $student->birth_date
                                                ? \Carbon\Carbon::parse($student->birth_date)->format('d-m-Y')
                                                : '-' }}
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
