
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tambah Data Kelas
        </h2>
    </x-slot>

    <style>
        * {
            box-sizing: border-box;
        }

        .class-create-container {
            max-width: 900px;
            margin: 32px auto 0;
            padding: 30px;
            background: #fff;
            border-radius: 12px;
            color: #333;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .create-heading {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 28px;
            padding-bottom: 22px;
            border-bottom: 1px solid #e5e7eb;
        }

        .create-icon {
            width: 52px;
            height: 52px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            background: #eef3f9;
            color: #263b60;
            border-radius: 10px;
            font-size: 23px;
        }

        .create-title {
            font-size: 23px;
            font-weight: bold;
            color: #263b60;
            margin-bottom: 7px;
        }

        .create-description {
            font-size: 14px;
            color: #777;
            line-height: 1.5;
        }

        .create-section {
            padding: 23px;
            background: #fafbfc;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
        }

        .create-section-title {
            font-size: 16px;
            font-weight: bold;
            color: #263b60;
            margin-bottom: 6px;
        }

        .create-section-description {
            font-size: 13px;
            color: #777;
            margin-bottom: 23px;
        }

        .class-form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .form-group {
            margin-bottom: 5px;
        }

        .form-group label {
            display: block;
            margin-bottom: 9px;
            font-size: 14px;
            font-weight: bold;
            color: #374151;
        }

        .required-mark {
            color: #dc3545;
        }

        .form-control {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            background: #fff;
            color: #333;
            font-size: 14px;
            outline: none;
            transition: 0.2s;
        }

        .form-control::placeholder {
            color: #a0a0a0;
        }

        .form-control:focus {
            border-color: #315b96;
            box-shadow: 0 0 0 3px rgba(49, 91, 150, 0.1);
        }

        .form-error {
            color: #dc3545;
            font-size: 12px;
            margin-top: 7px;
        }

        .create-note {
            display: flex;
            gap: 12px;
            align-items: flex-start;
            padding: 15px 17px;
            margin-top: 22px;
            background: #eef3f9;
            border-left: 4px solid #315b96;
            border-radius: 6px;
            color: #52647d;
            font-size: 13px;
            line-height: 1.6;
        }

        .create-note-icon {
            font-size: 17px;
            flex-shrink: 0;
        }

        .create-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 27px;
            padding-top: 22px;
            border-top: 1px solid #e5e7eb;
        }

        .create-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 11px 20px;
            border: none;
            border-radius: 6px;
            color: white;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-back {
            background: #64748b;
        }

        .btn-back:hover {
            background: #475569;
        }

        .btn-save {
            background: #198754;
        }

        .btn-save:hover {
            background: #146c43;
        }

        @media (max-width: 600px) {
            .class-create-container {
                margin: 20px 15px 0;
                padding: 20px;
            }

            .create-heading {
                align-items: flex-start;
            }

            .create-title {
                font-size: 20px;
            }

            .create-section {
                padding: 17px;
            }

            .class-form-grid {
                grid-template-columns: 1fr;
                gap: 18px;
            }

            .create-actions {
                flex-direction: column-reverse;
            }

            .create-btn {
                width: 100%;
            }
        }
    </style>

    <div class="py-6">
        <div class="class-create-container">

            <div class="create-heading">
                <div class="create-icon">＋</div>

                <div>
                    <h2 class="create-title">Tambah Informasi Kelas</h2>
                    <p class="create-description">
                        Masukkan informasi kelas baru melalui formulir berikut.
                        Pastikan seluruh data sudah sesuai.
                    </p>
                </div>
            </div>

            <form action="{{ route('admin.classes.store') }}" method="POST">
                @csrf

                <div class="create-section">

                    <h3 class="create-section-title">
                        Informasi Akademik
                    </h3>

                    <p class="create-section-description">
                        Lengkapi informasi dasar kelas yang akan ditambahkan.
                    </p>

                    <div class="class-form-grid">

                        <div class="form-group">
                            <label for="class_name">
                                Nama Kelas <span class="required-mark">*</span>
                            </label>

                            <input
                                type="text"
                                id="class_name"
                                name="class_name"
                                class="form-control"
                                value="{{ old('class_name') }}"
                                placeholder="Contoh: X IPA 1"
                                required
                            >

                            @error('class_name')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="grade">
                                Tingkat <span class="required-mark">*</span>
                            </label>

                            <input
                                type="text"
                                id="grade"
                                name="grade"
                                class="form-control"
                                value="{{ old('grade') }}"
                                placeholder="Contoh: X"
                                required
                            >

                            @error('grade')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="academic_year">
                                Tahun Ajaran <span class="required-mark">*</span>
                            </label>

                            <input
                                type="text"
                                id="academic_year"
                                name="academic_year"
                                class="form-control"
                                value="{{ old('academic_year') }}"
                                placeholder="Contoh: 2026/2027"
                                required
                            >

                            @error('academic_year')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>
                </div>

                <div class="create-note">
                    <span class="create-note-icon">ⓘ</span>
                    <span>
                        Pastikan nama kelas, tingkat, dan tahun ajaran sudah
                        benar sebelum menyimpan. Data kelas yang ditambahkan
                        akan digunakan dalam pengelolaan data akademik.
                    </span>
                </div>

                <div class="create-actions">
                    <a href="{{ route('admin.classes.index') }}"
                       class="create-btn btn-back">
                        Kembali
                    </a>

                    <button type="submit" class="create-btn btn-save">
                        Simpan Data
                    </button>
                </div>

            </form>
        </div>
    </div>
</x-app-layout>
