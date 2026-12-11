<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Data Murid
        </h2>
    </x-slot>

    <style>
        .student-form-container {
            max-width: 850px;
            margin: 32px auto 0;
            padding: 30px;
            background: white;
            border-radius: 10px;
            color: #333;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .form-title {
            font-size: 24px;
            font-weight: bold;
            color: #263b60;
            margin-bottom: 8px;
        }

        .form-description {
            color: #666;
            font-size: 14px;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: bold;
            color: #374151;
            margin-bottom: 8px;
        }

        .form-control {
            width: 100%;
            padding: 11px 14px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
            color: #333;
            outline: none;
        }

        .form-control:focus {
            border-color: #315b96;
            box-shadow: 0 0 0 2px rgba(49, 91, 150, 0.1);
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .form-error {
            color: #dc3545;
            font-size: 12px;
            margin-top: 5px;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
        }

        .form-btn {
            display: inline-block;
            padding: 11px 20px;
            border: none;
            border-radius: 6px;
            color: white;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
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
            .student-form-container {
                margin: 20px 15px 0;
                padding: 20px;
            }

            .form-grid {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .form-actions {
                flex-direction: column;
            }

            .form-btn {
                text-align: center;
            }
        }
    </style>

    <div class="py-6">
        <div class="student-form-container">

            <h2 class="form-title">Edit Data Murid</h2>

            <p class="form-description">
                Perbarui informasi identitas dan akademik murid.
            </p>

            <form action="{{ route('admin.students.update', $student->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="form-grid">

                    <div class="form-group">
                        <label for="nis">Nomor Induk Siswa (NIS)</label>
                        <input
                            type="text"
                            id="nis"
                            name="nis"
                            class="form-control"
                            value="{{ old('nis', $student->nis) }}"
                            required
                        >
                        @error('nis')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="name">Nama Lengkap</label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            class="form-control"
                            value="{{ old('name', $student->name) }}"
                            required
                        >
                        @error('name')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="gender">Jenis Kelamin</label>
                        <select
                            id="gender"
                            name="gender"
                            class="form-control"
                            required
                        >
                            <option value="">Pilih Jenis Kelamin</option>
                            <option value="L" {{ old('gender', $student->gender) == 'L' ? 'selected' : '' }}>
                                Laki-laki
                            </option>
                            <option value="P" {{ old('gender', $student->gender) == 'P' ? 'selected' : '' }}>
                                Perempuan
                            </option>
                        </select>
                        @error('gender')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="birth_date">Tanggal Lahir</label>
                        <input
                            type="date"
                            id="birth_date"
                            name="birth_date"
                            class="form-control"
                            value="{{ old('birth_date', $student->birth_date) }}"
                        >
                        @error('birth_date')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="class_id">Kelas</label>
                        <select
                            id="class_id"
                            name="class_id"
                            class="form-control"
                            required
                        >
                            <option value="">Pilih Kelas</option>

                            @foreach($classes as $class)
                                <option
                                    value="{{ $class->id }}"
                                    {{ old('class_id', $student->class_id) == $class->id ? 'selected' : '' }}
                                >
                                    {{ $class->class_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('class_id')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="status">Status Siswa</label>

                        <select
                            id="status"
                            name="status"
                            class="form-control"
                            required
                        >
                            <option value="aktif" {{ old('status', $student->status) == 'aktif' ? 'selected' : '' }}>
                                Aktif
                            </option>

                            <option value="berhenti" {{ old('status', $student->status) == 'berhenti' ? 'selected' : '' }}>
                                Berhenti
                            </option>

                            <option value="alumni" {{ old('status', $student->status) == 'alumni' ? 'selected' : '' }}>
                                Alumni
                            </option>
                        </select>

                        @error('status')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div> 

                </div>

                <div class="form-group">
                    <label for="address">Alamat</label>
                    <textarea
                        id="address"
                        name="address"
                        class="form-control"
                        rows="4"
                    >{{ old('address', $student->address) }}</textarea>
                    @error('address')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-actions">
                    <a href="{{ route('admin.students.index') }}"
                       class="form-btn btn-back">
                        Kembali
                    </a>

                    <button type="submit" class="form-btn btn-save">
                        Simpan Perubahan
                    </button>
                </div>

            </form>
        </div>
    </div>
</x-app-layout>
