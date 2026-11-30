
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kelas - SIAKAD</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        h2 {
            color: #263b60;
        }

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

        .add {
            background: #198754;
        }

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

        .edit {
            background: #e0a800;
        }

        .delete {
            background: #dc3545;
        }

        .alert {
            padding: 12px;
            margin: 10px 0;
            border-radius: 5px;
            background: #d1e7dd;
        }

        .error {
            background: #f8d7da;
        }
    </style>
</head>
<body>

<div class="container">

    <h2>Data Kelas</h2>
    <p>Kelola data kelas dalam sistem informasi akademik.</p>

    @if(session('success'))
        <div class="alert">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert error">
            {{ session('error') }}
        </div>
    @endif

    <div class="toolbar">

        <form action="{{ route('admin.classes.index') }}" method="GET">
            <input
                type="text"
                name="search"
                placeholder="Cari nama atau tingkat kelas..."
                value="{{ request('search') }}"
            >
            <button type="submit">Cari</button>
        </form>

        <a href="{{ route('admin.classes.create') }}" class="btn add">
            + Tambah Kelas
        </a>

    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Kelas</th>
                <th>Tingkat</th>
                <th>Tahun Ajaran</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($classes as $class)
                <tr>
                    <td>{{ $loop->iteration + $classes->firstItem() - 1 }}</td>
                    <td>{{ $class->class_name }}</td>
                    <td>{{ $class->grade }}</td>
                    <td>{{ $class->academic_year }}</td>
                    <td>
                        <div class="action">
                            <a href="{{ route('admin.classes.show', $class->id) }}"
                               class="btn">Detail</a>

                            <a href="{{ route('admin.classes.edit', $class->id) }}"
                               class="btn edit">Edit</a>

                            <form action="{{ route('admin.classes.destroy', $class->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus kelas ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="delete">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align:center;">
                        Belum ada data kelas.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top:20px;">
        {{ $classes->links() }}
    </div>

</div>

</body>
</html>
