@extends('layouts.app')

@section('content')
<div style="max-width:850px; margin:32px auto; padding:0 20px;">

    <div style="margin-bottom:24px;">
        <a href="{{ route('guru.absensi.detail', [$schedule->id, $date]) }}"
           style="text-decoration:none; color:#64748b; font-size:13px;">
            ← Kembali ke Detail Absensi
        </a>

        <h1 style="font-size:26px; font-weight:700; color:#263b60; margin:12px 0 5px;">
            Edit Absensi Siswa
        </h1>

        <p style="font-size:14px; color:#64748b;">
            Perbarui status kehadiran dan keterangan siswa.
        </p>
    </div>

    {{-- INFORMASI SISWA --}}
    <div style="background:white; border:1px solid #e2e8f0; border-radius:12px; padding:22px; margin-bottom:20px;">

        <h2 style="font-size:16px; font-weight:700; color:#263b60; margin-bottom:16px;">
            Informasi Siswa
        </h2>

        <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:18px;">

            <div>
                <div style="font-size:12px; color:#94a3b8;">NIS</div>
                <div style="font-weight:600; color:#334155;">
                    {{ $attendance->student->nis }}
                </div>
            </div>

            <div>
                <div style="font-size:12px; color:#94a3b8;">NAMA SISWA</div>
                <div style="font-weight:600; color:#263b60;">
                    {{ $attendance->student->name }}
                </div>
            </div>

            <div>
                <div style="font-size:12px; color:#94a3b8;">KELAS</div>
                <div style="font-weight:600; color:#334155;">
                    {{ $schedule->schoolClass->class_name }}
                </div>
            </div>

            <div>
                <div style="font-size:12px; color:#94a3b8;">TANGGAL ABSENSI</div>
                <div style="font-weight:600; color:#334155;">
                    {{ \Carbon\Carbon::parse($date)->translatedFormat('d F Y') }}
                </div>
            </div>

        </div>
    </div>

    {{-- FORM EDIT --}}
    <div style="background:white; border:1px solid #e2e8f0; border-radius:12px; padding:22px;">

        <h2 style="font-size:16px; font-weight:700; color:#263b60; margin-bottom:20px;">
            Form Perubahan Absensi
        </h2>

        @if ($errors->any())
            <div style="background:#fef2f2; border:1px solid #fecaca; color:#b91c1c; padding:13px 16px; border-radius:8px; margin-bottom:18px;">
                <ul style="margin-left:18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('guru.absensi.update', [$schedule->id, $date, $attendance->id]) }}"
              method="POST">
            @csrf
            @method('PUT')

            <div style="margin-bottom:20px;">
                <label for="status" style="display:block; font-size:13px; font-weight:600; color:#475569; margin-bottom:8px;">
                    Status Kehadiran
                </label>

                <select id="status" name="status" required
                        style="width:100%; padding:11px 12px; border:1px solid #cbd5e1; border-radius:7px; font-size:14px; background:white; color:#334155;">

                    @foreach (['Hadir', 'Izin', 'Sakit', 'Alpa'] as $status)
                        <option value="{{ $status }}"
                            @selected(old('status', $attendance->status) === $status)>
                            {{ $status }}
                        </option>
                    @endforeach

                </select>
            </div>

            <div style="margin-bottom:24px;">
                <label for="note" style="display:block; font-size:13px; font-weight:600; color:#475569; margin-bottom:8px;">
                    Keterangan
                </label>

                <textarea id="note" name="note" rows="4" maxlength="1000"
                          placeholder="Masukkan keterangan jika diperlukan..."
                          style="width:100%; padding:11px 12px; border:1px solid #cbd5e1; border-radius:7px; font-size:13px; resize:vertical; box-sizing:border-box;">{{ old('note', $attendance->note) }}</textarea>

                <p style="font-size:12px; color:#94a3b8; margin-top:6px;">
                    Keterangan bersifat opsional.
                </p>
            </div>

            <div style="display:flex; justify-content:flex-end; gap:10px; flex-wrap:wrap;">

                <a href="{{ route('guru.absensi.detail', [$schedule->id, $date]) }}"
                   style="padding:11px 18px; background:#f1f5f9; color:#475569; border-radius:7px; text-decoration:none; font-size:13px; font-weight:600;">
                    Batal
                </a>

                <button type="submit"
                        style="padding:11px 20px; background:#263b60; color:white; border:0; border-radius:7px; font-size:13px; font-weight:600; cursor:pointer;">
                    Simpan Perubahan
                </button>

            </div>
        </form>
    </div>

</div>
@endsection
