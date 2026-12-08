@extends('layouts.app')

@section('content')
<div class="container">
    <h4 class="mb-4">Nilai Siswa</h4>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="row">
        @forelse($subjects as $subject)
            <div class="col-md-4 mb-3">
                <a href="{{ route('guru.grades.classes', $subject->id) }}"
                   class="text-decoration-none">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">
                            <h5 class="card-title text-dark">
                                {{ $subject->name }}
                            </h5>

                            <span class="text-primary">
                                Lihat Kelas →
                            </span>
                        </div>
                    </div>
                </a>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info">
                    Belum ada mata pelajaran yang ditugaskan kepada Anda.
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection