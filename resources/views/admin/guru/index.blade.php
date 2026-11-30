
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Kelola Akun Guru
        </h2>
    </x-slot>

    <style>
        .guru-container {
            max-width: 1100px;
            margin: 32px auto 0;
            padding: 25px;
            background: white;
            border-radius: 12px;
            color: #333;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .guru-heading {
            margin-bottom: 25px;
        }

        .guru-title {
            font-size: 23px;
            font-weight: bold;
            color: #263b60;
            margin-bottom: 7px;
        }

        .guru-description {
            color: #777;
            font-size: 14px;
        }

        .guru-toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 22px;
        }

        .guru-section-title {
            font-size: 17px;
            font-weight: bold;
            color: #263b60;
        }

        .guru-btn {
            display: inline-block;
            padding: 9px 15px;
            border: none;
            border-radius: 6px;
            color: white;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-add {
            background: #198754;
        }

        .btn-add:hover {
            background: #146c43;
        }

        .btn-edit {
            background: #eab308;
        }

        .btn-edit:hover {
            background: #ca8a04;
        }

        .btn-delete {
            background: #dc3545;
        }

        .btn-delete:hover {
            background: #bb2d3b;
        }

        .guru-alert {
            padding: 13px 16px;
            margin-bottom: 20px;
            border-radius: 7px;
            font-size: 14px;
        }

        .alert-success {
            background: #d1e7dd;
            color: #0f5132;
            border: 1px solid #badbcc;
        }

        .guru-table-wrapper {
            overflow-x: auto;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
        }

        .guru-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        .guru-table th {
            background: #263b60;
            color: white;
            padding: 14px 12px;
            text-align: center;
            white-space: nowrap;
        }

        .guru-table td {
            padding: 13px 12px;
            border-bottom: 1px solid #e5e7eb;
            text-align: center;
        }

        .guru-table tbody tr:nth-child(even) {
            background: #f8fafc;
        }

        .guru-table tbody tr:hover {
            background: #eef3fa;
        }

        .guru-table tbody tr:last-child td {
            border-bottom: none;
        }

        .guru-actions {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
        }

        .guru-empty {
            padding: 25px !important;
            color: #777;
            text-align: center;
        }
        
        .btn-back {
            background: #6c757d;
            margin-top: 22px;
        }

        .guru-toolbar-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-back {
            background: #6c757d;
            margin-top: 0;
        }

        @media (max-width: 650px) {
            .guru-toolbar-actions {
                width: 100%;
            }

            .guru-toolbar-actions .guru-btn {
                flex: 1;
                text-align: center;
            }
        }

        @media (max-width: 650px) {
            .guru-container {
                margin: 20px 15px 0;
                padding: 18px;
            }

            .guru-toolbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .btn-add {
                width: 100%;
                text-align: center;
            }
        }
    </style>

    <div class="py-6">
        <div class="guru-container">

            <div class="guru-heading">
                <h2 class="guru-title">Manajemen Akun Guru</h2>
                <p class="guru-description">
                    Kelola informasi akun dan identitas guru yang terdaftar
                    dalam sistem akademik.
                </p>
            </div>

            @if (session('success'))
                <div class="guru-alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="guru-toolbar">
                
                <h3 class="guru-section-title">Daftar Akun Guru</h3>

                <div class="guru-toolbar-actions">
                    <a href="{{ route('admin.dashboard') }}"
                        class="guru-btn btn-back">
                        Kembali
                    </a>

                    <a href="{{ route('admin.guru.create') }}"
                        class="guru-btn btn-add">
                        + Tambah Guru
                    </a>
                </div>
            </div>

            <div class="guru-table-wrapper">
                <table class="guru-table">
                    <thead>
                        <tr>
                            <th style="width: 65px;">No.</th>
                            <th>Nama Guru</th>
                            <th>NIP</th>
                            <th>Email</th>
                            <th style="width: 180px;">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($gurus as $guru)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>{{ $guru->name }}</td>

                                <td>{{ $guru->teacher?->nip ?? '-' }}</td>

                                <td>{{ $guru->email }}</td>

                                <td>
                                    <div class="guru-actions">

                                        <a href="{{ route('admin.guru.edit', $guru->id) }}"
                                           class="guru-btn btn-edit">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.guru.destroy', $guru->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus akun Guru ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="guru-btn btn-delete">
                                                Hapus
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="guru-empty">
                                    Belum ada akun Guru yang terdaftar.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
</x-app-layout>
