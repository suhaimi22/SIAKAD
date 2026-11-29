
<!DOCTYPE html>
<html>
<head>
    <title>Detail Jadwal</title>
</head>
<body>
    <h1>Detail Jadwal Pelajaran</h1>

    <p><strong>Kelas:</strong> {{ $schedule->schoolClass->class_name }}</p>
    <p><strong>Mata Pelajaran:</strong> {{ $schedule->subject->name }}</p>
    <p><strong>Guru:</strong> {{ $schedule->teacher->name }}</p>
    <p><strong>Hari:</strong> {{ $schedule->day }}</p>
    <p><strong>Jam:</strong> {{ substr($schedule->start_time, 0, 5) }} - {{ substr($schedule->end_time, 0, 5) }}</p>
    <p><strong>Ruangan:</strong> {{ $schedule->room ?? '-' }}</p>

    <a href="{{ route('schedules.index') }}">Kembali</a>
    |
    <a href="{{ route('schedules.edit', $schedule->id) }}">Edit</a>
</body>
</html>
