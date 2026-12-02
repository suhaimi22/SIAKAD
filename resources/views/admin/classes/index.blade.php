<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Kelola Data Kelas
        </h2>
    </x-slot>

    <style>

        .class-container {
            max-width: 1100px;
            margin: 32px auto 0;
            padding: 25px;
            background: white;
            border-radius: 10px;
            font-size: 14px;
            color: #333;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .class-title {
            font-size: 24px;
            font-weight: bold;
            color: #263b60;
            margin-bottom: 8px;
        }

        .class-description {
            color: #666;
            font-size: 14px;
            margin-bottom: 25px;
        }

        .class-toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }

        .class-search {
            display: flex;
            gap: 8px;
        }

        .class-search input {
            width: 280px;
            padding: 11px 14px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
            outline: none;
        }

        .class-search input:focus {
            border-color: #315b96;
            box-shadow: 0 0 0 2px rgba(49, 91, 150, 0.1);
        }

        .class-search input::placeholder {
            color: #999;
        }

        .class-section-title {
            font-size: 17px;
            font-weight: bold;
            color: #263b60;
        }

        .class-table {
            width: 100%;
            border-collapse: collapse;
        }

        .class-table th {
            background: #263b60;
            color: white;
            padding: 13px 12px;
            text-align: center;
            font-size: 14px;
            font-weight: bold;
            border: 1px solid #263b60;
        }

        .class-table td {
            padding: 12px;
            text-align: center;
            border: 1px solid #ddd;
            font-size: 14px;
            color: #444;
        }

        .class-table tbody tr:nth-child(even) {
            background: #f8fafc;
        }

        .class-table tbody tr:hover {
            background: #eef3f9;
        }

        .class-actions {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 7px;
        }

        .class-btn {
            display: inline-block;
            padding: 8px 14px;
            border: none;
            border-radius: 6px;
            color: white;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-search {
            background: #315b96;
        }

        .btn-search:hover {
            background: #263b60;
        }

        .btn-back {
            background: #6c757d;
        }

        .btn-back:hover {
            background: #5a6268;
        }

        .class-toolbar-actions .class-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 42px;
            padding: 0 18px;
            box-sizing: border-box;
            line-height: 1;
            text-align: center;
            font-size: 14px;
        }

        .btn-add {
            background: #198754;
            padding: 11px 18px;
            font-size: 14px;
        }

        .btn-add:hover {
            background: #146c43;
        }

        .btn-detail {
            background: #2563eb;
        }

        .btn-detail:hover {
            background: #1d4ed8;
        }

        .btn-edit {
            background: #e0a800;
        }

        .btn-edit:hover {
            background: #c69500;
        }

        .btn-delete {
            background: #dc3545;
        }

        .btn-delete:hover {
            background: #bb2d3b;
        }

        .class-alert {
            padding: 12px 15px;
            margin-bottom: 18px;
            border-radius: 6px;
            font-size: 14px;
        }

        .alert-success {
            background: #d1e7dd;
            color: #0f5132;
        }

        .alert-error {
            background: #f8d7da;
            color: #842029;
        }

        .class-empty {
            padding: 20px !important;
            color: #777 !important;
        }

        .class-pagination {
            margin-top: 20px;
        }

        @media (max-width: 768px) {
            .class-container {
                margin: 20px 15px 0;
                padding: 18px;
            }

            .class-toolbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .class-search {
                width: 100%;
            }

            .class-search input {
                width: 100%;
            }

            .class-actions {
                flex-wrap: wrap;
            }
        }
    </style>

    <div class="py-6">
        <div class="class-container">

            <h2 class="class-title">Data Kelas</h2>

            <p class="class-description">
                Kelola data kelas dalam sistem informasi akademik.
            </p>

            @if(session('success'))
                <div class="class-alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="class-alert alert-error">
                    {{ session('error') }}
                </div>
            @endif

            <div class="class-toolbar">

                <form action="{{ route('admin.classes.index') }}"
                    method="GET"
                    class="class-search">

                    <input
                        type="text"
                        name="search"
                        placeholder="Cari nama atau tingkat kelas..."
                        value="{{ request('search') }}"
                    >

                    <button type="submit" class="class-btn btn-search">
                        Cari
                    </button>
                </form>

                <div class="class-toolbar-actions">
                    <a href="{{ route('admin.dashboard') }}"
                    class="class-btn btn-back">
                        Kembali
                    </a>

                    <a href="{{ route('admin.classes.create') }}"
                    class="class-btn btn-add">
                        + Tambah Kelas
                    </a>
                </div>

            </div>

            <div class="class-section-title" style="margin-bottom: 15px;">
                Daftar Data Kelas
            </div>

            <div style="overflow-x: auto;">
                <table class="class-table">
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
                                <td>
                                    {{ $loop->iteration + $classes->firstItem() - 1 }}
                                </td>

                                <td>{{ $class->class_name }}</td>

                                <td>{{ $class->grade }}</td>

                                <td>{{ $class->academic_year }}</td>

                                <td>
                                    <div class="class-actions">

                                        <a href="{{ route('admin.classes.show', $class->id) }}"
                                           class="class-btn btn-detail">
                                            Detail
                                        </a>

                                        <a href="{{ route('admin.classes.edit', $class->id) }}"
                                           class="class-btn btn-edit">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.classes.destroy', $class->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus kelas ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="class-btn btn-delete">
                                                Hapus
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="class-empty">
                                    Belum ada data kelas.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="class-pagination">
                {{ $classes->links() }}
            </div>

        </div>
    </div>
</x-app-layout>
