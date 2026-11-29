
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Siswa - SIAKAD</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; padding: 30px; }
        .container { max-width: 650px; margin: auto; background: white; padding: 30px; border-radius: 10px; }
        h2 { color: #263b60; }
        label { display: block; margin-top: 18px; margin-bottom: 7px; }
        input, select, textarea { width: 100%; padding: 12px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 5px; }
        button, .back { padding: 11px 18px; border: none; border-radius: 5px; color: white; text-decoration: none; cursor: pointer; }
        button { background: #198754; margin-top: 25px; }
        .back { background: #6c757d; display: inline-block; margin-top: 25px; }
        .error { color: #dc3545; font-size: 14px; margin-top: 5px; }
    </style>
</head>
<body>

<div class="container">
    <h2>Edit Data Siswa</h2>

    <form action="{{ route('students.update', $student->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>NIS</label>
        <input type="text" name="nis"
            value="{{ old('nis', $student->nis) }}" required>
        @error('nis') <div class="error">{{ $message }}</div> @enderror

        <label>Nama Lengkap</label>
        <input type="text" name="name"
            value="{{ old('name', $student->name) }}" required>
        @error('name') <div class="error">{{ $message }}</div> @enderror

        <label>Jenis Kelamin</label>
        <select name="gender" required>
            <option value="L" {{ old('gender', $student->gender) == 'L' ? 'selected' : '' }}>Laki-laki</option>
            <option value="P" {{ old('gender', $student->gender) == 'P' ? 'selected' : '' }}>Perempuan</option>
        </select>
        @error('gender') <div class="error">{{ $message }}</div> @enderror

        <label>Tanggal Lahir</label>
        <input type="date" name="birth_date"
            value="{{ old('birth_date', $student->birth_date) }}">
        @error('birth_date') <div class="error">{{ $message }}</div> @enderror

        <label>Alamat</label>
        <textarea name="address" rows="3">{{ old('address', $student->address) }}</textarea>
        @error('address') <div class="error">{{ $message }}</div> @enderror

        <label>Kelas</label>
        <select name="class_id" required>
            @foreach($classes as $class)
                <option value="{{ $class->id }}"
                    {{ old('class_id', $student->class_id) == $class->id ? 'selected' : '' }}>
                    {{ $class->class_name }} - {{ $class->grade }}
                </option>
            @endforeach
        </select>
        @error('class_id') <div class="error">{{ $message }}</div> @enderror

        <button type="submit">Simpan Perubahan</button>
        <a href="{{ route('students.index') }}" class="back">Kembali</a>
    </form>
</div>

</body>
</html>
