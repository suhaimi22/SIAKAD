
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa - SIAKAD</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 30px;
        }
        .container {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }
        h2 { color: #263b60; }
        .toolbar {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin: 20px 0;
        }
        input {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button, .btn {
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            color: white;
            background: #315b96;
        }
        .add { background: #198754; }
        .edit { background: #e0a800; }
        .delete { background: #dc3545; }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }
        th {
            background: #263b60;
            color: white;
        }
        .action {
            display: flex;
            gap: 5px;
        }
        .alert {
            padding: 12px;
            margin: 10px 0;
            border-radius: 5px;
            background: #d1e7dd;
        }
        .error { background: #f8d7da; }
    </style>
</head>
<body>

<div class="container">
    <h2>Data Siswa</h2>
    <p>Kelola data siswa dalam sistem informasi akademik.</p>

    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert error">{{ session('error') }}</div>
    @endif

    <div class="toolbar">
        <form action="{{ route('students.index') }}" method="GET">
            <input
                type="text"
                name="search"
                placeholder="Cari NIS atau nama siswa..."
                value="{{ request('search') }}"
            >
            <button type="submit">Cari</button>
        </form>

        <a href="{{ route('students.create') }}" class="btn add">
            + Tambah Siswa
        </a>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>NIS</th>
                <th>Nama Siswa</th>
                <th>Jenis Kelamin</th>
                <th>Kelas</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($students as $student)
                <tr>
                    <td>{{ $loop->iteration + $students->firstItem() - 1 }}</td>
                    <td>{{ $student->nis }}</td>
                    <td>{{ $student->name }}</td>
                    <td>
                        {{ $student->gender == 'L' ? 'Laki-laki' : 'Perempuan' }}
                    </td>
                    <td>{{ $student->schoolClass->class_name }}</td>
                    <td>
                        <div class="action">
                            <a href="{{ route('students.show', $student->id) }}"
                               class="btn">Detail</a>

                            <a href="{{ route('students.edit', $student->id) }}"
                               class="btn edit">Edit</a>

                            <form action="{{ route('students.destroy', $student->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus siswa ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="delete">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center;">
                        Belum ada data siswa.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top:20px;">
        {{ $students->links() }}
    </div>

    <a href="{{ route('classes.index') }}" class="btn">
        Kembali ke Data Kelas
    </a>
</div>

</body>
</html>
