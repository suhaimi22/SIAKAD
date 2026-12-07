@extends('layouts.app')

@section('content')
<div style="max-width:1100px; margin:32px auto; padding:0 20px;">

    <div style="margin-bottom:24px;">
        <a href="{{ route('guru.absensi.keterangan', $schedule->id) }}"
           style="text-decoration:none; color:#64748b; font-size:13px;">
            ← Kembali ke Riwayat Absensi
        </a>

        <h1 style="font-size:26px; font-weight:700; color:#263b60; margin:12px 0 5px;">
            Detail Absensi
        </h1>

        <p style="font-size:14px; color:#64748b;">
            {{ \Carbon\Carbon::parse($date)->translatedFormat('l, d F Y') }}
        </p>
    </div>

    @if (session('success'))
        <div style="background:#dcfce7; color:#166534; padding:13px 16px; border-radius:8px; margin-bottom:18px;">
            {{ session('success') }}
        </div>
    @endif

    <div style="background:white; border:1px solid #e2e8f0; border-radius:12px; padding:22px; margin-bottom:22px;">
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
                <div style="font-size:12px; color:#94a3b8;">JUMLAH SISWA TERCATAT</div>
                <div style="font-weight:600; color:#263b60;">
                    {{ $students->count() }} siswa
                </div>
            </div>
        </div>
    </div>

    <div style="background:white; border:1px solid #e2e8f0; border-radius:12px; overflow:hidden;">

        <div style="padding:20px 22px; border-bottom:1px solid #e2e8f0;">
            <h2 style="font-size:17px; font-weight:700; color:#263b60;">
                Daftar Kehadiran Siswa
            </h2>
        </div>

        <div style="overflow-x:auto;">
            <table style="width:100%; min-width:650px; border-collapse:collapse; font-size:13px;">
                <thead>
                    <tr style="background:#f1f5f9; color:#334155;">
                        <th style="padding:14px; text-align:center; width:60px;">No.</th>
                        <th style="padding:14px; text-align:left;">NIS</th>
                        <th style="padding:14px; text-align:left;">Nama Siswa</th>
                        <th style="padding:14px; text-align:center;">Status</th>
                        <th style="padding:14px; text-align:center;">Aksi</th>
                        <th style="padding:14px; text-align:left;">Keterangan</th>
                        
                    </tr>
                </thead>

                <tbody>
                    @foreach ($students as $student)
                        <tr style="border-top:1px solid #e2e8f0;">
                            <td style="padding:13px; text-align:center;">
                                {{ $loop->iteration }}
                            </td>

                            <td style="padding:13px;">
                                {{ $student->nis }}
                            </td>

                            <td style="padding:13px; font-weight:600; color:#263b60;">
                                {{ $student->name }}
                            </td>

                            <td style="padding:13px; text-align:center;">
                                @php
                                    $statusColors = [
                                        'Hadir' => ['#dcfce7', '#166534'],
                                        'Izin' => ['#dbeafe', '#1d4ed8'],
                                        'Sakit' => ['#fef3c7', '#92400e'],
                                        'Alpa' => ['#fee2e2', '#b91c1c'],
                                    ];

                                    $colors = $statusColors[$student->status] ?? ['#f1f5f9', '#475569'];
                                @endphp

                                <span style="display:inline-block; padding:6px 11px; border-radius:20px; background:{{ $colors[0] }}; color:{{ $colors[1] }}; font-weight:600; font-size:12px;">
                                    {{ $student->status }}
                                </span>
                            </td>

                            <td style="padding:13px; text-align:center;">
                                <a href="{{ route('guru.absensi.edit', [
                                    $schedule->id,
                                    $date,
                                    $student->attendance_id
                                ]) }}"
                                style="display:inline-block; background:#eff6ff; color:#2563eb; padding:8px 13px; border-radius:6px; text-decoration:none; font-size:12px; font-weight:600;">
                                    Edit
                                </a>
                            </td>

                            <td style="padding:13px; color:#64748b;">
                                {{ $student->note ?: '-' }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
