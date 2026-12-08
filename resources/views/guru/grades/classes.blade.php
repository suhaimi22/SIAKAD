@extends('layouts.app')

@section('content')
<div class="container py-4">

    {{-- Header halaman --}}
    <div class="mb-4">
        <a href="{{ route('guru.grades.index') }}"
           class="text-decoration-none text-primary">
            ← Kembali ke Mata Pelajaran
        </a>

        <h4 class="fw-bold mt-3 mb-1">
            {{ $subject->name }}
        </h4>

        <p class="text-muted mb-0">
            Daftar kelas yang Anda ajar pada mata pelajaran ini.
        </p>
    </div>

    {{-- Notifikasi --}}
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Terdapat kesalahan:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Daftar kelas --}}
    <div class="row">

        @forelse ($classGroups as $item)

            <div class="col-md-6 mb-4">

                <div class="card shadow-sm border-0 h-100">

                    <div class="card-body p-4">

                        {{-- Identitas kelas --}}
                        <div class="mb-4">
                            <h5 class="fw-bold mb-1">
                                {{ $item->class->class_name ?? $item->class->name ?? '-' }}
                            </h5>

                            <small class="text-muted">
                                Mata Pelajaran: {{ $subject->name }}
                            </small>
                        </div>

                        {{-- Kelompok penilaian yang sudah tersedia --}}
                        @if ($item->has_components)

                            <div class="mb-4">

                                <p class="small fw-semibold text-muted mb-3">
                                    Kelompok Penilaian
                                </p>

                                @foreach ($item->groups as $group)

                                    <div class="border rounded p-3 mb-3">

                                        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">

                                            <div>
                                                <strong>
                                                    Semester {{ $group->semester }}
                                                </strong>

                                                <div class="text-muted small">
                                                    Tahun Ajaran {{ $group->academic_year }}
                                                </div>
                                            </div>

                                            @if ($group->is_complete)
                                                <span class="badge bg-success">
                                                    Lengkap
                                                </span>
                                            @else
                                                <span class="badge bg-warning text-dark">
                                                    Belum Lengkap
                                                </span>
                                            @endif

                                        </div>

                                        {{-- Daftar komponen --}}
                                        <div class="mb-3">

                                            <p class="small fw-semibold text-muted mb-2">
                                                Komponen Penilaian
                                            </p>

                                            @foreach ($group->components as $component)

                                                <div class="d-flex justify-content-between align-items-center border-bottom py-2 gap-2">

                                                    <div>
                                                        <div class="fw-semibold small">
                                                            {{ $component->name }}
                                                        </div>

                                                        <small class="text-muted">
                                                            {{ strtoupper($component->type) }}
                                                            · Bobot
                                                            {{ number_format($component->weight, 2, ',', '.') }}%
                                                        </small>
                                                    </div>

                                                    <a href="{{ route('guru.grades.show', $component->id) }}"
                                                       class="btn btn-sm btn-outline-primary">
                                                        Kelola Nilai
                                                    </a>

                                                </div>

                                            @endforeach

                                        </div>

                                        {{-- Tombol rekap --}}
                                        <div class="d-grid mt-3">

                                            <a href="{{ route('guru.grades.recap', $group->components->first()->id) }}"
                                               class="btn btn-primary">
                                                Lihat Rekap Nilai
                                            </a>

                                        </div>

                                    </div>

                                @endforeach

                            </div>

                        @else

                            <div class="alert alert-info">
                                <strong>Kelompok penilaian belum tersedia.</strong>

                                <p class="small mb-0 mt-1">
                                    Pilih semester dan tahun ajaran untuk memulai penilaian.
                                </p>
                            </div>

                        @endif

                        {{-- Form memulai kelompok penilaian --}}
                        <div class="border rounded p-3">

                            <h6 class="fw-bold mb-1">
                                Mulai Kelompok Penilaian
                            </h6>

                            <p class="small text-muted mb-3">
                                Sistem akan menyediakan komponen UTS dan UAS secara otomatis.
                            </p>

                            <form
                                action="{{ route('guru.grades.initialize') }}"
                                method="POST"
                            >
                                @csrf

                                <input
                                    type="hidden"
                                    name="class_id"
                                    value="{{ $item->class->id }}"
                                >

                                <input
                                    type="hidden"
                                    name="subject_id"
                                    value="{{ $subject->id }}"
                                >

                                {{-- Semester --}}
                                <div class="mb-3">

                                    <label class="form-label small fw-semibold">
                                        Semester
                                    </label>

                                    <select
                                        name="semester"
                                        class="form-select"
                                        required
                                    >
                                        <option value="">
                                            -- Pilih Semester --
                                        </option>

                                        <option value="Ganjil">
                                            Ganjil
                                        </option>

                                        <option value="Genap">
                                            Genap
                                        </option>
                                    </select>

                                </div>

                                {{-- Tahun Ajaran --}}
                                <div class="mb-3">

                                    <label class="form-label small fw-semibold">
                                        Tahun Ajaran
                                    </label>

                                    <input
                                        type="text"
                                        name="academic_year"
                                        class="form-control"
                                        placeholder="Contoh: 2026/2027"
                                        pattern="[0-9]{4}/[0-9]{4}"
                                        maxlength="9"
                                        required
                                    >

                                </div>

                                <button
                                    type="submit"
                                    class="btn btn-success w-100"
                                    onclick="return confirm('Mulai kelompok penilaian untuk kelas ini? Sistem akan menyediakan UTS dan UAS secara otomatis.');"
                                >
                                    Mulai Kelompok Penilaian
                                </button>

                            </form>

                        </div>

                    </div>

                </div>

            </div>

        @empty

            <div class="col-12">
                <div class="alert alert-info">
                    Belum ada kelas yang ditugaskan untuk mata pelajaran ini.
                </div>
            </div>

        @endforelse

    </div>

</div>
@endsection
