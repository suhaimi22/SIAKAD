
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Mata Pelajaran
        </h2>
    </x-slot>

    <style>
        .subject-edit-container {
            max-width: 850px;
            margin: auto;
            padding: 30px 20px;
        }

        .subject-edit-card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.06);
        }

        .subject-edit-title {
            color: #263b60;
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .subject-edit-description {
            color: #777;
            font-size: 14px;
            margin-bottom: 25px;
        }

        .subject-edit-group {
            margin-bottom: 20px;
        }

        .subject-edit-group label {
            display: block;
            margin-bottom: 8px;
            color: #263b60;
            font-size: 14px;
            font-weight: 600;
        }

        .subject-edit-group input,
        .subject-edit-group textarea {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #d5dce5;
            border-radius: 7px;
            font-size: 14px;
            outline: none;
            transition: 0.2s;
        }

        .subject-edit-group input:focus,
        .subject-edit-group textarea:focus {
            border-color: #315b96;
            box-shadow: 0 0 0 3px rgba(49, 91, 150, 0.1);
        }

        .subject-edit-group textarea {
            resize: vertical;
            min-height: 120px;
        }

        .subject-edit-error {
            color: #dc3545;
            font-size: 13px;
            margin-top: 6px;
        }

        .subject-edit-actions {
            display: flex;
            gap: 10px;
            margin-top: 28px;
            flex-wrap: wrap;
        }

        .subject-edit-btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            padding: 11px 20px;
            border: none;
            border-radius: 7px;
            color: white;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: 0.2s;
        }

        .subject-edit-btn:hover {
            opacity: 0.88;
            transform: translateY(-1px);
        }

        .subject-edit-btn.save {
            background: #198754;
        }

        .subject-edit-btn.back {
            background: #6c757d;
        }

        @media (max-width: 600px) {
            .subject-edit-container {
                padding: 20px 12px;
            }

            .subject-edit-card {
                padding: 22px 18px;
            }

            .subject-edit-actions {
                flex-direction: column;
            }

            .subject-edit-btn {
                width: 100%;
            }
        }
    </style>

    <div class="subject-edit-container">
        <div class="subject-edit-card">

            <h3 class="subject-edit-title">
                Form Edit Mata Pelajaran
            </h3>

            <p class="subject-edit-description">
                Perbarui informasi mata pelajaran yang telah terdaftar dalam sistem akademik.
            </p>

            <form action="{{ route('admin.subjects.update', $subject->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="subject-edit-group">
                    <label for="code">Kode Mata Pelajaran</label>
                    <input
                        type="text"
                        id="code"
                        name="code"
                        value="{{ old('code', $subject->code) }}"
                        placeholder="Contoh: MTK001"
                        required
                    >
                    @error('code')
                        <div class="subject-edit-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="subject-edit-group">
                    <label for="name">Nama Mata Pelajaran</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $subject->name) }}"
                        placeholder="Contoh: Matematika"
                        required
                    >
                    @error('name')
                        <div class="subject-edit-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="subject-edit-group">
                    <label for="description">Deskripsi</label>
                    <textarea
                        id="description"
                        name="description"
                        placeholder="Masukkan deskripsi mata pelajaran"
                    >{{ old('description', $subject->description) }}</textarea>
                    @error('description')
                        <div class="subject-edit-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="subject-edit-actions">
                    <button type="submit" class="subject-edit-btn save">
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('admin.subjects.index') }}"
                       class="subject-edit-btn back">
                        Kembali
                    </a>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>
