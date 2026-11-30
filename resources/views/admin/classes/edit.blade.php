
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Data Kelas
        </h2>
    </x-slot>

    <style>
        .class-edit-container {
            max-width: 850px;
            margin: 32px auto 0;
            padding: 30px;
            background: white;
            border-radius: 12px;
            font-family: Arial, sans-serif;
            color: #333;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .edit-heading {
            margin-bottom: 28px;
        }

        .edit-title {
            font-size: 24px;
            font-weight: bold;
            color: #263b60;
            margin-bottom: 8px;
        }

        .edit-description {
            font-size: 14px;
            color: #777;
        }

        .edit-section-title {
            font-size: 16px;
            font-weight: bold;
            color: #263b60;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 1px solid #e5e7eb;
        }

        .class-form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 9px;
            font-size: 14px;
            font-weight: bold;
            color: #374151;
        }

        .form-control {
            width: 100%;
            padding: 12px 14px;
            box-sizing: border-box;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            background: #fff;
            color: #333;
            font-size: 14px;
            outline: none;
            transition: 0.2s;
        }

        .form-control:focus {
            border-color: #315b96;
            box-shadow: 0 0 0 3px rgba(49, 91, 150, 0.1);
        }

        .form-error {
            color: #dc3545;
            font-size: 12px;
            margin-top: 6px;
        }

        .edit-note {
            padding: 14px 16px;
            background: #f4f6f9;
            border-left: 4px solid #315b96;
            border-radius: 5px;
            color: #64748b;
            font-size: 13px;
            line-height: 1.6;
            margin-top: 5px;
        }

        .edit-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 30px;
            padding-top: 22px;
            border-top: 1px solid #e5e7eb;
        }

        .edit-btn {
            display: inline-block;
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

        .btn-save {
            background: #198754;
        }

        .btn-back:hover {
            background: #475569;
        }

        .btn-save:hover {
            background: #146c43;
        }

        @media (max-width: 600px) {
            .class-edit-container {
                margin: 20px 15px 0;
                padding: 20px;
            }

            .class-form-grid {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .edit-actions {
                flex-direction: column;
            }

            .edit-btn {
                text-align: center;
            }
        }
    </style>

    <div class="py-6">
        <div class="class-edit-container">

            <div class="edit-heading">
                <h2 class="edit-title">Edit Informasi Kelas</h2>
                <p class="edit-description">
                    Perbarui informasi kelas dengan mengisi formulir berikut.
                </p>
            </div>

            <h3 class="edit-section-title">Informasi Akademik</h3>

            <form action="{{ route('admin.classes.update', $schoolClass->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="class-form-grid">

                    <div class="form-group">
                        <label for="class_name">Nama Kelas</label>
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
                        <label for="grade">Tingkat</label>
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
                        <label for="academic_year">Tahun Ajaran</label>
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

                <div class="edit-note">
                    Pastikan nama kelas, tingkat, dan tahun ajaran sudah benar
                    sebelum menyimpan perubahan.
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
