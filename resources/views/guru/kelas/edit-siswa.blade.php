<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Edit Data Siswa
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Perbarui informasi siswa kelas {{ $schoolClass->class_name }}.
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-xl shadow-sm p-6">

                <div class="mb-6">
                    <h3 class="text-lg font-bold text-gray-800">
                        Form Edit Siswa
                    </h3>
                    <p class="text-sm text-gray-500 mt-1">
                        Lengkapi perubahan data siswa di bawah ini.
                    </p>
                </div>

                @if ($errors->any())
                    <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-lg">
                        <p class="font-semibold mb-2">Periksa kembali data berikut:</p>
                        <ul class="list-disc list-inside text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('guru.kelas.student.update', [$schoolClass->id, $student->id]) }}"
                      method="POST">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        <div>
                            <label for="nis" class="block text-sm font-semibold text-gray-700 mb-2">
                                NIS *
                            </label>
                            <input type="text" id="nis" name="nis"
                                   value="{{ old('nis', $student->nis) }}"
                                   maxlength="50" required
                                   class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <div>
                            <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                                Nama Lengkap *
                            </label>
                            <input type="text" id="name" name="name"
                                   value="{{ old('name', $student->name) }}"
                                   maxlength="255" required
                                   class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <div>
                            <label for="gender" class="block text-sm font-semibold text-gray-700 mb-2">
                                Jenis Kelamin *
                            </label>
                            <select id="gender" name="gender" required
                                    class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                                <option value="">Pilih jenis kelamin</option>
                                <option value="L" {{ old('gender', $student->gender) === 'L' ? 'selected' : '' }}>
                                    Laki-laki
                                </option>
                                <option value="P" {{ old('gender', $student->gender) === 'P' ? 'selected' : '' }}>
                                    Perempuan
                                </option>
                            </select>
                        </div>

                        <div>
                            <label for="birth_date" class="block text-sm font-semibold text-gray-700 mb-2">
                                Tanggal Lahir
                            </label>
                            <input type="date" id="birth_date" name="birth_date"
                                   value="{{ old('birth_date', $student->birth_date ? \Carbon\Carbon::parse($student->birth_date)->format('Y-m-d') : '') }}"
                                   class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                        </div>

                    </div>

                    <div class="mt-5">
                        <label for="address" class="block text-sm font-semibold text-gray-700 mb-2">
                            Alamat
                        </label>
                        <textarea id="address" name="address" rows="3"
                                  maxlength="1000"
                                  class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">{{ old('address', $student->address) }}</textarea>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3 mt-6">
                        <button type="submit"
                                style="background:#263b60; color:white; padding:11px 20px; border-radius:8px; font-weight:600;">
                            Simpan Perubahan
                        </button>

                        <a href="{{ route('guru.kelas.show', $schoolClass->id) }}"
                           style="background:#e5e7eb; color:#374151; padding:11px 20px; border-radius:8px; text-align:center; font-weight:600;">
                            Batal
                        </a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
