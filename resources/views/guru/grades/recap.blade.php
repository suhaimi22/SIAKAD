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
        <h2 class="text-xl font-bold text-gray-800">
            Rekap Nilai Penilaian
        </h2>
    </x-slot>

    <div class="py-8 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- INFORMASI KELOMPOK --}}
            <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6 mb-8">

                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-5">

                    <div>
                        <p class="text-sm font-semibold text-blue-700 mb-2">
                            INFORMASI KELOMPOK PENILAIAN
                        </p>

                        <h3 class="text-2xl font-bold text-gray-800">
                            {{ $referenceComponent->subject->name }}
                        </h3>

                        <div class="flex flex-wrap items-center gap-x-3 gap-y-2 mt-3 text-sm text-gray-600">
                            <span>
                                Kelas:
                                <strong class="text-gray-800">
                                    {{ $referenceComponent->schoolClass->class_name }}
                                </strong>
                            </span>

                            <span class="text-gray-300">|</span>

                            <span>
                                Semester:
                                <strong class="text-gray-800">
                                    {{ $referenceComponent->semester }}
                                </strong>
                            </span>

                            <span class="text-gray-300">|</span>

                            <span>
                                Tahun Ajaran:
                                <strong class="text-gray-800">
                                    {{ $referenceComponent->academic_year }}
                                </strong>
                            </span>
                        </div>
                    </div>

                    <a href="{{ route('guru.grades.classes', $referenceComponent->subject_id) }}"
                       class="inline-flex items-center justify-center gap-2 px-5 py-3
                              bg-blue-700 hover:bg-blue-800 text-white
                              rounded-lg font-semibold text-sm transition">

                        <span>←</span>
                        Kembali
                    </a>

                </div>
            </div>

            {{-- NOTIFIKASI --}}
            @if (session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800
                            rounded-lg p-4 mb-6 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-800
                            rounded-lg p-5 mb-6">

                    <p class="font-bold mb-2">Terdapat kesalahan:</p>

                    <ul class="list-disc pl-5 space-y-1 text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- STATUS KELOMPOK --}}
            @if ($finalized)
                <div class="bg-amber-50 border border-amber-200 rounded-lg
                            p-5 mb-8">
                    <p class="font-bold text-amber-900">
                        Nilai Telah Difinalisasi
                    </p>
                    <p class="text-sm text-amber-800 mt-2">
                        Kelompok penilaian ini sudah difinalisasi.
                        Pengubahan nilai dan komponen penilaian tidak tersedia.
                    </p>
                </div>
            @else
                <div class="bg-blue-50 border border-blue-200 rounded-lg
                            p-5 mb-8">
                    <p class="font-semibold text-blue-900">
                        Petunjuk Pengelolaan
                    </p>
                    <p class="text-sm text-blue-800 mt-2">
                        Pilih komponen penilaian untuk memeriksa nilai siswa.
                        Pastikan seluruh nilai telah diperiksa sebelum melakukan finalisasi.
                    </p>
                </div>
            @endif

            {{-- KOMPONEN PENILAIAN --}}
            <section class="mb-10">

                <div class="flex flex-col sm:flex-row sm:items-center
                            sm:justify-between gap-4 mb-6">

                    <div>
                        <h3 class="text-xl font-bold text-gray-800">
                            Komponen Penilaian
                        </h3>
                        <p class="text-sm text-gray-500 mt-2">
                            Pilih komponen untuk melihat detail penilaian siswa.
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
                           class="inline-flex items-center justify-center gap-2
                                  px-5 py-3 bg-blue-700 hover:bg-blue-800
                                  text-white rounded-lg text-sm font-semibold
                                  transition">

                            <span class="text-lg">+</span>
                            Tambah Tugas
                        </a>
                    @endif

                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">

                    @forelse ($components as $component)

                        @php
                            $componentDetails = $component->details->keyBy('student_id');

                            $componentComplete = $students->isNotEmpty()
                                && $students->every(function ($student) use ($componentDetails) {
                                    $detail = $componentDetails->get($student->id);

                                    if (!$detail || $detail->status === 'pending') {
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

                            $typeLabel = match ($component->type) {
                                'uts' => 'UTS',
                                'uas' => 'UAS',
                                default => 'TUGAS',
                            };

                            $typeClass = match ($component->type) {
                                'uts' => 'bg-purple-100 text-purple-800',
                                'uas' => 'bg-indigo-100 text-indigo-800',
                                default => 'bg-blue-100 text-blue-800',
                            };
                        @endphp

                        <div class="bg-white border border-gray-200 rounded-xl
                                    shadow-sm overflow-hidden
                                    hover:border-blue-300 hover:shadow-md transition">

                            <a href="{{ route('guru.grades.show', $component->id) }}"
                               class="block p-6">

                                <div class="flex items-start justify-between gap-3">

                                    <div>
                                        <span class="inline-block px-3 py-1 rounded-md
                                                     text-xs font-bold {{ $typeClass }}">
                                            {{ $typeLabel }}
                                        </span>

                                        <h4 class="text-lg font-bold text-gray-800 mt-4">
                                            {{ $component->name }}
                                        </h4>
                                    </div>

                                    <span class="text-xl text-gray-400">→</span>

                                </div>

                                <div class="mt-6">
                                    <p class="text-sm text-gray-500">
                                        Bobot Penilaian
                                    </p>

                                    <p class="text-2xl font-bold text-gray-800 mt-1">
                                        {{ number_format($component->weight, 2, ',', '.') }}%
                                    </p>
                                </div>

                                <div class="mt-6 pt-4 border-t border-gray-100">

                                    @if ($componentComplete)
                                        <span class="text-sm font-semibold text-green-700">
                                            ✓ Seluruh siswa telah diperiksa
                                        </span>
                                    @else
                                        <span class="text-sm font-semibold text-amber-700">
                                            ! Penilaian belum lengkap
                                        </span>
                                    @endif

                                </div>

                            </a>

                            @if ($component->type === 'tugas' && !$finalized)

                                <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">

                                    <form
                                        action="{{ route('guru.grades.destroy', $component->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus tugas ini? Seluruh nilai siswa pada tugas ini juga akan dihapus.');"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="text-sm font-semibold text-red-600
                                                       hover:text-red-800 transition">
                                            Hapus Tugas
                                        </button>
                                    </form>

                                </div>

                            @endif

                        </div>

                    @empty

                        <div class="col-span-full bg-white border border-gray-200
                                    rounded-xl p-10 text-center">

                            <p class="font-semibold text-gray-700">
                                Belum ada komponen penilaian.
                            </p>

                            <p class="text-sm text-gray-500 mt-2">
                                Tambahkan komponen penilaian untuk mulai mengelola nilai siswa.
                            </p>

                        </div>

                    @endforelse

                </div>
            </section>

            {{-- REKAP NILAI --}}
            <section class="mt-6 bg-white border border-gray-200 rounded-xl
                            shadow-sm overflow-hidden">

                <div class="p-6 sm:p-7 border-b border-gray-200">

                    <div class="flex flex-col sm:flex-row sm:items-center
                                sm:justify-between gap-5">

                        <div>
                            <h3 class="text-xl font-bold text-gray-800">
                                Rekap Nilai Sementara
                            </h3>

                            <p class="text-sm text-gray-500 mt-2">
                                Rekap hasil penilaian seluruh siswa.
                            </p>
                        </div>

                        <a href="{{ route('guru.grades.export', $referenceComponent->id) }}"
                           class="inline-flex items-center justify-center gap-2
                                  px-5 py-3 bg-green-700 hover:bg-green-800
                                  text-white rounded-lg text-sm font-semibold
                                  transition">

                            <span>↓</span>
                            Export Excel
                        </a>

                    </div>
                </div>

                <div class="overflow-x-auto">

                    <table class="min-w-full divide-y divide-gray-200">

                        <thead class="bg-gray-50">
                            <tr>
                                <th class="w-20 px-6 py-4 text-center text-xs
                                           font-bold uppercase tracking-wide text-gray-600">
                                    No.
                                </th>

                                <th class="px-6 py-4 text-left text-xs
                                           font-bold uppercase tracking-wide text-gray-600">
                                    Nama Siswa
                                </th>

                                <th class="w-64 px-6 py-4 text-center text-xs
                                           font-bold uppercase tracking-wide text-gray-600">
                                    Rekap Nilai Sementara
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">

                            @forelse ($recapRows as $index => $row)

                                <tr class="hover:bg-gray-50 transition">

                                    <td class="px-6 py-5 text-center text-sm text-gray-600">
                                        {{ $index + 1 }}
                                    </td>

                                    <td class="px-6 py-5 text-sm font-medium text-gray-800">
                                        {{ $row->student->name }}
                                    </td>

                                    <td class="px-6 py-5 text-center">

                                        @if ($row->temporary_score !== null)
                                            <span class="font-bold text-gray-800 text-base">
                                                {{ number_format($row->temporary_score, 2, ',', '.') }}
                                            </span>
                                        @else
                                            <span class="text-sm text-gray-400">
                                                Belum tersedia
                                            </span>
                                        @endif

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="3" class="px-6 py-10 text-center">
                                        <p class="font-semibold text-gray-700">
                                            Belum ada data siswa.
                                        </p>
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>
                    </table>
                </div>

                @if ($recapRows->isNotEmpty())
                    <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                        <p class="text-sm text-gray-500">
                            Jumlah siswa: {{ $recapRows->count() }} orang
                        </p>
                    </div>
                @endif

            </section>

            {{-- INFORMASI PERHITUNGAN --}}
            <div class="mt-8 p-5 bg-blue-50 border border-blue-100 rounded-xl">

                <p class="text-sm font-semibold text-blue-900">
                    Informasi Perhitungan Nilai
                </p>

                <p class="text-sm text-blue-800 mt-2 leading-relaxed">
                    Nilai sementara dihitung berdasarkan bobot seluruh komponen
                    penilaian. Siswa dengan status Tidak Mengerjakan memperoleh
                    nilai 0, tetapi bobot komponennya tetap diperhitungkan.
                    Siswa yang belum diperiksa belum memperoleh rekap nilai sementara.
                </p>

            </div>

            {{-- FINALISASI --}}
            <div class="mt-8 pt-6 border-t border-gray-200">

                @if (!$finalized)

                    <div class="flex flex-col sm:flex-row sm:items-center
                                sm:justify-between gap-5">

                        <div>
                            <h3 class="font-bold text-gray-800">
                                Finalisasi Nilai
                            </h3>

                            <p class="text-sm text-gray-500 mt-2">
                                Pastikan seluruh penilaian sudah benar sebelum difinalisasi.
                            </p>
                        </div>

                        <form
                            action="{{ route('guru.grades.finalize', $referenceComponent->id) }}"
                            method="POST"
                            onsubmit="return confirm('Apakah Anda yakin ingin memfinalisasi seluruh nilai pada kelompok penilaian ini? Nilai yang sudah difinalisasi tidak dapat diubah oleh guru.');"
                        >
                            @csrf

                            <button
                                type="submit"
                                {{ !$canFinalize ? 'disabled' : '' }}
                                class="rounded-lg bg-blue-700 px-6 py-3 text-base font-bold text-white shadow-md hover:bg-blue-800 transition"
                            >
                                Finalisasi Nilai
                            </button>
                        </form>

                    </div>

                    @if (!$canFinalize)
                        <p class="text-sm text-amber-700 mt-4">
                            Finalisasi belum tersedia. Pastikan seluruh siswa sudah
                            diperiksa serta komponen UTS dan UAS tersedia.
                        </p>
                    @endif

                @else

                    <div class="bg-green-50 border border-green-200 rounded-lg p-5">
                        <p class="font-bold text-green-800">
                            ✓ Nilai Telah Difinalisasi
                        </p>
                        <p class="text-sm text-green-700 mt-2">
                            Seluruh nilai pada kelompok ini telah difinalisasi.
                        </p>
                    </div>

                @endif

            </div>

        </div>
    </div>

</x-app-layout>
