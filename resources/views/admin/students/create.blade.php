
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tambah Data Murid
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white p-6 shadow-sm rounded-lg" style="margin-top: 32px;">

                <h3 class="text-lg font-bold mb-8">
                    Formulir Data Murid
                </h3>

                @if ($errors->any())
                    <div class="mb-6 p-4 bg-red-100 text-red-700 rounded">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.students.store') }}" method="POST">
                    @csrf

                    <div class="mb-5">
                        <label class="block font-semibold mb-2">NIS</label>
                        <input type="text" name="nis"
                            value="{{ old('nis') }}"
                            class="w-full border-gray-300 rounded-md"
                            placeholder="Masukkan NIS murid" required>
                    </div>

                    <div class="mb-5" style="margin-top: 15px">
                        <label class="block font-semibold mb-2">Nama Lengkap</label>
                        <input type="text" name="name"
                            value="{{ old('name') }}"
                            class="w-full border-gray-300 rounded-md"
                            placeholder="Masukkan nama lengkap murid" required>
                    </div>

                    <div class="mb-5" style="margin-top: 15px">
                        <label class="block font-semibold mb-2">Jenis Kelamin</label>
                        <select name="gender"
                            class="w-full border-gray-300 rounded-md" required>
                            <option value="">Pilih Jenis Kelamin</option>
                            <option value="L" {{ old('gender') == 'L' ? 'selected' : '' }}>
                                Laki-laki
                            </option>
                            <option value="P" {{ old('gender') == 'P' ? 'selected' : '' }}>
                                Perempuan
                            </option>
                        </select>
                    </div>

                    <div class="mb-5" style="margin-top: 15px">
                        <label class="block font-semibold mb-2">Tanggal Lahir</label>
                        <input type="date" name="birth_date"
                            value="{{ old('birth_date') }}"
                            class="w-full border-gray-300 rounded-md">
                    </div>

                    <div class="mb-5" style="margin-top: 15px">
                        <label class="block font-semibold mb-2">Alamat</label>
                        <textarea name="address" rows="3"
                            class="w-full border-gray-300 rounded-md"
                            placeholder="Masukkan alamat murid">{{ old('address') }}</textarea>
                    </div>

                    <div class="mb-8" style="margin-top: 15px">
                        <label class="block font-semibold mb-2">Kelas</label>
                        <select name="class_id"
                            class="w-full border-gray-300 rounded-md" required>
                            <option value="">Pilih Kelas</option>

                            @foreach ($classes as $class)
                                <option value="{{ $class->id }}"
                                    {{ old('class_id') == $class->id ? 'selected' : '' }}>
                                    {{ $class->class_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="status" class="form-label">Status Siswa</label>

                        <select name="status" id="status" class="form-control" required>
                            <option value="aktif" {{ old('status', 'aktif') == 'aktif' ? 'selected' : '' }}>
                                Aktif
                            </option>
                            <option value="berhenti" {{ old('status') == 'berhenti' ? 'selected' : '' }}>
                                Berhenti
                            </option>
                            <option value="alumni" {{ old('status') == 'alumni' ? 'selected' : '' }}>
                                Alumni
                            </option>
                        </select>

                        @error('status')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="flex gap-3">
                        <button type="submit"
                            style="background-color:#2563eb; color:white; padding:10px 18px; border-radius:8px; font-weight:bold;">
                            Simpan Data
                        </button>

                        <a href="{{ route('admin.students.index') }}"
                            style="background-color:#6b7280; color:white; padding:10px 18px; border-radius:8px; text-decoration:none; font-weight:bold;">
                            Kembali
                        </a>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>
