
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detail Mata Pelajaran
        </h2>
    </x-slot>

    <style>
        .subject-detail-container {
            max-width: 950px;
            margin: auto;
            padding: 30px 20px;
        }

        .subject-detail-card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.06);
            margin-bottom: 25px;
        }

        .subject-detail-title {
            color: #263b60;
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .subject-detail-subtitle {
            color: #777;
            font-size: 14px;
            margin-bottom: 25px;
        }

        .subject-info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
        }

        .subject-info-item {
            background: #f4f6f9;
            padding: 18px;
            border-radius: 8px;
            border: 1px solid #e9edf3;
        }

        .subject-info-item.full {
            grid-column: 1 / -1;
        }

        .subject-info-label {
            display: block;
            color: #777;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .subject-info-value {
            color: #263b60;
            font-size: 15px;
            font-weight: 600;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        .subject-code-badge {
            display: inline-block;
            background: #e3ebf7;
            color: #263b60;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 700;
        }

        .subject-schedule-heading {
            color: #263b60;
            font-size: 19px;
            font-weight: 700;
            margin-bottom: 18px;
        }

        .subject-schedule-list {
            display: flex;
            flex-direction: column;
            gap: 13px;
        }

        .subject-schedule-item {
            background: #f8faff;
            border: 1px solid #e5eaf2;
            border-left: 4px solid #315b96;
            padding: 18px;
            border-radius: 7px;
        }

        .subject-schedule-class {
            color: #263b60;
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .subject-schedule-details {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
        }

        .subject-schedule-detail span {
            display: block;
            color: #888;
            font-size: 12px;
            margin-bottom: 5px;
        }

        .subject-schedule-detail strong {
            color: #444;
            font-size: 13px;
            font-weight: 600;
        }

        .subject-schedule-empty {
            background: #f4f6f9;
            padding: 25px;
            border-radius: 8px;
            color: #777;
            text-align: center;
            font-size: 14px;
        }

        .subject-detail-back {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 11px 20px;
            background: #6c757d;
            color: white;
            text-decoration: none;
            border-radius: 7px;
            font-size: 14px;
            font-weight: 600;
            transition: 0.2s;
        }

        .subject-detail-back:hover {
            background: #5a6268;
        }

        @media (max-width: 650px) {
            .subject-detail-container {
                padding: 20px 12px;
            }

            .subject-detail-card {
                padding: 22px 18px;
            }

            .subject-info-grid {
                grid-template-columns: 1fr;
            }

            .subject-info-item.full {
                grid-column: auto;
            }

            .subject-schedule-details {
                grid-template-columns: 1fr;
                gap: 12px;
            }
        }
    </style>

    <div class="subject-detail-container">

        <div class="subject-detail-card">
            <h3 class="subject-detail-title">
                Informasi Mata Pelajaran
            </h3>

            <p class="subject-detail-subtitle">
                Informasi lengkap mengenai mata pelajaran yang terdaftar dalam sistem akademik.
            </p>

            <div class="subject-info-grid">

                <div class="subject-info-item">
                    <span class="subject-info-label">Kode Mata Pelajaran</span>
                    <span class="subject-code-badge">
                        {{ $subject->code }}
                    </span>
                </div>

                <div class="subject-info-item">
                    <span class="subject-info-label">Nama Mata Pelajaran</span>
                    <div class="subject-info-value">
                        {{ $subject->name }}
                    </div>
                </div>

                <div class="subject-info-item full">
                    <span class="subject-info-label">Deskripsi</span>
                    <div class="subject-info-value">
                        {{ $subject->description ?? '-' }}
                    </div>
                </div>

            </div>
        </div>

        <div class="subject-detail-card">
            <h3 class="subject-schedule-heading">
                Jadwal Pengajaran
            </h3>

            @forelse($subject->schedules as $schedule)
                <div class="subject-schedule-list">
                    <div class="subject-schedule-item">

                        <div class="subject-schedule-class">
                            Kelas: {{ $schedule->schoolClass->class_name }}
                        </div>

                        <div class="subject-schedule-details">

                            <div class="subject-schedule-detail">
                                <span>Guru Pengajar</span>
                                <strong>
                                    {{ $schedule->teacher->name }}
                                </strong>
                            </div>

                            <div class="subject-schedule-detail">
                                <span>Hari</span>
                                <strong>
                                    {{ $schedule->day }}
                                </strong>
                            </div>

                            <div class="subject-schedule-detail">
                                <span>Waktu</span>
                                <strong>
                                    {{ $schedule->start_time }} - {{ $schedule->end_time }}
                                </strong>
                            </div>

                        </div>
                    </div>
                </div>
            @empty
                <div class="subject-schedule-empty">
                    Belum ada jadwal pengajaran untuk mata pelajaran ini.
                </div>
            @endforelse
        </div>

        <a href="{{ route('admin.subjects.index') }}"
           class="subject-detail-back">
            ← Kembali ke Data Mata Pelajaran
        </a>

    </div>
</x-app-layout>
