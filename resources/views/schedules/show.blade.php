<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detail Jadwal Pelajaran
        </h2>
    </x-slot>

    <style>

        .schedule-detail-container {
            max-width: 950px;
            margin: 0 auto;
            padding: 32px 20px;
        }

        .schedule-detail-card {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
        }

        .schedule-detail-title {
            color: #263b60;
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 6px;
        }

        .schedule-detail-description {
            color: #6b7280;
            font-size: 14px;
            margin-bottom: 25px;
        }

        .schedule-info-section {
            background: #f8fafc;
            border: 1px solid #e5e7eb;
            border-radius: 9px;
            padding: 22px;
        }

        .schedule-info-heading {
            color: #263b60;
            font-size: 15px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .schedule-info-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .schedule-info-item {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 16px;
        }

        .schedule-info-label {
            display: block;
            color: #6b7280;
            font-size: 12px;
            margin-bottom: 8px;
        }

        .schedule-info-value {
            color: #263b60;
            font-size: 15px;
            font-weight: bold;
            overflow-wrap: anywhere;
        }

        .schedule-detail-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 25px;
        }

        .schedule-detail-button {
            display: inline-block;
            padding: 11px 20px;
            border-radius: 7px;
            font-size: 13px;
            font-weight: bold;
            text-decoration: none;
            transition: 0.2s;
        }

        .schedule-btn-back {
            background: #6b7280;
            color: white;
        }

        .schedule-btn-back:hover {
            background: #4b5563;
        }

        .schedule-btn-edit {
            background: #facc15;
            color: #713f12;
        }

        .schedule-btn-edit:hover {
            background: #eab308;
        }

        @media (max-width: 640px) {
            .schedule-detail-container {
                padding: 20px 12px;
            }

            .schedule-detail-card {
                padding: 20px;
            }

            .schedule-info-section {
                padding: 16px;
            }

            .schedule-info-grid {
                grid-template-columns: 1fr;
            }

            .schedule-detail-actions {
                flex-direction: column-reverse;
            }

            .schedule-detail-button {
                text-align: center;
            }
        }
    </style>

    <div class="schedule-detail-container">
        <div class="schedule-detail-card">

            <h1 class="schedule-detail-title">Informasi Jadwal Pelajaran</h1>

            <p class="schedule-detail-description">
                Berikut merupakan informasi lengkap mengenai jadwal pelajaran yang dipilih.
            </p>

            <div class="schedule-info-section">
                <h3 class="schedule-info-heading">Data Jadwal Pelajaran</h3>

                <div class="schedule-info-grid">

                    <div class="schedule-info-item">
                        <span class="schedule-info-label">Kelas</span>
                        <div class="schedule-info-value">
                            {{ $schedule->schoolClass->class_name }}
                        </div>
                    </div>

                    <div class="schedule-info-item">
                        <span class="schedule-info-label">Mata Pelajaran</span>
                        <div class="schedule-info-value">
                            {{ $schedule->subject->name }}
                        </div>
                    </div>

                    <div class="schedule-info-item">
                        <span class="schedule-info-label">Guru Pengajar</span>
                        <div class="schedule-info-value">
                            {{ $schedule->teacher->name }}
                        </div>
                    </div>

                    <div class="schedule-info-item">
                        <span class="schedule-info-label">Hari</span>
                        <div class="schedule-info-value">
                            {{ $schedule->day }}
                        </div>
                    </div>

                    <div class="schedule-info-item">
                        <span class="schedule-info-label">Waktu Pelaksanaan</span>
                        <div class="schedule-info-value schedule-time-value">
                            {{ substr($schedule->start_time, 0, 5) }}
                            - 
                            {{ substr($schedule->end_time, 0, 5) }}
                        </div>
                    </div>

                    <div class="schedule-info-item">
                        <span class="schedule-info-label">Ruangan</span>
                        <div class="schedule-info-value">
                            {{ $schedule->room ?? '-' }}
                        </div>
                    </div>

                </div>
            </div>

            <div class="schedule-detail-actions">
                <a href="{{ route('admin.schedules.index') }}"
                    class="schedule-detail-button schedule-btn-back">
                    Kembali
                </a>

                <a href="{{ route('admin.schedules.edit', $schedule->id) }}"
                    class="schedule-detail-button schedule-btn-edit">
                    Edit Jadwal
                </a>
            </div>

        </div>
    </div>
</x-app-layout>