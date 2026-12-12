<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detail Data Kelas
        </h2>
    </x-slot>

    <style>
        .class-detail-container {
            max-width: 1000px;
            margin: 32px auto 0;
            padding: 30px;
            background: white;
            border-radius: 12px;
            color: #333;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .detail-heading {
            margin-bottom: 25px;
        }

        .detail-title {
            font-size: 24px;
            font-weight: bold;
            color: #263b60;
            margin-bottom: 7px;
        }

        .detail-description {
            color: #777;
            font-size: 14px;
        }

        .class-summary {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-bottom: 30px;
        }

        .summary-card {
            padding: 22px;
            background: #f4f6f9;
            border-radius: 9px;
            border: 1px solid #e5e7eb;
        }

        .summary-label {
            color: #6b7280;
            font-size: 13px;
            margin-bottom: 10px;
        }

        .summary-value {
            color: #263b60;
            font-size: 20px;
            font-weight: bold;
        }

        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .section-title {
            color: #263b60;
            font-size: 18px;
            font-weight: bold;
        }

        .section-count {
            background: #e8eef8;
            color: #263b60;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .student-table-wrapper {
            overflow-x: auto;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            margin-bottom: 30px;
        }

        .student-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        .student-table th {
            background: #263b60;
            color: white;
            padding: 13px 15px;
            text-align: left;
        }

        .student-table td {
            padding: 13px 15px;
            border-bottom: 1px solid #e5e7eb;
        }

        .student-table tbody tr:nth-child(even) {
            background: #f8fafc;
        }

        .student-table tbody tr:last-child td {
            border-bottom: none;
        }

        .student-table tbody tr:hover {
            background: #eef3fa;
        }

        .empty-message {
            padding: 25px;
            text-align: center;
            color: #777;
            background: #f8fafc;
            border: 1px dashed #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            margin-bottom: 30px;
        }

        .schedule-summary {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px;
            background: #f4f6f9;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
        }

        .schedule-label {
            color: #555;
            font-size: 14px;
        }

        .schedule-value {
            color: #263b60;
            font-size: 22px;
            font-weight: bold;
        }

        .detail-actions {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 12px;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
        }

        .detail-btn {
            display: inline-block;
            padding: 11px 20px;
            border-radius: 6px;
            text-decoration: none;
            color: white;
            font-size: 14px;
            font-weight: bold;
            border: none;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-back {
            background: #64748b;
        }

        .btn-back:hover {
            background: #475569;
        }

        .btn-delete {
            background: #dc2626;
        }

        .btn-delete:hover {
            background: #b91c1c;
        }

        @media (max-width: 650px) {
            .class-detail-container {
                margin: 20px 15px 0;
                padding: 20px;
            }

            .class-summary {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .summary-card {
                padding: 17px;
            }

            .section-heading {
                align-items: flex-start;
                gap: 10px;
            }

            .schedule-summary {
                gap: 15px;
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
        <div class="class-detail-container">

            <div class="detail-heading">
                <h2 class="detail-title">Informasi Kelas</h2>
                <p class="detail-description">
                    Informasi lengkap mengenai kelas dan data akademik murid.
                </p>
            </div>

            <div class="class-summary">

                <div class="summary-card">
                    <div class="summary-label">Nama Kelas</div>
                    <div class="summary-value">
                        {{ $schoolClass->class_name }}
                    </div>
                </div>

                <div class="summary-card">
                    <div class="summary-label">Tingkat</div>
                    <div class="summary-value">
                        {{ $schoolClass->grade }}
                    </div>
                </div>

                <div class="summary-card">
                    <div class="summary-label">Tahun Ajaran</div>
                    <div class="summary-value">
                        {{ $schoolClass->academic_year }}
                    </div>
                </div>

            </div>

            <div class="section-heading">
                <h3 class="section-title">Daftar Murid</h3>
                <span class="section-count">
                    {{ $schoolClass->students->count() }} Murid
                </span>
            </div>

            @if($schoolClass->students->count() > 0)
                <div class="student-table-wrapper">
                    <table class="student-table">
                        <thead>
                            <tr>
                                <th style="width: 65px;">No.</th>
                                <th>NIS</th>
                                <th>Nama Murid</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($schoolClass->students as $student)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $student->nis }}</td>
                                    <td>{{ $student->name }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty-message">
                    Belum ada murid yang terdaftar di kelas ini.
                </div>
            @endif

            <div class="section-heading">
                <h3 class="section-title">Jadwal Pelajaran</h3>
            </div>

            <div class="schedule-summary">
                <span class="schedule-label">
                    Total jadwal pelajaran kelas
                </span>

                <span class="schedule-value">
                    {{ $schoolClass->schedules->count() }} Jadwal
                </span>
            </div>

            <div class="detail-actions">
                <a href="{{ route('admin.classes.index') }}"
                   class="detail-btn btn-back">
                    Kembali ke Data Kelas
                </a>

                @if (\Illuminate\Support\Facades\Route::has('admin.classes.destroy'))
                    <form method="POST"
                          action="{{ route('admin.classes.destroy', $schoolClass->id) }}"
                          onsubmit="return confirm('Yakin ingin menghapus data kelas ini? Tindakan ini tidak bisa dibatalkan.');">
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
