
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Kelola Data Kelas
        </h2>
    </x-slot>

    <style>
        .container {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        .toolbar {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin: 20px 0;
            
        }

        .action {
            display: flex;
            gap: 5px;
        }

        .btn {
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

        .container {
            max-width: 1100px;
            margin: 32px auto 0;
            background: white;
            padding: 25px;
            border-radius: 10px;
            font-family: Arial, sans-serif;
            font-size: 14px;
            color: #333;
        }

        .container h2 {
            font-size: 24px;
            font-weight: bold;
            color: #263b60;
            margin-bottom: 10px;
        }

        .container p {
            font-size: 14px;
            color: #555;
        }

        .container input {
            font-size: 12px;
            padding: 12px 16px;
            border: 0.5px solid #ccc;
            border-radius: 5px;
            width: 200px;
        }

        .container button,
        .container .btn {
            font-size: 14px;
        }

        .container table {
            font-size: 14px;
        }
    </style>

    <div class="py-8">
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
                    <button type="submit" class="btn">Cari</button>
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
                                    <a href="{{ route('admin.classes.show', $class->id) }}" class="btn">Detail</a>
                                    <a href="{{ route('admin.classes.edit', $class->id) }}" class="btn edit">Edit</a>

                                    <form action="{{ route('admin.classes.destroy', $class->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus kelas ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn delete">Hapus</button>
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
    </div>
</x-app-layout>