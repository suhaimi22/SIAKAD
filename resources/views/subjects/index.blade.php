
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Data Mata Pelajaran
        </h2>
    </x-slot>
    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mata Pelajaran - SIAKAD</title>

    <style>
        * {
            box-sizing: border-box;
        }

        .subject-container {
            max-width: 1150px;
            margin: auto;
            padding-top: 25px;
        }

        .subject-card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.06);
        }

        .subject-header {
            margin-bottom: 25px;
        }

        .subject-header h2 {
            color: #263b60;
            font-size: 25px;
            margin: 0 0 8px;
        }

        .subject-header p {
            color: #777;
            font-size: 14px;
            margin: 0;
        }

        .subject-alert {
            padding: 13px 16px;
            margin-bottom: 18px;
            border-radius: 7px;
            font-size: 14px;
        }

        .subject-alert.success {
            background: #d1e7dd;
            color: #0f5132;
            border: 1px solid #badbcc;
        }

        .subject-alert.error {
            background: #f8d7da;
            color: #842029;
            border: 1px solid #f5c2c7;
        }

        .subject-toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 22px;
            flex-wrap: wrap;
        }

        .subject-search {
            display: flex;
            gap: 8px;
            flex: 1;
            max-width: 500px;
        }

        .subject-search input {
            width: 100%;
            padding: 11px 14px;
            border: 1px solid #d5dce5;
            border-radius: 7px;
            outline: none;
            font-size: 14px;
            transition: 0.2s;
        }

        .subject-search input:focus {
            border-color: #315b96;
            box-shadow: 0 0 0 3px rgba(49, 91, 150, 0.1);
        }

        .subject-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 9px 13px;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            color: white;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
            white-space: nowrap;
        }

        .subject-btn:hover {
            opacity: 0.88;
            transform: translateY(-1px);
        }

        .subject-btn.search {
            background: #315b96;
        }

        .subject-btn.add {
            background: #198754;
            padding: 11px 16px;
        }

        .subject-btn.detail {
            background: #315b96;
        }

        .subject-btn.edit {
            background: #e0a800;
        }

        .subject-btn.delete {
            background: #dc3545;
        }

        .subject-btn.back {
            background: #6c757d;
        }

        .subject-table-wrapper {
            width: 100%;
            overflow-x: auto;
            border: 1px solid #e5e9ef;
            border-radius: 8px;
        }

        .subject-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        .subject-table th {
            background: #263b60;
            color: white;
            padding: 15px 13px;
            text-align: left;
            font-size: 13px;
            font-weight: 600;
        }

        .subject-table td {
            padding: 14px 13px;
            border-bottom: 1px solid #edf0f4;
            font-size: 13px;
            color: #444;
            vertical-align: middle;
        }

        .subject-table tbody tr:hover {
            background: #f8faff;
        }

        .subject-table tbody tr:last-child td {
            border-bottom: none;
        }

        .subject-code {
            display: inline-block;
            background: #eaf0f8;
            color: #263b60;
            padding: 5px 9px;
            border-radius: 5px;
            font-weight: 600;
            font-size: 12px;
        }

        .subject-name {
            color: #263b60;
            font-weight: 600;
        }

        .subject-description {
            max-width: 250px;
            line-height: 1.5;
            color: #666;
        }

        .subject-action {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .subject-action form {
            margin: 0;
        }

        .subject-empty {
            text-align: center !important;
            padding: 35px !important;
            color: #888 !important;
        }

        .subject-pagination {
            margin-top: 22px;
        }

        @media (max-width: 650px) {
            body {
                padding: 18px 12px;
            }

            .subject-card {
                padding: 20px 15px;
            }

            .subject-header h2 {
                font-size: 21px;
            }

            .subject-toolbar {
                align-items: stretch;
            }

            .subject-search {
                max-width: none;
            }

            .subject-btn.add {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<div class="subject-container">
    <div class="subject-card">

        <div class="subject-header">
            <h2>Data Mata Pelajaran</h2>
            <p>Kelola informasi dan daftar mata pelajaran dalam sistem akademik.</p>
        </div>

        @if(session('success'))
            <div class="subject-alert success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="subject-alert error">
                {{ session('error') }}
            </div>
        @endif

        <div class="subject-toolbar">

            <form action="{{ route('admin.subjects.index') }}"
                method="GET"
                class="subject-search">

                <input
                    type="text"
                    name="search"
                    placeholder="Cari kode atau nama mata pelajaran..."
                    value="{{ request('search') }}"
                >

                <button type="submit" class="subject-btn search">
                    Cari
                </button>
            </form>

            <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                <a href="{{ route('admin.dashboard') }}"
                class="subject-btn back">
                    Kembali
                </a>

                <a href="{{ route('admin.subjects.create') }}"
                class="subject-btn add">
                    + Tambah Mata Pelajaran
                </a>
            </div>


        </div>

        <div class="subject-table-wrapper">
            <table class="subject-table">
                <thead>
                    <tr>
                        <th width="55">No</th>
                        <th width="120">Kode</th>
                        <th>Nama Mata Pelajaran</th>
                        <th>Deskripsi</th>
                        <th width="210">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($subjects as $subject)
                        <tr>
                            <td>{{ $loop->iteration + $subjects->firstItem() - 1 }}</td>

                            <td>
                                <span class="subject-code">
                                    {{ $subject->code }}
                                </span>
                            </td>

                            <td>
                                <span class="subject-name">
                                    {{ $subject->name }}
                                </span>
                            </td>

                            <td>
                                <div class="subject-description">
                                    {{ $subject->description ?? '-' }}
                                </div>
                            </td>

                            <td>
                                <div class="subject-action">

                                    <a href="{{ route('admin.subjects.show', $subject->id) }}"
                                       class="subject-btn detail">
                                        Detail
                                    </a>

                                    <a href="{{ route('admin.subjects.edit', $subject->id) }}"
                                       class="subject-btn edit">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.subjects.destroy', $subject->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus mata pelajaran ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="subject-btn delete">
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="subject-empty">
                                Belum ada data mata pelajaran.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="subject-pagination">
            {{ $subjects->links() }}
        </div>

    </div>
</div>

</x-app-layout>
