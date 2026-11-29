
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Mata Pelajaran - SIAKAD</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; padding: 30px; }
        .container { max-width: 650px; margin: auto; background: white; padding: 30px; border-radius: 10px; }
        h2 { color: #263b60; }
        label { display: block; margin-top: 18px; margin-bottom: 7px; }
        input, textarea { width: 100%; padding: 12px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 5px; }
        button, .back { padding: 11px 18px; border: none; border-radius: 5px; color: white; text-decoration: none; cursor: pointer; }
        button { background: #198754; margin-top: 25px; }
        .back { background: #6c757d; display: inline-block; margin-top: 25px; }
        .error { color: #dc3545; font-size: 14px; margin-top: 5px; }
    </style>
</head>
<body>

<div class="container">
    <h2>Tambah Mata Pelajaran</h2>
    <p>Masukkan informasi mata pelajaran yang akan ditambahkan.</p>

    <form action="{{ route('subjects.store') }}" method="POST">
        @csrf

        <label>Kode Mata Pelajaran</label>
        <input type="text" name="code" value="{{ old('code') }}"
            placeholder="Contoh: MTK001" required>
        @error('code') <div class="error">{{ $message }}</div> @enderror

        <label>Nama Mata Pelajaran</label>
        <input type="text" name="name" value="{{ old('name') }}"
            placeholder="Contoh: Matematika" required>
        @error('name') <div class="error">{{ $message }}</div> @enderror

        <label>Deskripsi</label>
        <textarea name="description" rows="4"
            placeholder="Masukkan deskripsi mata pelajaran">{{ old('description') }}</textarea>
        @error('description') <div class="error">{{ $message }}</div> @enderror

        <button type="submit">Simpan Data</button>
        <a href="{{ route('subjects.index') }}" class="back">Kembali</a>
    </form>
</div>

</body>
</html>
