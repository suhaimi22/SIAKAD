@extends('layouts.app')

@section('content')

<div style="max-width:1200px; margin:32px auto; padding:0 20px;">

    {{-- HEADER --}}
    <div style="margin-bottom:25px;">
        <a href="{{ route('guru.absensi.keterangan', $schedule->id) }}"
           style="display:inline-block; color:#64748b; text-decoration:none; font-size:13px; margin-bottom:12px;">
            ← Kembali ke Jadwal Absensi
        </a>

        <h1 style="font-size:26px; font-weight:700; color:#263b60; margin:0;">
            Input Absensi Siswa
        </h1>

        <p style="font-size:14px; color:#64748b; margin-top:6px;">
            Kelola dan catat kehadiran siswa berdasarkan jadwal mengajar.
        </p>
    </div>

    {{-- INFORMASI JADWAL --}}
    <div style="background:white; border:1px solid #e2e8f0; border-radius:12px; padding:22px; margin-bottom:22px; box-shadow:0 2px 8px rgba(0,0,0,0.03);">

        <h2 style="font-size:16px; font-weight:700; color:#263b60; margin-bottom:18px;">
            Informasi Jadwal
        </h2>

        <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:18px;">

            <div>
                <div style="font-size:12px; color:#94a3b8; margin-bottom:5px;">KELAS</div>
                <div style="font-size:15px; font-weight:600; color:#334155;">
                    {{ $schedule->schoolClass->class_name }}
                </div>
            </div>

            <div>
                <div style="font-size:12px; color:#94a3b8; margin-bottom:5px;">MATA PELAJARAN</div>
                <div style="font-size:15px; font-weight:600; color:#334155;">
                    {{ $schedule->subject->name }}
                </div>
            </div>

            <div>
                <div style="font-size:12px; color:#94a3b8; margin-bottom:5px;">HARI</div>
                <div style="font-size:15px; font-weight:600; color:#334155;">
                    {{ $schedule->day }}
                </div>
            </div>

            <div>
                <div style="font-size:12px; color:#94a3b8; margin-bottom:5px;">WAKTU</div>
                <div style="font-size:15px; font-weight:600; color:#334155;">
                    {{ substr($schedule->start_time, 0, 5) }}
                    -
                    {{ substr($schedule->end_time, 0, 5) }}
                </div>
            </div>

            <div>
                <div style="font-size:12px; color:#94a3b8; margin-bottom:5px;">RUANGAN</div>
                <div style="font-size:15px; font-weight:600; color:#334155;">
                    {{ $schedule->room ?: '-' }}
                </div>
            </div>

        </div>
    </div>

    {{-- NOTIFIKASI ERROR --}}
    @if ($errors->any())
        <div style="background:#fef2f2; border:1px solid #fecaca; color:#b91c1c; padding:14px 18px; border-radius:9px; margin-bottom:20px;">
            <strong>Periksa kembali data absensi.</strong>
            <ul style="margin:8px 0 0 18px; font-size:13px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FORM ABSENSI --}}
    <form action="{{ route('guru.absensi.store', $schedule->id) }}" method="POST">
        @csrf

        <div style="background:white; border:1px solid #e2e8f0; border-radius:12px; padding:22px; box-shadow:0 2px 8px rgba(0,0,0,0.03);">

            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:15px; margin-bottom:20px;">

                <div>
                    <h2 style="font-size:17px; font-weight:700; color:#263b60; margin:0;">
                        Daftar Kehadiran Siswa
                    </h2>

                    <p style="font-size:13px; color:#64748b; margin-top:5px;">
                        Jumlah siswa: {{ $students->count() }}
                    </p>
                </div>

                <div>
                    <label for="date" style="display:block; font-size:13px; font-weight:600; color:#475569; margin-bottom:6px;">
                        Tanggal Absensi
                    </label>

                    <input
                        type="date"
                        id="date"
                        name="date"
                        value="{{ old('date', now()->format('Y-m-d')) }}"
                        required
                        style="border:1px solid #cbd5e1; border-radius:7px; padding:9px 12px; font-size:13px; color:#334155; width:190px;"
                    >
                </div>

            </div>

            @if ($students->isEmpty())

                <div style="padding:35px 15px; text-align:center; background:#f8fafc; border-radius:9px;">
                    <div style="font-size:15px; font-weight:600; color:#475569;">
                        Belum ada siswa di kelas ini.
                    </div>
                    <p style="font-size:13px; color:#94a3b8; margin-top:6px;">
                        Tambahkan data siswa terlebih dahulu melalui menu Kelas.
                    </p>
                </div>

            @else

                <div style="overflow-x:auto; border:1px solid #e2e8f0; border-radius:9px;">

                    <table style="width:100%; min-width:760px; border-collapse:collapse; font-size:13px;">

                        <thead>
                            <tr style="background:#f1f5f9; color:#334155;">
                                <th style="padding:14px 12px; width:55px; text-align:center;">No.</th>
                                <th style="padding:14px 12px; width:140px; text-align:left;">NIS</th>
                                <th style="padding:14px 12px; text-align:left;">Nama Siswa</th>
                                <th style="padding:14px 12px; width:160px; text-align:left;">Status Kehadiran</th>
                                <th style="padding:14px 12px; width:210px; text-align:left;">Keterangan</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach ($students as $index => $student)

                                <tr style="border-top:1px solid #e2e8f0;">

                                    <td style="padding:13px 12px; text-align:center; color:#64748b;">
                                        {{ $index + 1 }}
                                    </td>

                                    <td style="padding:13px 12px; color:#475569;">
                                        {{ $student->nis }}
                                    </td>

                                    <td style="padding:13px 12px; font-weight:600; color:#263b60;">
                                        {{ $student->name }}
                                    </td>

                                    <td style="padding:10px 12px;">

                                        <input
                                            type="hidden"
                                            name="attendance[{{ $index }}][student_id]"
                                            value="{{ $student->id }}"
                                        >

                                        <select
                                            name="attendance[{{ $index }}][status]"
                                            required
                                            style="width:100%; padding:9px 8px; border:1px solid #cbd5e1; border-radius:6px; background:white; font-size:12px; color:#334155;"
                                        >
                                            @foreach (['Hadir', 'Izin', 'Sakit', 'Alpa'] as $status)
                                                <option
                                                    value="{{ $status }}"
                                                    @selected(old("attendance.$index.status", 'Hadir') === $status)
                                                >
                                                    {{ $status }}
                                                </option>
                                            @endforeach
                                        </select>

                                    </td>

                                    <td style="padding:10px 12px;">
                                        <input
                                            type="text"
                                            name="attendance[{{ $index }}][note]"
                                            value="{{ old("attendance.$index.note") }}"
                                            placeholder="Keterangan (opsional)"
                                            maxlength="1000"
                                            style="width:100%; padding:9px 10px; border:1px solid #cbd5e1; border-radius:6px; font-size:12px; box-sizing:border-box;"
                                        >
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

                {{-- KETERANGAN STATUS --}}
                <div style="display:flex; flex-wrap:wrap; gap:15px; margin-top:17px; font-size:12px; color:#64748b;">
                    <span><strong style="color:#16a34a;">Hadir</strong> = Mengikuti pembelajaran</span>
                    <span><strong style="color:#2563eb;">Izin</strong> = Memiliki izin</span>
                    <span><strong style="color:#d97706;">Sakit</strong> = Tidak hadir karena sakit</span>
                    <span><strong style="color:#dc2626;">Alpa</strong> = Tidak hadir tanpa keterangan</span>
                </div>

                {{-- TOMBOL --}}
                <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:25px; flex-wrap:wrap;">

                    <a href="{{ route('guru.absensi.keterangan', $schedule->id) }}"
                       style="padding:11px 18px; background:#f1f5f9; color:#475569; border-radius:7px; text-decoration:none; font-size:13px; font-weight:600;">
                        Batal
                    </a>

                    <button
                        type="submit"
                        onclick="return confirm('Apakah data absensi sudah benar dan ingin disimpan?')"
                        style="padding:11px 20px; background:#263b60; color:white; border:0; border-radius:7px; font-size:13px; font-weight:600; cursor:pointer;"
                    >
                        Simpan Absensi
                    </button>

                </div>

            @endif

        </div>

    </form>

</div>

@endsection
