
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tambah Mata Pelajaran
        </h2>
    </x-slot>

    <style>
        .subject-create-container {
            max-width: 850px;
            margin: auto;
            padding: 30px 20px;
        }

        .subject-create-card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.06);
        }

        .subject-create-title {
            color: #263b60;
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .subject-create-description {
            color: #777;
            font-size: 14px;
            margin-bottom: 25px;
        }

        .subject-create-group {
            margin-bottom: 20px;
        }

        .subject-create-group label {
            display: block;
            margin-bottom: 8px;
            color: #263b60;
            font-size: 14px;
            font-weight: 600;
        }

        .subject-create-group input,
        .subject-create-group textarea {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #d5dce5;
            border-radius: 7px;
            font-size: 14px;
            outline: none;
            transition: 0.2s;
        }

        .subject-create-group input:focus,
        .subject-create-group textarea:focus {
            border-color: #315b96;
            box-shadow: 0 0 0 3px rgba(49, 91, 150, 0.1);
        }

        .subject-create-group textarea {
            resize: vertical;
            min-height: 120px;
        }

        .subject-create-group input::placeholder,
        .subject-create-group textarea::placeholder {
            color: #aaa;
        }

        .subject-create-error {
            color: #dc3545;
            font-size: 13px;
            margin-top: 6px;
        }

        .subject-create-actions {
            display: flex;
            gap: 10px;
            margin-top: 28px;
            flex-wrap: wrap;
        }

        .subject-create-btn {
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

        .subject-create-btn:hover {
            opacity: 0.88;
            transform: translateY(-1px);
        }

        .subject-create-btn.save {
            background: #198754;
        }

        .subject-create-btn.back {
            background: #6c757d;
        }

        @media (max-width: 600px) {
            .subject-create-container {
                padding: 20px 12px;
            }

            .subject-create-card {
                padding: 22px 18px;
            }

            .subject-create-actions {
                flex-direction: column;
            }

            .subject-create-btn {
                width: 100%;
            }
        }
    </style>

    <div class="subject-create-container">
        <div class="subject-create-card">

            <h3 class="subject-create-title">
                Form Tambah Mata Pelajaran
            </h3>

            <p class="subject-create-description">
                Masukkan informasi mata pelajaran yang akan ditambahkan ke dalam sistem akademik.
            </p>

            <form action="{{ route('admin.subjects.store') }}" method="POST">
                @csrf

                <div class="subject-create-group">
                    <label for="code">Kode Mata Pelajaran</label>
                    <input
                        type="text"
                        id="code"
                        name="code"
                        value="{{ old('code') }}"
                        placeholder="Contoh: MTK001"
                        required
                    >
                    @error('code')
                        <div class="subject-create-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="subject-create-group">
                    <label for="name">Nama Mata Pelajaran</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Contoh: Matematika"
                        required
                    >
                    @error('name')
                        <div class="subject-create-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="subject-create-group">
                    <label for="description">Deskripsi</label>
                    <textarea
                        id="description"
                        name="description"
                        placeholder="Masukkan deskripsi mata pelajaran"
                    >{{ old('description') }}</textarea>
                    @error('description')
                        <div class="subject-create-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="subject-create-actions">
                    <button type="submit" class="subject-create-btn save">
                        Simpan Data
                    </button>

                    <a href="{{ route('admin.subjects.index') }}"
                       class="subject-create-btn back">
                        Kembali
                    </a>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>
