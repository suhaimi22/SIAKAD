@php
    $referenceComponent = $components->first();

    $allComplete = $recapRows->isNotEmpty()
        && $recapRows->every(function ($row) {
            return $row->is_complete
                && $row->temporary_score !== null;
        });

    $canFinalize = !$finalized
        && $allComplete
        && $components->contains('type', 'uts')
        && $components->contains('type', 'uas');
@endphp

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Rekap Nilai Penilaian
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Informasi Kelompok Penilaian --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">

                <div class="flex flex-col md:flex-row md:justify-between md:items-start gap-4">

                    <div>
                        <h3 class="text-xl font-bold text-gray-800">
                            {{ $referenceComponent->subject->name }}
                        </h3>

                        <p class="text-sm text-gray-500 mt-1">
                            {{ $referenceComponent->schoolClass->class_name }}
                            ·
                            Semester {{ $referenceComponent->semester }}
                            ·
                            Tahun Ajaran {{ $referenceComponent->academic_year }}
                        </p>
                    </div>

                    <a href="{{ route('guru.grades.classes', $referenceComponent->subject_id) }}"
                       class="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg text-sm text-center">
                        Kembali
                    </a>

                </div>

            </div>

            {{-- Notifikasi --}}
            @if (session('success'))
                <div class="bg-green-100 text-green-700 p-4 rounded-lg mb-5">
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
                <div class="bg-yellow-100 text-yellow-800 p-4 rounded-lg mb-6">
                    Nilai kelompok ini sudah difinalisasi.
                    Pengubahan nilai dan komponen penilaian tidak tersedia.
                </div>
            @else
                <div class="bg-blue-50 text-blue-800 p-4 rounded-lg mb-6">
                    Kelola komponen penilaian dan periksa rekap nilai sementara
                    seluruh siswa sebelum melakukan finalisasi.
                </div>
            @endif

            {{-- Komponen Penilaian --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">

                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3 mb-5">

                    <div>
                        <h3 class="text-lg font-bold text-gray-800">
                            Komponen Penilaian
                        </h3>

                        <p class="text-sm text-gray-500 mt-1">
                            Pilih komponen untuk melihat dan mengelola nilai siswa.
                        </p>
                    </div>

                    @if (!$finalized)
                        <a href="{{ route('guru.grades.create', [
                            'class_id' => $referenceComponent->class_id,
                            'subject_id' => $referenceComponent->subject_id,
                            'semester' => $referenceComponent->semester,
                            'academic_year' => $referenceComponent->academic_year,
                            'type' => 'tugas'
                        ]) }}"
                           class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-semibold text-center transition">
                            + Tambah Tugas
                        </a>
                    @endif

                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">

                    @forelse ($components as $component)

                        @php
                            $componentDetails = $component->details->keyBy('student_id');

                            $componentComplete = $students->isNotEmpty()
                                && $students->every(function ($student) use ($componentDetails) {
                                    $detail = $componentDetails->get($student->id);

                                    if (!$detail) {
                                        return false;
                                    }

                                    if ($detail->status === 'pending') {
                                        return false;
                                    }

                                    if (
                                        $detail->status === 'completed'
                                        && $detail->score === null
                                    ) {
                                        return false;
                                    }

                                    return true;
                                });
                        @endphp

                        <div class="border border-gray-200 rounded-xl p-5 hover:border-blue-300 hover:shadow-sm transition">

                            {{-- Nama dan Jenis Komponen --}}
                            <a href="{{ route('guru.grades.show', $component->id) }}"
                               class="block">

                                <div class="flex justify-between items-start gap-3">

                                    <div>
                                        <h4 class="font-bold text-gray-800">
                                            {{ $component->name }}
                                        </h4>

                                        <p class="text-xs text-gray-500 mt-1">
                                            {{ strtoupper($component->type) }}
                                        </p>
                                    </div>

                                    @if ($component->type === 'uts')
                                        <span class="px-2 py-1 bg-purple-100 text-purple-700 rounded-md text-xs font-semibold">
                                            UTS
                                        </span>
                                    @elseif ($component->type === 'uas')
                                        <span class="px-2 py-1 bg-indigo-100 text-indigo-700 rounded-md text-xs font-semibold">
                                            UAS
                                        </span>
                                    @else
                                        <span class="px-2 py-1 bg-blue-100 text-blue-700 rounded-md text-xs font-semibold">
                                            Tugas
                                        </span>
                                    @endif

                                </div>

                                {{-- Bobot --}}
                                <div class="mt-4">
                                    <p class="text-xs text-gray-500">
                                        Bobot Penilaian
                                    </p>

                                    <p class="text-lg font-bold text-gray-800 mt-1">
                                        {{ number_format($component->weight, 2, ',', '.') }}%
                                    </p>
                                </div>

                                {{-- Status Pengisian --}}
                                <div class="mt-3">

                                    @if ($componentComplete)
                                        <span class="inline-block px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-semibold">
                                            Nilai Seluruh Siswa Telah Diperiksa
                                        </span>
                                    @else
                                        <span class="inline-block px-3 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs font-semibold">
                                            Penilaian Belum Lengkap
                                        </span>
                                    @endif

                                </div>

                                <p class="text-xs text-blue-600 font-semibold mt-4">
                                    Lihat Detail Penilaian →
                                </p>

                            </a>

                            {{-- Hapus Tugas --}}
                            @if ($component->type === 'tugas' && !$finalized)

                                <div class="border-t border-gray-200 mt-4 pt-3">

                                    <form
                                        action="{{ route('guru.grades.destroy', $component->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus tugas ini? Seluruh nilai siswa pada tugas ini juga akan dihapus.');"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="text-xs font-semibold text-red-600 hover:text-red-800 transition"
                                        >
                                            Hapus Tugas
                                        </button>

                                    </form>

                                </div>

                            @endif

                        </div>

                    @empty

                        <div class="col-span-full text-center py-8 text-gray-500">
                            Belum ada komponen penilaian.
                        </div>

                    @endforelse

                </div>

            </div>

            {{-- Rekap Nilai Sementara --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">

                <div class="p-6 border-b border-gray-200">

                    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">

                        <div>
                            <h3 class="text-lg font-bold text-gray-800">
                                Rekap Nilai Sementara
                            </h3>

                            <p class="text-sm text-gray-500 mt-1">
                                Rekap nilai sementara seluruh siswa pada kelompok penilaian ini.
                            </p>
                        </div>

                        {{-- Tombol Export Excel --}}
                        <a href="{{ route('guru.grades.export', $referenceComponent->id) }}"
                            style="display: inline-flex; align-items: center; justify-content: center;
                                    gap: 8px; padding: 10px 16px; background-color: #16a34a;
                                    color: #ffffff !important; text-decoration: none;
                                    border-radius: 8px; font-size: 14px; font-weight: 600;
                                    min-width: 140px;">

                                <span style="color: #ffffff !important;">↓</span>
                                <span style="color: #ffffff !important;">Export Excel</span>
                        </a>

                    </div>

                </div>

                {{-- Tabel Rekap --}}
                <div class="overflow-x-auto">

                    <table class="min-w-full divide-y divide-gray-200">

                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase">
                                    No.
                                </th>

                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">
                                    Nama Siswa
                                </th>

                                <th class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase">
                                    Rekap Nilai Sementara
                                </th>
                            </tr>
                        </thead>

                        <tbody class="bg-white divide-y divide-gray-200">

                            @forelse ($recapRows as $index => $row)

                                <tr class="hover:bg-gray-50">

                                    <td class="px-6 py-4 text-center text-sm text-gray-600">
                                        {{ $index + 1 }}
                                    </td>

                                    <td class="px-6 py-4 text-sm font-medium text-gray-800">
                                        {{ $row->student->name }}
                                    </td>

                                    <td class="px-6 py-4 text-center text-sm font-semibold text-gray-800">

                                        @if ($row->temporary_score !== null)
                                            {{ number_format($row->temporary_score, 2, ',', '.') }}
                                        @else
                                            <span class="text-gray-400 font-normal">
                                                Belum tersedia
                                            </span>
                                        @endif

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="3" class="px-6 py-8 text-center text-sm text-gray-500">
                                        Belum ada data siswa.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

            {{-- Informasi Perhitungan --}}
            <div class="bg-blue-50 border border-blue-100 rounded-lg p-4 mt-5">

                <p class="text-sm text-blue-800">
                    <strong>Catatan:</strong>
                    Nilai sementara dihitung berdasarkan bobot seluruh komponen
                    penilaian. Siswa dengan status Tidak Mengerjakan memperoleh
                    nilai 0, tetapi bobot komponennya tetap diperhitungkan.
                    Siswa yang belum diperiksa belum memperoleh rekap nilai sementara.
                </p>

            </div>

            {{-- Tombol Finalisasi --}}
            <div class="flex flex-col sm:flex-row justify-between items-center gap-3 mt-6">

                <a href="{{ route('guru.grades.classes', $referenceComponent->subject_id) }}"
                   class="px-5 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg text-sm font-semibold transition">
                    Kembali ke Daftar Kelas
                </a>

                @if (!$finalized)

                    <form
                        action="{{ route('guru.grades.finalize', $referenceComponent->id) }}"
                        method="POST"
                        onsubmit="return confirm('Apakah Anda yakin ingin memfinalisasi seluruh nilai pada kelompok penilaian ini? Nilai yang sudah difinalisasi tidak dapat diubah oleh guru.');"
                    >
                        @csrf

                        <button
                            type="submit"
                            {{ !$canFinalize ? 'disabled' : '' }}
                            class="px-5 py-2 rounded-lg text-sm font-semibold transition
                                {{ $canFinalize
                                    ? 'bg-green-600 hover:bg-green-700 text-white'
                                    : 'bg-gray-300 text-gray-500 cursor-not-allowed' }}"
                        >
                            Finalisasi Nilai
                        </button>

                    </form>

                @else

                    <span class="px-5 py-2 bg-green-100 text-green-700 rounded-lg text-sm font-semibold">
                        Nilai Telah Difinalisasi
                    </span>

                @endif

            </div>

            @if (!$finalized && !$canFinalize)
                <p class="text-sm text-gray-500 text-right mt-3">
                    Finalisasi belum tersedia. Pastikan seluruh siswa sudah diperiksa
                    serta komponen UTS dan UAS sudah tersedia.
                </p>
            @endif

        </div>
    </div>

</x-app-layout>
