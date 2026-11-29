
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Mata Pelajaran - SIAKAD</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; padding: 30px; }
        .container { max-width: 800px; margin: auto; background: white; padding: 30px; border-radius: 10px; }
        h2 { color: #263b60; }
        .info { padding: 15px; background: #f4f6f9; margin-bottom: 10px; border-radius: 5px; }
        .back { display: inline-block; padding: 10px 18px; background: #6c757d; color: white; text-decoration: none; border-radius: 5px; margin-top: 20px; }
    </style>
</head>
<body>

<div class="container">
    <h2>Detail Mata Pelajaran</h2>

    <div class="info">
        <strong>Kode:</strong> {{ $subject->code }}
    </div>

    <div class="info">
        <strong>Nama Mata Pelajaran:</strong> {{ $subject->name }}
    </div>

    <div class="info">
        <strong>Deskripsi:</strong> {{ $subject->description ?? '-' }}
    </div>

    <h3>Jadwal Pengajaran</h3>

    @forelse($subject->schedules as $schedule)
        <div class="info">
            <strong>Kelas:</strong>
            {{ $schedule->schoolClass->class_name }}
            <br>
            <strong>Guru:</strong>
            {{ $schedule->teacher->name }}
            <br>
            <strong>Hari:</strong> {{ $schedule->day }}
            <br>
            <strong>Waktu:</strong>
            {{ $schedule->start_time }} - {{ $schedule->end_time }}
        </div>
    @empty
        <p>Belum ada jadwal untuk mata pelajaran ini.</p>
    @endforelse

    <a href="{{ route('subjects.index') }}" class="back">Kembali</a>
</div>

</body>
</html>
