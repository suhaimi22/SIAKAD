
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Data Kelas
        </h2>
    </x-slot>

    <style>
        * {
            box-sizing: border-box;
        }

        body,
        body * {
            font-family: Arial, sans-serif;
        }

        .class-edit-container {
            max-width: 900px;
            margin: 32px auto 0;
            padding: 30px;
            background: #fff;
            border-radius: 12px;
            color: #333;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .edit-heading {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 28px;
            padding-bottom: 22px;
            border-bottom: 1px solid #e5e7eb;
        }

        .edit-icon {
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

        .edit-title {
            font-size: 23px;
            font-weight: bold;
            color: #263b60;
            margin-bottom: 7px;
        }

        .edit-description {
            font-size: 14px;
            color: #777;
            line-height: 1.5;
        }

        .edit-section {
            padding: 23px;
            background: #fafbfc;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
        }

        .edit-section-title {
            font-size: 16px;
            font-weight: bold;
            color: #263b60;
            margin-bottom: 6px;
        }

        .edit-section-description {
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

        .edit-note {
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

        .edit-note-icon {
            font-size: 17px;
            flex-shrink: 0;
        }

        .edit-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 27px;
            padding-top: 22px;
            border-top: 1px solid #e5e7eb;
        }

        .edit-btn {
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
            .class-edit-container {
                margin: 20px 15px 0;
                padding: 20px;
            }

            .edit-heading {
                align-items: flex-start;
            }

            .edit-title {
                font-size: 20px;
            }

            .edit-section {
                padding: 17px;
            }

            .class-form-grid {
                grid-template-columns: 1fr;
                gap: 18px;
            }

            .edit-actions {
                flex-direction: column-reverse;
            }

            .edit-btn {
                width: 100%;
            }
        }
    </style>

    <div class="py-6">
        <div class="class-edit-container">

            <div class="edit-heading">
                <div class="edit-icon">✎</div>

                <div>
                    <h2 class="edit-title">Edit Informasi Kelas</h2>
                    <p class="edit-description">
                        Perbarui informasi kelas melalui formulir berikut.
                        Pastikan seluruh data sudah sesuai.
                    </p>
                </div>
            </div>

            <form action="{{ route('admin.classes.update', $schoolClass->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="edit-section">

                    <h3 class="edit-section-title">
                        Informasi Akademik
                    </h3>

                    <p class="edit-section-description">
                        Lengkapi informasi dasar kelas yang akan diperbarui.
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
                                placeholder="Contoh: X IPA 1"
                                value="{{ old('class_name', $schoolClass->class_name) }}"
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
                                placeholder="Contoh: X"
                                value="{{ old('grade', $schoolClass->grade) }}"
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
                                placeholder="Contoh: 2026/2027"
                                value="{{ old('academic_year', $schoolClass->academic_year) }}"
                                required
                            >

                            @error('academic_year')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>
                </div>

                <div class="edit-note">
                    <span class="edit-note-icon">ⓘ</span>
                    <span>
                        Pastikan nama kelas, tingkat, dan tahun ajaran sudah
                        benar sebelum menyimpan perubahan. Data yang diperbarui
                        akan digunakan dalam sistem informasi akademik.
                    </span>
                </div>

                <div class="edit-actions">
                    <a href="{{ route('admin.classes.index') }}"
                       class="edit-btn btn-back">
                        Kembali
                    </a>

                    <button type="submit" class="edit-btn btn-save">
                        Simpan Perubahan
                    </button>
                </div>

            </form>
        </div>
    </div>
</x-app-layout>
