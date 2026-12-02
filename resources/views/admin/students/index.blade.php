
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Kelola Data Murid
        </h2>
    </x-slot>

    <style>
        .student-container {
            max-width: 1100px;
            margin: 32px auto 0;
            padding: 25px;
            background: white;
            border-radius: 10px;
            font-size: 14px;
            color: #333;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .student-title {
            font-size: 24px;
            font-weight: bold;
            color: #263b60;
            margin-bottom: 8px;
        }

        .student-description {
            color: #666;
            font-size: 14px;
            margin-bottom: 25px;
        }

        .student-toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            gap: 12px;
        }

        .student-table {
            width: 100%;
            border-collapse: collapse;
        }

        .student-table th {
            background: #263b60;
            color: white;
            padding: 13px 12px;
            text-align: center;
            font-size: 14px;
            font-weight: bold;
            border: 1px solid #263b60;
        }

        .student-table td {
            padding: 12px;
            text-align: center;
            border: 1px solid #ddd;
            font-size: 14px;
            color: #444;
        }

        .student-toolbar-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-back {
            background: #6c757d;
        }

        .btn-back:hover {
            background: #5a6268;
        }

        .student-table tbody tr:nth-child(even) {
            background: #f8fafc;
        }

        .student-table tbody tr:hover {
            background: #eef3f9;
        }

        .student-actions {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 7px;
        }

        .student-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            line-height: 1;
            box-sizing: border-box;
            padding: 11px 18px;
            border: none;
            border-radius: 6px;
            color: white;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
        }

        .student-toolbar-actions .student-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 42px;
            padding: 0 18px;
            box-sizing: border-box;
            line-height: 1;
            text-align: center;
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

        .student-alert {
            padding: 12px 15px;
            margin-bottom: 18px;
            border-radius: 6px;
            background: #d1e7dd;
            color: #0f5132;
            font-size: 14px;
        }

        .student-empty {
            padding: 20px !important;
            color: #777 !important;
        }

        @media (max-width: 768px) {
            .student-container {
                margin: 20px 15px 0;
                padding: 18px;
            }

            .student-toolbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .student-actions {
                flex-wrap: wrap;
            }
        }
    </style>

    <div class="py-6">
        <div class="student-container">

            <h2 class="student-title">Data Murid</h2>

            <p class="student-description">
                Kelola data identitas dan akademik murid dalam sistem informasi akademik.
            </p>

            @if (session('success'))
                <div class="student-alert">
                    {{ session('success') }}
                </div>
            @endif

            <div class="student-toolbar">
                <h3 style="font-size: 17px; font-weight: bold; color: #263b60;">
                    Daftar Data Murid
                </h3>

                <div class="student-toolbar-actions">
                    <a href="{{ route('admin.dashboard') }}"
                        class="student-btn btn-back">
                        Kembali
                    </a>

                    <a href="{{ route('admin.students.create') }}"
                        class="student-btn btn-add">
                        + Tambah Murid
                    </a>
                </div>
            </div>

            <div style="overflow-x: auto;">
                <table class="student-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIS</th>
                            <th>Nama Murid</th>
                            <th>Jenis Kelamin</th>
                            <th>Kelas</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($students as $student)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>{{ $student->nis }}</td>

                                <td>{{ $student->name }}</td>

                                <td>
                                    {{ $student->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}
                                </td>

                                <td>
                                    {{ $student->schoolClass?->class_name ?? '-' }}
                                </td>

                                <td>
                                    <div class="student-actions">

                                        <a href="{{ route('admin.students.show', $student->id) }}"
                                           class="student-btn btn-detail">
                                            Detail
                                        </a>

                                        <a href="{{ route('admin.students.edit', $student->id) }}"
                                           class="student-btn btn-edit">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.students.destroy', $student->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus data murid ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="student-btn btn-delete">
                                                Hapus
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="student-empty">
                                    Belum ada data murid.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>
