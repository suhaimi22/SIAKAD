<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detail Data Murid
        </h2>
    </x-slot>

    <style>
        .detail-container {
            max-width: 900px;
            margin: 35px auto;
            padding: 30px;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.06);
            color: #333;
        }

        .detail-title {
            font-size: 22px;
            font-weight: bold;
            color: #263b60;
            margin-bottom: 8px;
        }

        .detail-description {
            font-size: 14px;
            color: #777;
            margin-bottom: 25px;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .detail-item {
            padding: 16px;
            background: #f8fafc;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
        }

        .detail-label {
            font-size: 13px;
            color: #718096;
            margin-bottom: 8px;
        }

        .detail-value {
            font-size: 15px;
            font-weight: 600;
            color: #263b60;
            overflow-wrap: anywhere;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
        }

        .status-aktif {
            background: #dcfce7;
            color: #166534;
        }

        .status-berhenti {
            background: #fee2e2;
            color: #991b1b;
        }

        .status-alumni {
            background: #dbeafe;
            color: #1e40af;
        }

        .detail-full {
            grid-column: span 2;
        }

        .detail-divider {
            border: none;
            border-top: 1px solid #e5e7eb;
            margin: 25px 0;
        }

        .detail-actions {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 12px;
        }

        .detail-btn {
            display: inline-block;
            padding: 11px 20px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-back {
            background: #64748b;
            color: white;
        }

        .btn-back:hover {
            background: #475569;
        }

        .btn-edit {
            background: #e0a800;
            color: white;
        }

        .btn-edit:hover {
            background: #c69500;
        }

        .btn-delete {
            background: #dc2626;
            color: white;
        }

        .btn-delete:hover {
            background: #b91c1c;
        }

        @media (max-width: 600px) {
            .detail-container {
                margin: 20px 15px;
                padding: 20px;
            }

            .detail-grid {
                grid-template-columns: 1fr;
            }

            .detail-full {
                grid-column: span 1;
            }

            .detail-actions {
                flex-direction: column;
                align-items: stretch;
            }

            .detail-actions form {
                width: 100%;
            }

            .detail-actions form .detail-btn {
                width: 100%;
            }

            .detail-btn {
                text-align: center;
            }
        }
    </style>

    <div class="py-6">
        <div class="detail-container">

            <h2 class="detail-title">Informasi Murid</h2>
            <p class="detail-description">
                Informasi lengkap mengenai identitas dan data akademik murid.
            </p>

            <div class="detail-grid">

                <div class="detail-item">
                    <p class="detail-label">Nomor Induk Siswa (NIS)</p>
                    <p class="detail-value">{{ $student->nis }}</p>
                </div>

                <div class="detail-item">
                    <p class="detail-label">Nama Lengkap</p>
                    <p class="detail-value">{{ $student->name }}</p>
                </div>

                <div class="detail-item">
                    <p class="detail-label">Jenis Kelamin</p>
                    <p class="detail-value">
                        {{ $student->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}
                    </p>
                </div>

                <div class="detail-item">
                    <p class="detail-label">Tanggal Lahir</p>
                    <p class="detail-value">
                        {{ $student->birth_date ? \Carbon\Carbon::parse($student->birth_date)->format('d-m-Y') : '-' }}
                    </p>
                </div>

                <div class="detail-item">
                    <p class="detail-label">Kelas</p>
                    <p class="detail-value">
                        {{ $student->schoolClass->class_name ?? '-' }}
                    </p>
                </div>

                <div class="detail-item">
                    <p class="detail-label">Status Siswa</p>

                    <p class="detail-value">
                        @if($student->status === 'aktif')
                            <span class="status-badge status-aktif">Aktif</span>
                        @elseif($student->status === 'berhenti')
                            <span class="status-badge status-berhenti">Berhenti</span>
                        @elseif($student->status === 'alumni')
                            <span class="status-badge status-alumni">Alumni</span>
                        @else
                            <span class="status-badge">Belum ditentukan</span>
                        @endif
                    </p>
                </div>

                <div class="detail-item detail-full">
                    <p class="detail-label">Alamat</p>
                    <p class="detail-value">{{ $student->address ?? '-' }}</p>
                </div>

            </div>

            <hr class="detail-divider">

            <div class="detail-actions">
                <a href="{{ route('admin.students.index') }}"
                   class="detail-btn btn-back">
                    Kembali
                </a>

                <a href="{{ route('admin.students.edit', $student->id) }}"
                   class="detail-btn btn-edit">
                    Edit Data
                </a>

                @if (\Illuminate\Support\Facades\Route::has('admin.students.destroy'))
                    <form method="POST"
                          action="{{ route('admin.students.destroy', $student->id) }}"
                          onsubmit="return confirm('Yakin ingin menghapus data murid ini? Tindakan ini tidak bisa dibatalkan.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="detail-btn btn-delete">
                            Hapus
                        </button>
                    </form>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
