
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Siswa - SIAKAD</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; padding: 30px; }
        .container { max-width: 750px; margin: auto; background: white; padding: 30px; border-radius: 10px; }
        h2 { color: #263b60; }
        .info { padding: 15px; background: #f4f6f9; margin-bottom: 10px; border-radius: 5px; }
        .back { display: inline-block; padding: 10px 18px; background: #6c757d; color: white; text-decoration: none; border-radius: 5px; margin-top: 20px; }
    </style>
</head>
<body>

<div class="container">
    <h2>Detail Data Siswa</h2>

    <div class="info"><strong>NIS:</strong> {{ $student->nis }}</div>
    <div class="info"><strong>Nama:</strong> {{ $student->name }}</div>
    <div class="info">
        <strong>Jenis Kelamin:</strong>
        {{ $student->gender == 'L' ? 'Laki-laki' : 'Perempuan' }}
    </div>
    <div class="info">
        <strong>Tanggal Lahir:</strong>
        {{ $student->birth_date ? \Carbon\Carbon::parse($student->birth_date)->format('d-m-Y') : '-' }}
    </div>
    <div class="info"><strong>Alamat:</strong> {{ $student->address ?? '-' }}</div>
    <div class="info">
        <strong>Kelas:</strong>
        {{ $student->schoolClass->class_name }}
    </div>

    <a href="{{ route('students.index') }}" class="back">Kembali</a>
</div>

</body>
</html>
