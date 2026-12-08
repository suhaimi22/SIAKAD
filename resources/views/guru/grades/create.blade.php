<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tambah Komponen Penilaian
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm rounded-lg p-6">

                <h3 class="text-lg font-bold text-gray-800 mb-2">
                    Form Komponen Penilaian
                </h3>

                <p class="text-sm text-gray-500 mb-6">
                    Buat komponen penilaian untuk kelas dan mata pelajaran yang Anda ajar.
                </p>

                @if ($errors->any())
                    <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-5">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if ($assignments->isEmpty())
                    <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 p-4 rounded-lg">
                        Belum ada jadwal mengajar yang terhubung dengan akun Anda.
                        Silakan hubungi admin untuk memeriksa data jadwal.
                    </div>
                @else
                    <form action="{{ route('guru.grades.store') }}" method="POST">
                        @csrf

                        <input type="hidden" name="class_id" id="class_id">
                        <input type="hidden" name="subject_id" id="subject_id">

                        <!-- Kelas dan Mata Pelajaran -->
                        <div class="mb-5">
                            <label class="block font-semibold text-gray-700 mb-2">
                                Kelas dan Mata Pelajaran
                            </label>

                            <select id="assignment"
                                    class="w-full border-gray-300 rounded-lg shadow-sm"
                                    required>
                                <option value="">-- Pilih Kelas dan Mata Pelajaran --</option>

                                @foreach ($assignments as $assignment)
                                    <option
                                        value="{{ $assignment->class_id }}|{{ $assignment->subject_id }}"
                                        data-class="{{ $assignment->class_id }}"
                                        data-subject="{{ $assignment->subject_id }}"
                                        {{ (old('class_id', $selectedClass ?? '') == $assignment->class_id
                                            && old('subject_id', $selectedSubject ?? '') == $assignment->subject_id) ? 'selected' : '' }}
                                    >
                                        {{ $assignment->schoolClass->class_name }}
                                        — {{ $assignment->subject->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Nama Komponen -->
                        <div class="mb-5">
                            <label class="block font-semibold text-gray-700 mb-2">
                                Nama Komponen
                            </label>

                            <input type="text"
                                   name="name"
                                   value="{{ old('name') }}"
                                   class="w-full border-gray-300 rounded-lg shadow-sm"
                                   placeholder="Contoh: Tugas 1 - Hukum Newton"
                                   maxlength="255"
                                   required>
                        </div>

                        <!-- Jenis Komponen -->
                        <div class="mb-5">
                            <label class="block font-semibold text-gray-700 mb-2">
                                Jenis Komponen
                            </label>

                            <select name="type" id="type" required>
                                <option value="tugas" {{ old('type', $selectedType ?? 'tugas') == 'tugas' ? 'selected' : '' }}>
                                    Tugas
                                </option>
                                <option value="uts" {{ old('type', $selectedType ?? '') == 'uts' ? 'selected' : '' }}>
                                    UTS
                                </option>
                                <option value="uas" {{ old('type', $selectedType ?? '') == 'uas' ? 'selected' : '' }}>
                                    UAS
                                </option>
                            </select>

                            <p class="text-xs text-gray-500 mt-2">
                                UTS dan UAS wajib tersedia dalam setiap kelompok penilaian.
                            </p>
                        </div>

                        <!-- Bobot -->
                        <div class="mb-5">
                            <label class="block font-semibold text-gray-700 mb-2">
                                Bobot Penilaian (%)
                            </label>

                            <input type="number"
                                   name="weight"
                                   value="{{ old('weight') }}"
                                   min="0"
                                   max="100"
                                   step="0.01"
                                   class="w-full border-gray-300 rounded-lg shadow-sm"
                                   placeholder="Contoh: 20"
                                   required>

                            <p class="text-xs text-gray-500 mt-2">
                                Bobot ditentukan oleh guru. Total bobot akan digunakan dalam perhitungan nilai akhir.
                            </p>
                        </div>

                        <!-- Semester -->
                        <div class="mb-5">
                            <label class="block font-semibold text-gray-700 mb-2">
                                Semester
                            </label>

                            <select
                                name="semester"
                                id="semester"
                                class="w-full border-gray-300 rounded-lg shadow-sm"
                                required
                            >
                                <option value="">-- Pilih Semester --</option>

                                <option value="Ganjil"
                                    {{ old('semester', $selectedSemester ?? '') == 'Ganjil' ? 'selected' : '' }}>
                                    Ganjil
                                </option>

                                <option value="Genap"
                                    {{ old('semester', $selectedSemester ?? '') == 'Genap' ? 'selected' : '' }}>
                                    Genap
                                </option>
                            </select>
                        </div>

                        <!-- Tahun Ajaran -->
                        <div class="mb-6">
                            <label class="block font-semibold text-gray-700 mb-2">
                                Tahun Ajaran
                            </label>

                            <input
                                type="text"
                                name="academic_year"
                                value="{{ old('academic_year', $selectedAcademicYear ?? '') }}"
                                placeholder="Contoh: 2026/2027"
                                required
                            >

                            <p class="text-xs text-gray-500 mt-2">
                                Gunakan format tahun awal/tahun akhir, misalnya 2026/2027.
                            </p>
                        </div>

                        <!-- Tombol -->
                        <div class="flex justify-end gap-3">
                            <a href="{{ route('guru.grades.index') }}"
                               class="px-5 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg">
                                Kembali
                            </a>

                            <button type="submit"
                                    class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg">
                                Simpan Komponen
                            </button>
                        </div>
                    </form>
                @endif

            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const assignment = document.getElementById('assignment');
            const classInput = document.getElementById('class_id');
            const subjectInput = document.getElementById('subject_id');

            if (!assignment || !classInput || !subjectInput) {
                return;
            }

            function updateAssignment() {
                const selected = assignment.options[assignment.selectedIndex];

                classInput.value = selected.dataset.class || '';
                subjectInput.value = selected.dataset.subject || '';
            }

            assignment.addEventListener('change', updateAssignment);

            updateAssignment();
        });
    </script>
</x-app-layout>
