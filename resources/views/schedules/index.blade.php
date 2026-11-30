 
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Data Jadwal Pelajaran
        </h2>
    </x-slot>

    <style>

        .schedule-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 32px 20px;
        }

        .schedule-card {
            background: white;
            border-radius: 12px;
            padding: 28px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
        }

        .schedule-title {
            color: #263b60;
            font-size: 22px;
            font-weight: bold;
        }

        .schedule-description {
            color: #6b7280;
            font-size: 14px;
            margin-top: 6px;
        }

        .schedule-button {
            display: inline-block;
            padding: 10px 16px;
            border-radius: 7px;
            font-size: 13px;
            font-weight: bold;
            text-decoration: none;
            transition: 0.2s;
        }

        .btn-add {
            background: #198754;
            color: white;
        }

        .btn-add:hover {
            background: #146c43;
        }

        .btn-back {
            background: #6b7280;
            color: white;
        }

        .btn-back:hover {
            background: #4b5563;
        }

        .schedule-search {
            display: flex;
            gap: 10px;
            margin: 24px 0;
            flex-wrap: wrap;
        }

        .schedule-search input {
            flex: 1;
            min-width: 220px;
            padding: 10px 13px;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            font-size: 13px;
        }

        .schedule-search input:focus {
            outline: none;
            border-color: #263b60;
            box-shadow: 0 0 0 2px rgba(38, 59, 96, 0.1);
        }

        .btn-search {
            background: #263b60;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 7px;
            cursor: pointer;
            font-size: 13px;
            font-weight: bold;
        }

        .btn-search:hover {
            background: #1b2b48;
        }

        .btn-reset {
            color: #6b7280;
            text-decoration: none;
            padding: 10px 12px;
            font-size: 13px;
        }

        .schedule-table-wrapper {
            overflow-x: auto;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
        }

        .schedule-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 900px;
        }

        .schedule-table thead {
            background: #263b60;
            color: white;
        }

        .schedule-table th {
            padding: 14px 12px;
            font-size: 12px;
            font-weight: bold;
            text-align: left;
            white-space: nowrap;
        }

        .schedule-table td {
            padding: 13px 12px;
            font-size: 13px;
            color: #374151;
            border-bottom: 1px solid #e5e7eb;
        }

        .schedule-table tbody tr:hover {
            background: #f8fafc;
        }

        .schedule-table tbody tr:last-child td {
            border-bottom: none;
        }

        .schedule-actions {
            display: flex;
            gap: 6px;
            align-items: center;
        }

        .btn-detail,
        .btn-edit,
        .btn-delete {
            padding: 7px 10px;
            border: none;
            border-radius: 5px;
            font-size: 11px;
            font-weight: bold;
            text-decoration: none;
            cursor: pointer;
        }

        .btn-detail {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .btn-edit {
            background: #fef3c7;
            color: #92400e;
        }

        .btn-delete {
            background: #fee2e2;
            color: #b91c1c;
        }

        .btn-detail:hover {
            background: #bfdbfe;
        }

        .btn-edit:hover {
            background: #fde68a;
        }

        .btn-delete:hover {
            background: #fecaca;
        }

        .schedule-alert {
            padding: 12px 15px;
            border-radius: 7px;
            margin-top: 18px;
            font-size: 13px;
        }

        .alert-success {
            background: #d1fae5;
            color: #065f46;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
        }

        .schedule-empty {
            text-align: center !important;
            padding: 35px !important;
            color: #9ca3af !important;
        }

        .schedule-pagination {
            margin-top: 22px;
        }

        @media (max-width: 640px) {
            .schedule-container {
                padding: 20px 12px;
            }

            .schedule-card {
                padding: 18px;
            }

            .schedule-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .schedule-search {
                flex-direction: column;
            }

            .schedule-search input {
                width: 100%;
            }
        }
    </style>

    <div class="schedule-container">
        <div class="schedule-card">

            <div class="schedule-header flex justify-between items-center gap-4 flex-wrap">
                <div>
                    <h1 class="schedule-title">Kelola Jadwal Pelajaran</h1>
                    <p class="schedule-description">
                        Kelola informasi jadwal pelajaran, guru, kelas, dan ruangan.
                    </p>
                </div>

                <div class="flex gap-2 flex-wrap">
                    <a href="{{ route('admin.students.index') }}" class="schedule-button btn-back">
                        Kembali
                    </a>

                    <a href="{{ route('admin.schedules.create') }}" class="schedule-button btn-add">
                        + Tambah Jadwal
                    </a>
                </div>
            </div>

            @if(session('success'))
                <div class="schedule-alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="schedule-alert alert-error">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('admin.schedules.index') }}" method="GET" class="schedule-search">
                <input
                    type="text"
                    name="search"
                    placeholder="Cari kelas, mata pelajaran, atau guru..."
                    value="{{ request('search') }}"
                >

                <button type="submit" class="btn-search">Cari</button>

                <a href="{{ route('admin.schedules.index') }}" class="btn-reset">
                    Reset
                </a>
            </form>

            <div class="schedule-table-wrapper">
                <table class="schedule-table">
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
                                <td>
                                    {{ substr($schedule->start_time, 0, 5) }}
                                    -
                                    {{ substr($schedule->end_time, 0, 5) }}
                                </td>
                                <td>{{ $schedule->room ?? '-' }}</td>
                                <td>
                                    <div class="schedule-actions">
                                        <a href="{{ route('admin.schedules.show', $schedule->id) }}"
                                            class="btn-detail">
                                            Detail
                                        </a>

                                        <a href="{{ route('admin.schedules.edit', $schedule->id) }}"
                                            class="btn-edit">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.schedules.destroy', $schedule->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus jadwal ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn-delete">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="schedule-empty">
                                    Belum ada data jadwal pelajaran.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="schedule-pagination">
                {{ $schedules->links() }}
            </div>

        </div>
    </div>
</x-app-layout>