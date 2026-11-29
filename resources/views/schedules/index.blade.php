
<!DOCTYPE html>
<html>
<head>
    <title>Data Jadwal Pelajaran</title>
</head>
<body>
    <h1>Data Jadwal Pelajaran</h1>

    <a href="{{ route('schedules.create') }}">+ Tambah Jadwal</a>
    <a href="{{ route('students.index') }}">Kembali</a>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    @if($errors->any())
        <p style="color: red;">{{ $errors->first() }}</p>
    @endif

    <form action="{{ route('schedules.index') }}" method="GET">
        <input type="text" name="search" placeholder="Cari kelas, mata pelajaran, atau guru..."
            value="{{ request('search') }}">
        <button type="submit">Cari</button>
        <a href="{{ route('schedules.index') }}">Reset</a>
    </form>

    <br>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>No</th>
                <th>Kelas</th>
                <th>Mata Pelajaran</th>
                <th>Guru</th>
                <th>Hari</th>
                <th>Waktu</th>
                <th>Ruangan</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($schedules as $schedule)
                <tr>
                    <td>{{ $schedules->firstItem() + $loop->index }}</td>
                    <td>{{ $schedule->schoolClass->class_name }}</td>
                    <td>{{ $schedule->subject->name }}</td>
                    <td>{{ $schedule->teacher->name }}</td>
                    <td>{{ $schedule->day }}</td>
                    <td>{{ substr($schedule->start_time, 0, 5) }} - {{ substr($schedule->end_time, 0, 5) }}</td>
                    <td>{{ $schedule->room ?? '-' }}</td>
                    <td>
                        <a href="{{ route('schedules.show', $schedule->id) }}">Detail</a>
                        |
                        <a href="{{ route('schedules.edit', $schedule->id) }}">Edit</a>
                        |
                        <form action="{{ route('schedules.destroy', $schedule->id) }}"
                            method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Yakin ingin menghapus jadwal ini?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">Belum ada data jadwal pelajaran.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <br>
    {{ $schedules->links() }}
</body>
</html>
