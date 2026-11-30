<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tambah Jadwal Pelajaran
        </h2>
    </x-slot>

    <style>

        .schedule-create-container {
            max-width: 950px;
            margin: 0 auto;
            padding: 32px 20px;
        }

        .schedule-create-card {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
        }

        .schedule-create-title {
            color: #263b60;
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 6px;
        }

        .schedule-create-description {
            color: #6b7280;
            font-size: 14px;
            margin-bottom: 25px;
        }

        .schedule-form-section {
            background: #f8fafc;
            border: 1px solid #e5e7eb;
            border-radius: 9px;
            padding: 22px;
        }

        .schedule-section-title {
            color: #263b60;
            font-size: 15px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .schedule-form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .schedule-form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .schedule-form-group label {
            color: #374151;
            font-size: 13px;
            font-weight: bold;
        }

        .schedule-form-group input,
        .schedule-form-group select {
            width: 100%;
            padding: 11px 13px;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            background: white;
            color: #374151;
            font-size: 13px;
        }

        .schedule-form-group input:focus,
        .schedule-form-group select:focus {
            outline: none;
            border-color: #263b60;
            box-shadow: 0 0 0 2px rgba(38, 59, 96, 0.1);
        }

        .schedule-required {
            color: #dc2626;
        }

        .schedule-error {
            background: #fee2e2;
            color: #991b1b;
            border-radius: 7px;
            padding: 12px 15px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .schedule-form-note {
            color: #6b7280;
            font-size: 12px;
            margin-top: 18px;
        }

        .schedule-form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 25px;
        }

        .schedule-form-button {
            display: inline-block;
            padding: 11px 20px;
            border: none;
            border-radius: 7px;
            font-size: 13px;
            font-weight: bold;
            text-decoration: none;
            cursor: pointer;
            transition: 0.2s;
        }

        .schedule-btn-save {
            background: #198754;
            color: white;
        }

        .schedule-btn-save:hover {
            background: #146c43;
        }

        .schedule-btn-cancel {
            background: #6b7280;
            color: white;
        }

        .schedule-btn-cancel:hover {
            background: #4b5563;
        }

        @media (max-width: 640px) {
            .schedule-create-container {
                padding: 20px 12px;
            }

            .schedule-create-card {
                padding: 20px;
            }

            .schedule-form-section {
                padding: 16px;
            }

            .schedule-form-grid {
                grid-template-columns: 1fr;
            }

            .schedule-form-actions {
                flex-direction: column-reverse;
            }

            .schedule-form-button {
                text-align: center;
            }
        }
    </style>

    <div class="schedule-create-container">
        <div class="schedule-create-card">

            <h1 class="schedule-create-title">Form Tambah Jadwal</h1>

            <p class="schedule-create-description">
                Lengkapi informasi kelas, mata pelajaran, guru, dan waktu pelaksanaan jadwal.
            </p>

            @if($errors->any())
                <div class="schedule-error">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('admin.schedules.store') }}" method="POST">
                @csrf

                <div class="schedule-form-section">
                    <h3 class="schedule-section-title">Informasi Jadwal Pelajaran</h3>

                    <div class="schedule-form-grid">

                        <div class="schedule-form-group">
                            <label for="class_id">
                                Kelas <span class="schedule-required">*</span>
                            </label>

                            <select name="class_id" id="class_id" required>
                                <option value="">-- Pilih Kelas --</option>
                                @foreach($classes as $class)
                                    <option value="{{ $class->id }}"
                                        {{ old('class_id') == $class->id ? 'selected' : '' }}>
                                        {{ $class->class_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="schedule-form-group">
                            <label for="subject_id">
                                Mata Pelajaran <span class="schedule-required">*</span>
                            </label>

                            <select name="subject_id" id="subject_id" required>
                                <option value="">-- Pilih Mata Pelajaran --</option>
                                @foreach($subjects as $subject)
                                    <option value="{{ $subject->id }}"
                                        {{ old('subject_id') == $subject->id ? 'selected' : '' }}>
                                        {{ $subject->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="schedule-form-group">
                            <label for="teacher_id">
                                Guru <span class="schedule-required">*</span>
                            </label>

                            <select name="teacher_id" id="teacher_id" required>
                                <option value="">-- Pilih Guru --</option>
                                @foreach($teachers as $teacher)
                                    <option value="{{ $teacher->id }}"
                                        {{ old('teacher_id') == $teacher->id ? 'selected' : '' }}>
                                        {{ $teacher->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="schedule-form-group">
                            <label for="day">
                                Hari <span class="schedule-required">*</span>
                            </label>

                            <select name="day" id="day" required>
                                <option value="">-- Pilih Hari --</option>
                                @foreach(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'] as $day)
                                    <option value="{{ $day }}"
                                        {{ old('day') == $day ? 'selected' : '' }}>
                                        {{ $day }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="schedule-form-group">
                            <label for="start_time">
                                Jam Mulai <span class="schedule-required">*</span>
                            </label>

                            <input
                                type="time"
                                name="start_time"
                                id="start_time"
                                value="{{ old('start_time') }}"
                                required
                            >
                        </div>

                        <div class="schedule-form-group">
                            <label for="end_time">
                                Jam Selesai <span class="schedule-required">*</span>
                            </label>

                            <input
                                type="time"
                                name="end_time"
                                id="end_time"
                                value="{{ old('end_time') }}"
                                required
                            >
                        </div>

                        <div class="schedule-form-group">
                            <label for="room">Ruangan</label>

                            <input
                                type="text"
                                name="room"
                                id="room"
                                placeholder="Masukkan nama atau nomor ruangan"
                                value="{{ old('room') }}"
                            >
                        </div>

                    </div>

                    <p class="schedule-form-note">
                        <span class="schedule-required">*</span> Wajib diisi.
                        Pastikan informasi jadwal sudah benar sebelum disimpan.
                    </p>
                </div>

                <div class="schedule-form-actions">
                    <a href="{{ route('admin.schedules.index') }}"
                        class="schedule-form-button schedule-btn-cancel">
                        Batal
                    </a>

                    <button type="submit"
                        class="schedule-form-button schedule-btn-save">
                        Simpan Jadwal
                    </button>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>