
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mata Pelajaran - SIAKAD</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; padding: 30px; }
        .container { max-width: 1100px; margin: auto; background: white; padding: 25px; border-radius: 10px; }
        h2 { color: #263b60; }
        .toolbar { display: flex; justify-content: space-between; gap: 10px; margin: 20px 0; }
        input { padding: 10px; border: 1px solid #ccc; border-radius: 5px; }
        button, .btn { padding: 10px 15px; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; color: white; background: #315b96; }
        .add { background: #198754; }
        .edit { background: #e0a800; }
        .delete { background: #dc3545; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; border-bottom: 1px solid #ddd; text-align: left; }
        th { background: #263b60; color: white; }
        .action { display: flex; gap: 5px; }
        .alert { padding: 12px; margin: 10px 0; border-radius: 5px; background: #d1e7dd; }
        .error { background: #f8d7da; }
    </style>
</head>
<body>

<div class="container">
    <h2>Data Mata Pelajaran</h2>
    <p>Kelola data mata pelajaran dalam sistem akademik.</p>

    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert error">{{ session('error') }}</div>
    @endif

    <div class="toolbar">
        <form action="{{ route('subjects.index') }}" method="GET">
            <input type="text" name="search"
                placeholder="Cari kode atau nama mata pelajaran..."
                value="{{ request('search') }}">
            <button type="submit">Cari</button>
        </form>

        <a href="{{ route('subjects.create') }}" class="btn add">
            + Tambah Mata Pelajaran
        </a>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama Mata Pelajaran</th>
                <th>Deskripsi</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($subjects as $subject)
                <tr>
                    <td>{{ $loop->iteration + $subjects->firstItem() - 1 }}</td>
                    <td>{{ $subject->code }}</td>
                    <td>{{ $subject->name }}</td>
                    <td>{{ $subject->description ?? '-' }}</td>
                    <td>
                        <div class="action">
                            <a href="{{ route('subjects.show', $subject->id) }}" class="btn">Detail</a>

                            <a href="{{ route('subjects.edit', $subject->id) }}" class="btn edit">Edit</a>

                            <form action="{{ route('subjects.destroy', $subject->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus mata pelajaran ini?')">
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
                        Belum ada data mata pelajaran.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top:20px;">
        {{ $subjects->links() }}
    </div>

    <a href="{{ route('students.index') }}" class="btn">Kembali ke Data Siswa</a>
</div>

</body>
</html>
