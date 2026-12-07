
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tambah Nilai Siswa
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm rounded-lg p-6">

                <h3 class="text-lg font-bold text-gray-800 mb-2">
                    Form Tambah Nilai
                </h3>

                <p class="text-sm text-gray-500 mb-6">
                    Masukkan data nilai siswa dengan lengkap.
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

                <form action="{{ route('guru.grades.store') }}" method="POST" id="gradeForm">
                    @csrf

                    <!-- Nama Siswa / NIS -->
                    <div class="mb-4 relative">

                        <label class="block font-semibold text-gray-700 mb-2">
                            Nama Siswa / NIS
                        </label>

                        <input type="hidden"
                               name="student_id"
                               id="student_id"
                               value="{{ old('student_id') }}">

                        <input type="text"
                               id="student_search"
                               autocomplete="off"
                               class="w-full border-gray-300 rounded-lg shadow-sm"
                               placeholder="Ketik nama atau NIS siswa..."
                               value="{{ old('student_id') ? optional($students->firstWhere('id', old('student_id')))->name : '' }}"
                               required>

                        <div id="student_results"
                             class="hidden absolute z-50 w-full bg-white border border-gray-300 rounded-lg shadow-lg mt-1 max-h-60 overflow-y-auto">

                            @foreach ($students as $student)

                                <button type="button"
                                        class="student-option w-full text-left px-4 py-3 hover:bg-blue-50 border-b"
                                        data-id="{{ $student->id }}"
                                        data-name="{{ $student->name }}"
                                        data-nis="{{ $student->nis }}">

                                    <span class="font-semibold text-gray-800">
                                        {{ $student->name }}
                                    </span>

                                    <span class="text-sm text-gray-500 block">
                                        NIS: {{ $student->nis }}
                                        | Kelas:
                                        {{ $student->schoolClass->class_name ?? 'Tanpa Kelas' }}
                                    </span>

                                </button>

                            @endforeach

                        </div>

                        <p id="student_message" class="text-sm text-gray-500 mt-2">
                            Ketik nama atau NIS, kemudian pilih siswa dari hasil pencarian.
                        </p>

                    </div>

                    <!-- Mata Pelajaran -->
                    <div class="mb-4">

                        <label class="block font-semibold text-gray-700 mb-2">
                            Mata Pelajaran
                        </label>

                        <select name="subject_id"
                                class="w-full border-gray-300 rounded-lg shadow-sm"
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

                        <label class="block font-semibold text-gray-700 mb-2">
                            Nilai Siswa
                        </label>

                        <input type="number"
                               name="score"
                               min="0"
                               max="100"
                               step="0.01"
                               value="{{ old('score') }}"
                               class="w-full border-gray-300 rounded-lg shadow-sm"
                               placeholder="Masukkan nilai 0 - 100"
                               required>

                    </div>

                    <!-- Semester -->
                    <div class="mb-4">

                        <label class="block font-semibold text-gray-700 mb-2">
                            Semester
                        </label>

                        <select name="semester"
                                class="w-full border-gray-300 rounded-lg shadow-sm"
                                required>

                            <option value="">-- Pilih Semester --</option>

                            <option value="Ganjil"
                                {{ old('semester') == 'Ganjil' ? 'selected' : '' }}>
                                Ganjil
                            </option>

                            <option value="Genap"
                                {{ old('semester') == 'Genap' ? 'selected' : '' }}>
                                Genap
                            </option>

                        </select>

                    </div>

                    <!-- Tahun Ajaran -->
                    <div class="mb-4">

                        <label class="block font-semibold text-gray-700 mb-2">
                            Tahun Ajaran
                        </label>

                        <input type="text"
                               name="academic_year"
                               value="{{ old('academic_year') }}"
                               class="w-full border-gray-300 rounded-lg shadow-sm"
                               placeholder="Contoh: 2026/2027"
                               required>

                    </div>

                    <!-- Keterangan -->
                    <div class="mb-6">

                        <label class="block font-semibold text-gray-700 mb-2">
                            Keterangan
                        </label>

                        <textarea name="description"
                                  rows="4"
                                  class="w-full border-gray-300 rounded-lg shadow-sm"
                                  placeholder="Masukkan keterangan tambahan (opsional)">{{ old('description') }}</textarea>

                    </div>

                    <!-- Tombol -->
                    <div class="flex justify-end gap-3">

                        <a href="{{ route('guru.grades.index') }}"
                           class="px-5 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg">
                            Kembali
                        </a>

                        <button type="submit"
                                class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg">
                            Simpan Nilai
                        </button>

                    </div>

                </form>

            </div>
        </div>
    </div>

    <!-- JavaScript Pencarian Siswa -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const searchInput = document.getElementById('student_search');
            const studentId = document.getElementById('student_id');
            const results = document.getElementById('student_results');
            const message = document.getElementById('student_message');
            const options = document.querySelectorAll('.student-option');
            const gradeForm = document.getElementById('gradeForm');

            // Pencarian berdasarkan nama atau NIS
            searchInput.addEventListener('input', function () {

                const keyword = this.value.toLowerCase().trim();

                // Hapus pilihan sebelumnya jika teks diubah
                studentId.value = '';

                if (keyword === '') {
                    results.classList.add('hidden');
                    message.textContent =
                        'Ketik nama atau NIS, kemudian pilih siswa dari hasil pencarian.';
                    return;
                }

                results.classList.remove('hidden');

                let found = 0;

                options.forEach(function (option) {

                    const name = option.dataset.name.toLowerCase();
                    const nis = option.dataset.nis.toLowerCase();

                    if (name.includes(keyword) || nis.includes(keyword)) {

                        option.classList.remove('hidden');
                        found++;

                    } else {

                        option.classList.add('hidden');

                    }

                });

                if (found === 0) {

                    message.textContent = 'Siswa tidak ditemukan.';

                } else {

                    message.textContent = 'Silakan pilih siswa yang sesuai.';

                }

            });

            // Memilih siswa dari hasil pencarian
            options.forEach(function (option) {

                option.addEventListener('click', function () {

                    studentId.value = this.dataset.id;

                    searchInput.value =
                        this.dataset.name + ' - NIS: ' + this.dataset.nis;

                    results.classList.add('hidden');

                    message.textContent = 'Siswa berhasil dipilih.';

                });

            });

            // Menutup hasil pencarian jika klik di luar
            document.addEventListener('click', function (event) {

                if (!searchInput.contains(event.target) &&
                    !results.contains(event.target)) {

                    results.classList.add('hidden');

                }

            });

            // Pastikan guru memilih siswa dari hasil pencarian
            gradeForm.addEventListener('submit', function (event) {

                if (!studentId.value) {

                    event.preventDefault();

                    message.textContent =
                        'Silakan pilih siswa dari hasil pencarian terlebih dahulu.';

                    message.classList.add('text-red-600');

                    searchInput.focus();

                }

            });

        });
    </script>

</x-app-layout>
