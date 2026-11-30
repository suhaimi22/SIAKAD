
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Kelas - SIAKAD</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 30px;
        }

        .container {
            max-width: 800px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
        }

        h2 { color: #263b60; }

        .info {
            padding: 15px;
            background: #f4f6f9;
            margin-bottom: 10px;
            border-radius: 5px;
        }

        .back {
            display: inline-block;
            padding: 10px 18px;
            background: #6c757d;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Detail Data Kelas</h2>

    <div class="info">
        <strong>Nama Kelas:</strong>
        {{ $schoolClass->class_name }}
    </div>

    <div class="info">
        <strong>Tingkat:</strong>
        {{ $schoolClass->grade }}
    </div>

    <div class="info">
        <strong>Tahun Ajaran:</strong>
        {{ $schoolClass->academic_year }}
    </div>

    <h3>Data Siswa</h3>

    @forelse($schoolClass->students as $student)
        <div class="info">
            {{ $student->nis }} - {{ $student->name }}
        </div>
    @empty
        <p>Belum ada siswa di kelas ini.</p>
    @endforelse

    <h3>Jumlah Jadwal Pelajaran</h3>
    <p>{{ $schoolClass->schedules->count() }} jadwal</p>

    <a href="{{ route('admin.classes.index') }}" class="back">
        Kembali
    </a>
</div>

</body>
</html>
