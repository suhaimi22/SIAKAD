@extends('layouts.app')

@section('content')
<div style="max-width:1200px; margin:32px auto; padding:0 20px;">

    <div style="margin-bottom:24px;">
        <a href="{{ route('guru.absensi.index') }}"
           style="text-decoration:none; color:#64748b; font-size:13px;">
            ← Kembali ke Jadwal Absensi
        </a>

        <h1 style="font-size:26px; font-weight:700; color:#263b60; margin:12px 0 5px;">
            Riwayat Absensi
        </h1>

        <p style="font-size:14px; color:#64748b;">
            Daftar catatan kehadiran berdasarkan jadwal mengajar.
        </p>
    </div>

    @if (session('success'))
        <div style="background:#dcfce7; color:#166534; padding:13px 16px; border-radius:8px; margin-bottom:18px;">
            {{ session('success') }}
        </div>
    @endif

    {{-- INFORMASI JADWAL --}}
    <div style="background:white; border:1px solid #e2e8f0; border-radius:12px; padding:22px; margin-bottom:22px;">
        <div style="font-size:12px; color:#94a3b8; font-weight:700; margin-bottom:12px;">
            INFORMASI JADWAL
        </div>

        <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:18px;">
            <div>
                <div style="font-size:12px; color:#94a3b8;">KELAS</div>
                <div style="font-weight:600; color:#263b60;">
                    {{ $schedule->schoolClass->class_name }}
                </div>
            </div>

            <div>
                <div style="font-size:12px; color:#94a3b8;">MATA PELAJARAN</div>
                <div style="font-weight:600; color:#263b60;">
                    {{ $schedule->subject->name }}
                </div>
            </div>

            <div>
                <div style="font-size:12px; color:#94a3b8;">HARI</div>
                <div style="font-weight:600; color:#263b60;">
                    {{ $schedule->day }}
                </div>
            </div>

            <div>
                <div style="font-size:12px; color:#94a3b8;">WAKTU</div>
                <div style="font-weight:600; color:#263b60;">
                    {{ substr($schedule->start_time, 0, 5) }} -
                    {{ substr($schedule->end_time, 0, 5) }}
                </div>
            </div>
        </div>
    </div>

    {{-- HEADER RIWAYAT --}}
    <div style="display:flex; justify-content:space-between; align-items:center; gap:15px; flex-wrap:wrap; margin-bottom:18px;">
        <div>
            <h2 style="font-size:18px; font-weight:700; color:#263b60; margin:0;">
                Daftar Riwayat
            </h2>
            <p style="font-size:13px; color:#64748b; margin-top:5px;">
                {{ $attendances->count() }} tanggal tercatat
            </p>
        </div>

        <a href="{{ route('guru.absensi.create', $schedule->id) }}"
           style="background:#263b60; color:white; padding:11px 17px; border-radius:7px; text-decoration:none; font-size:13px; font-weight:600;">
            + Tambah Absensi
        </a>
    </div>

    {{-- TABEL RIWAYAT --}}
    <div style="background:white; border:1px solid #e2e8f0; border-radius:12px; overflow:hidden;">

        @if ($attendances->isEmpty())

            <div style="padding:45px 20px; text-align:center;">
                <div style="font-size:16px; font-weight:600; color:#475569;">
                    Belum ada riwayat absensi
                </div>
                <p style="font-size:13px; color:#94a3b8; margin-top:7px;">
                    Silakan tambahkan absensi untuk jadwal ini.
                </p>
            </div>

        @else

            <div style="overflow-x:auto;">
                <table style="width:100%; min-width:750px; border-collapse:collapse; font-size:13px;">

                    <thead>
                        <tr style="background:#f1f5f9; color:#334155;">
                            <th style="padding:15px 14px; text-align:center; width:60px;">No.</th>
                            <th style="padding:15px 14px; text-align:left;">Tanggal Absensi</th>
                            <th style="padding:15px 14px; text-align:center;">Total Siswa</th>
                            <th style="padding:15px 14px; text-align:center;">Hadir</th>
                            <th style="padding:15px 14px; text-align:center;">Izin</th>
                            <th style="padding:15px 14px; text-align:center;">Sakit</th>
                            <th style="padding:15px 14px; text-align:center;">Alpa</th>
                            <th style="padding:15px 14px; text-align:center;">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($attendances as $item)
                            <tr style="border-top:1px solid #e2e8f0;">
                                <td style="padding:14px; text-align:center; color:#64748b;">
                                    {{ $loop->iteration }}
                                </td>

                                <td style="padding:14px; font-weight:600; color:#263b60;">
                                    {{ \Carbon\Carbon::parse($item->date)->translatedFormat('l, d F Y') }}
                                </td>

                                <td style="padding:14px; text-align:center;">
                                    {{ $item->total_siswa }}
                                </td>

                                <td style="padding:14px; text-align:center; color:#16a34a; font-weight:600;">
                                    {{ $item->total_hadir }}
                                </td>

                                <td style="padding:14px; text-align:center;">
                                    {{ $item->total_izin }}
                                </td>

                                <td style="padding:14px; text-align:center;">
                                    {{ $item->total_sakit }}
                                </td>

                                <td style="padding:14px; text-align:center; color:#dc2626;">
                                    {{ $item->total_alpa }}
                                </td>

                                <td style="padding:14px; text-align:center;">
                                    <a href="{{ route('guru.absensi.detail', [$schedule->id, $item->date]) }}"
                                       style="display:inline-block; background:#eff6ff; color:#2563eb; padding:8px 13px; border-radius:6px; text-decoration:none; font-weight:600;">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

        @endif
    </div>
</div>
@endsection
