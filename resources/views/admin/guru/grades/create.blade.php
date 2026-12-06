
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tambah Nilai Siswa
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm rounded-lg p-6">

                <h3 class="text-lg font-bold text-gray-800 mb-6">
                    Formulir Input Nilai
                </h3>

                @if ($errors->any())
                    <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-5">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('guru.grades.store') }}" method="POST">
                    @csrf

                    <!-- Pilih Siswa -->
                    <div class="mb-4">
                        <label class="block font-medium text-gray-700 mb-2">
                            Nama Siswa
                        </label>

                        <select name="student_id"
                                class="w-full border-gray-300 rounded-lg"
                                required>
                            <option value="">-- Pilih Siswa --</option>

                            @foreach ($students as $student)
                                <option value="{{ $student->id }}"
                                    {{ old('student_id') == $student->id ? 'selected' : '' }}>
                                    {{ $student->name }}
                                    ({{ $student->schoolClass->class_name ?? 'Tanpa Kelas' }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Pilih Mata Pelajaran -->
                    <div class="mb-4">
                        <label class="block font-medium text-gray-700 mb-2">
                            Mata Pelajaran
                        </label>

                        <select name="subject_id"
                                class="w-full border-gray-300 rounded-lg"
                                required>
                            <option value="">-- Pilih Mata Pelajaran --</option>

                            @foreach ($subjects as $subject)
                                <option value="{{ $subject->id }}"
                                    {{ old('subject_id') == $subject->id ? 'selected' : '' }}>
                                    {{ $subject->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Nilai -->
                    <div class="mb-4">
                        <label class="block font-medium text-gray-700 mb-2">
                            Nilai Siswa (0–100)
                        </label>

                        <input type="number"
                               name="score"
                               min="0"
                               max="100"
                               step="0.01"
                               value="{{ old('score') }}"
                               class="w-full border-gray-300 rounded-lg"
                               placeholder="Contoh: 85"
                               required>
                    </div>

                    <!-- Semester -->
                    <div class="mb-4">
                        <label class="block font-medium text-gray-700 mb-2">
                            Semester
                        </label>

                        <select name="semester"
                                class="w-full border-gray-300 rounded-lg"
                                required>
                            <option value="">-- Pilih Semester --</option>
                            <option value="Ganjil" {{ old('semester') == 'Ganjil' ? 'selected' : '' }}>
                                Ganjil
                            </option>
                            <option value="Genap" {{ old('semester') == 'Genap' ? 'selected' : '' }}>
                                Genap
                            </option>
                        </select>
                    </div>

                    <!-- Tahun Ajaran -->
                    <div class="mb-4">
                        <label class="block font-medium text-gray-700 mb-2">
                            Tahun Ajaran
                        </label>

                        <input type="text"
                               name="academic_year"
                               value="{{ old('academic_year') }}"
                               class="w-full border-gray-300 rounded-lg"
                               placeholder="Contoh: 2026/2027"
                               required>
                    </div>

                    <!-- Keterangan -->
                    <div class="mb-6">
                        <label class="block font-medium text-gray-700 mb-2">
                            Keterangan (Opsional)
                        </label>

                        <textarea name="description"
                                  rows="3"
                                  class="w-full border-gray-300 rounded-lg"
                                  placeholder="Tambahkan keterangan nilai...">{{ old('description') }}</textarea>
                    </div>

                    <!-- Tombol -->
                    <div class="flex justify-end gap-3">
                        <a href="{{ route('guru.grades.index') }}"
                           class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-5 py-2 rounded-lg">
                            Kembali
                        </a>

                        <button type="submit"
                                class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg">
                            Simpan Nilai
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>
