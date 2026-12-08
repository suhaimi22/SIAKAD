@php
    $gradeComponent = $component;
@endphp

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detail Penilaian Siswa
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm rounded-lg p-6">

                {{-- Informasi Komponen --}}
                <div class="flex flex-col md:flex-row md:justify-between md:items-start gap-4 mb-6">
                    <div>
                        <h3 class="text-xl font-bold text-gray-800">
                            {{ $gradeComponent->name }}
                        </h3>

                        <p class="text-sm text-gray-500 mt-1">
                            {{ $gradeComponent->subject->name }}
                            ·
                            {{ $gradeComponent->schoolClass->class_name }}
                        </p>
                    </div>

                    <a href="{{ route('guru.grades.recap', $gradeComponent->id) }}"
                        class="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg text-center">
                        ← Kembali ke Rekap Nilai
                    </a>
                </div>

                {{-- Informasi Tambahan --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">

                    <div class="bg-gray-50 rounded-lg p-4">
                        <p class="text-sm text-gray-500">Jenis Penilaian</p>
                        <p class="font-semibold text-gray-800 mt-1">
                            {{ strtoupper($gradeComponent->type) }}
                        </p>
                    </div>

                    <div class="bg-gray-50 rounded-lg p-4">
                        <p class="text-sm text-gray-500 mb-2">
                            Bobot Penilaian
                        </p>

                        @if (!$finalized)

                            <form
                                action="{{ route('guru.grades.weight.update', $gradeComponent->id) }}"
                                method="POST"
                            >
                                @csrf
                                @method('PUT')

                                <div class="flex items-center gap-2">
                                    <div class="relative flex-1">
                                        <input
                                            type="number"
                                            name="weight"
                                            value="{{ old('weight', $gradeComponent->weight) }}"
                                            min="0"
                                            max="100"
                                            step="0.01"
                                            required
                                            class="w-full border-gray-300 rounded-lg shadow-sm pr-8 font-semibold text-gray-800"
                                        >

                                        <span class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500">
                                            %
                                        </span>
                                    </div>

                                    <button
                                        type="submit"
                                        class="px-3 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg transition"
                                    >
                                        Simpan
                                    </button>
                                </div>
                            </form>

                        @else

                            <p class="font-semibold text-gray-800 mt-1">
                                {{ number_format($gradeComponent->weight, 2, ',', '.') }}%
                            </p>

                            <p class="text-xs text-gray-500 mt-2">
                                Bobot terkunci setelah finalisasi.
                            </p>

                        @endif
                    </div>

                    <div class="bg-gray-50 rounded-lg p-4">
                        <p class="text-sm text-gray-500">Semester</p>
                        <p class="font-semibold text-gray-800 mt-1">
                            {{ $gradeComponent->semester }}
                        </p>
                    </div>

                    <div class="bg-gray-50 rounded-lg p-4">
                        <p class="text-sm text-gray-500">Tahun Ajaran</p>
                        <p class="font-semibold text-gray-800 mt-1">
                            {{ $gradeComponent->academic_year }}
                        </p>
                    </div>

                </div>

                {{-- Notifikasi --}}
                @if (session('success'))
                    <div class="bg-green-100 text-green-700 p-3 rounded-lg mb-5">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-5">
                        <p class="font-semibold mb-2">
                            Terdapat kesalahan:
                        </p>

                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Status Finalisasi --}}
                @if ($finalized)
                    <div class="bg-yellow-100 text-yellow-800 p-4 rounded-lg mb-5">
                        Nilai kelompok ini sudah difinalisasi.
                        Pengubahan nilai dan status tidak tersedia.
                    </div>
                @else
                    <div class="bg-blue-50 text-blue-800 p-4 rounded-lg mb-5">
                        Masukkan nilai dan status pengerjaan setiap siswa.
                        Keterangan penilaian akan diperbarui secara otomatis.
                    </div>
                @endif

                {{-- Form Nilai --}}
                <form action="{{ route('guru.grades.details.update', $gradeComponent->id) }}"
                      method="POST">

                    @csrf
                    @method('PUT')

                    <div class="overflow-x-auto">
                        <table class="w-full border-collapse">

                            <thead>
                                <tr class="bg-gray-100 text-gray-700">
                                    <th class="border p-3 text-left">No.</th>
                                    <th class="border p-3 text-left">NIS</th>
                                    <th class="border p-3 text-left">Nama Siswa</th>
                                    <th class="border p-3 text-left">Nilai</th>
                                    <th class="border p-3 text-left">Status Pengerjaan</th>
                                    <th class="border p-3 text-left">Keterangan</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($students as $student)

                                    @php
                                        $detail = $detailsByStudent->get($student->id);

                                        // Status pending ditampilkan sebagai Selesai,
                                        // karena siswa sudah mengerjakan tetapi belum dinilai.
                                        $status = old(
                                            "grades.{$student->id}.status",
                                            ($detail && $detail->status === 'not_submitted')
                                                ? 'not_submitted'
                                                : 'completed'
                                        );

                                        $score = old(
                                            "grades.{$student->id}.score",
                                            $detail?->score ?? ''
                                        );

                                        // Tentukan keterangan berdasarkan status dan nilai.
                                        if ($status === 'not_submitted') {
                                            $description = 'Belum Mengerjakan';
                                            $descriptionClass = 'bg-red-100 text-red-700';
                                        } elseif ($score !== '' && $score !== null) {
                                            $description = 'Sudah Dinilai';
                                            $descriptionClass = 'bg-green-100 text-green-700';
                                        } else {
                                            $description = 'Belum Dinilai';
                                            $descriptionClass = 'bg-yellow-200 text-yellow-900';
                                        }
                                    @endphp

                                    <tr class="hover:bg-gray-50">

                                        {{-- Nomor --}}
                                        <td class="border p-3">
                                            {{ $loop->iteration }}
                                        </td>

                                        {{-- NIS --}}
                                        <td class="border p-3">
                                            {{ $student->nis }}
                                        </td>

                                        {{-- Nama Siswa --}}
                                        <td class="border p-3 font-medium text-gray-800">
                                            {{ $student->name }}
                                        </td>

                                        {{-- Nilai --}}
                                        <td class="border p-3">
                                            <input
                                                type="number"
                                                name="grades[{{ $student->id }}][score]"
                                                min="0"
                                                max="100"
                                                step="0.01"
                                                value="{{ $score }}"
                                                class="grade-score w-28 border-gray-300 rounded-lg shadow-sm"
                                                placeholder="0-100"
                                                {{ $finalized ? 'disabled' : '' }}
                                            >
                                        </td>

                                        {{-- Status Pengerjaan --}}
                                        <td class="border p-3">
                                            <select
                                                name="grades[{{ $student->id }}][status]"
                                                class="grade-status w-full min-w-44 border-gray-300 rounded-lg shadow-sm"
                                                {{ $finalized ? 'disabled' : '' }}
                                            >
                                                <option value="completed"
                                                    {{ $status === 'completed' ? 'selected' : '' }}>
                                                    Selesai
                                                </option>

                                                <option value="not_submitted"
                                                    {{ $status === 'not_submitted' ? 'selected' : '' }}>
                                                    Belum Mengerjakan
                                                </option>
                                            </select>
                                        </td>

                                        {{-- Keterangan --}}
                                        <td class="border p-3">
                                            <span class="grade-description inline-block px-3 py-1 rounded-full text-xs font-semibold {{ $descriptionClass }}">
                                                {{ $description }}
                                            </span>
                                        </td>

                                    </tr>

                                @empty
                                    <tr>
                                        <td colspan="6"
                                            class="border p-6 text-center text-gray-500">
                                            Belum ada siswa dalam kelas ini.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>

                        </table>
                    </div>

                    {{-- Tombol Simpan --}}
                    @if (!$finalized && $students->isNotEmpty())
                        <div class="flex justify-end mt-6">
                            <button
                                type="submit"
                                class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg">
                                Simpan Perubahan
                            </button>
                        </div>
                    @endif

                </form>

            </div>
        </div>
    </div>

    {{-- Pembaruan Keterangan Otomatis --}}
    @if (!$finalized)
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const rows = document.querySelectorAll('tbody tr');

                rows.forEach(function (row) {
                    const statusSelect = row.querySelector('.grade-status');
                    const scoreInput = row.querySelector('.grade-score');
                    const description = row.querySelector('.grade-description');

                    if (!statusSelect || !scoreInput || !description) {
                        return;
                    }

                    function updateDescription() {
                        const status = statusSelect.value;
                        const score = scoreInput.value.trim();

                        if (status === 'not_submitted') {
                            description.textContent = 'Belum Mengerjakan';
                            description.style.backgroundColor = '#fee2e2';
                            description.style.color = '#b91c1c';

                        } else if (score !== '') {
                            description.textContent = 'Sudah Dinilai';
                            description.style.backgroundColor = '#dcfce7';
                            description.style.color = '#166534';

                        } else {
                            description.textContent = 'Belum Dinilai';
                            description.style.backgroundColor = '#fef08a';
                            description.style.color = '#854d0e';
                        }
                    }

                    statusSelect.addEventListener('change', updateDescription);
                    scoreInput.addEventListener('input', updateDescription);

                    // Perbarui keterangan saat halaman pertama kali dibuka.
                    updateDescription();
                });
            });
        </script>
    @endif

</x-app-layout>
