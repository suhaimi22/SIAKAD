
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kelas - SIAKAD</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 30px;
        }

        .container {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
        }

        h2 {
            color: #263b60;
        }

        label {
            display: block;
            margin-top: 18px;
            margin-bottom: 7px;
        }

        input {
            width: 100%;
            padding: 12px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button, .back {
            padding: 11px 18px;
            border: none;
            border-radius: 5px;
            color: white;
            text-decoration: none;
            cursor: pointer;
        }

        button {
            background: #198754;
            margin-top: 25px;
        }

        .back {
            background: #6c757d;
            display: inline-block;
            margin-top: 25px;
        }

        .error {
            color: #dc3545;
            font-size: 14px;
            margin-top: 5px;
        }
    </style>
</head>
<body>

<div class="container">

    <h2>Tambah Data Kelas</h2>
    <p>Masukkan informasi kelas yang akan ditambahkan.</p>

    <form action="{{ route('admin.classes.store') }}" method="POST">
        @csrf

        <label>Nama Kelas</label>
        <input
            type="text"
            name="class_name"
            value="{{ old('class_name') }}"
            placeholder="Contoh: X-A"
            required
        >
        @error('class_name')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Tingkat</label>
        <input
            type="text"
            name="grade"
            value="{{ old('grade') }}"
            placeholder="Contoh: X"
            required
        >
        @error('grade')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Tahun Ajaran</label>
        <input
            type="text"
            name="academic_year"
            value="{{ old('academic_year') }}"
            placeholder="Contoh: 2026/2027"
            required
        >
        @error('academic_year')
            <div class="error">{{ $message }}</div>
        @enderror

        <button type="submit">Simpan Data</button>

        <a href="{{ route('admin.classes.index') }}" class="back">
            Kembali
        </a>

    </form>

</div>

</body>
</html>
