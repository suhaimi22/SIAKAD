
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tambah Akun Guru
        </h2>
    </x-slot>

    <style>
        .guru-form-container {
            max-width: 850px;
            margin: 32px auto 0;
            padding: 30px;
            background: white;
            border-radius: 12px;
            font-family: Arial, sans-serif;
            color: #333;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .guru-form-heading {
            margin-bottom: 28px;
        }

        .guru-form-title {
            font-size: 24px;
            font-weight: bold;
            color: #263b60;
            margin-bottom: 8px;
        }

        .guru-form-description {
            color: #777;
            font-size: 14px;
            line-height: 1.6;
        }

        .guru-section-title {
            font-size: 16px;
            font-weight: bold;
            color: #263b60;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 1px solid #e5e7eb;
        }

        .guru-form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .guru-form-group {
            margin-bottom: 20px;
        }

        .guru-form-group label {
            display: block;
            margin-bottom: 9px;
            font-size: 14px;
            font-weight: bold;
            color: #374151;
        }

        .guru-form-control {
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

        .guru-form-control:focus {
            border-color: #315b96;
            box-shadow: 0 0 0 3px rgba(49, 91, 150, 0.1);
        }

        .guru-form-control::placeholder {
            color: #a0a7b4;
        }

        .guru-field-error {
            color: #dc3545;
            font-size: 12px;
            margin-top: 6px;
        }

        .guru-error-box {
            padding: 14px 18px;
            margin-bottom: 24px;
            background: #fce8e8;
            color: #b42318;
            border: 1px solid #f5c2c7;
            border-radius: 7px;
            font-size: 13px;
        }

        .guru-error-box ul {
            padding-left: 20px;
            margin-top: 7px;
            list-style: disc;
        }

        .guru-password-note {
            margin-top: 7px;
            color: #777;
            font-size: 12px;
        }

        .guru-form-note {
            padding: 14px 16px;
            background: #f4f6f9;
            border-left: 4px solid #315b96;
            border-radius: 5px;
            color: #64748b;
            font-size: 13px;
            line-height: 1.6;
        }

        .guru-form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 30px;
            padding-top: 22px;
            border-top: 1px solid #e5e7eb;
        }

        .guru-form-btn {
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

        .guru-btn-back {
            background: #64748b;
        }

        .guru-btn-save {
            background: #198754;
        }

        .guru-btn-back:hover {
            background: #475569;
        }

        .guru-btn-save:hover {
            background: #146c43;
        }

        @media (max-width: 600px) {
            .guru-form-container {
                margin: 20px 15px 0;
                padding: 20px;
            }

            .guru-form-grid {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .guru-form-actions {
                flex-direction: column;
            }

            .guru-form-btn {
                text-align: center;
            }
        }
    </style>

    <div class="py-6">
        <div class="guru-form-container">

            <div class="guru-form-heading">
                <h2 class="guru-form-title">Formulir Akun Guru</h2>
                <p class="guru-form-description">
                    Lengkapi informasi identitas dan akun guru untuk
                    mendaftarkan pengguna baru ke dalam sistem SIAKAD.
                </p>
            </div>

            @if ($errors->any())
                <div class="guru-error-box">
                    <strong>Terjadi kesalahan!</strong>
                    <p>Periksa kembali data yang Anda masukkan.</p>

                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <h3 class="guru-section-title">Informasi Identitas Guru</h3>

            <form action="{{ route('admin.guru.store') }}" method="POST">
                @csrf

                <div class="guru-form-grid">

                    <div class="guru-form-group">
                        <label for="name">Nama Lengkap Guru</label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            class="guru-form-control"
                            placeholder="Masukkan nama lengkap"
                            value="{{ old('name') }}"
                            required
                        >

                        @error('name')
                            <p class="guru-field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="guru-form-group">
                        <label for="nip">Nomor Induk Pegawai (NIP)</label>
                        <input
                            type="text"
                            id="nip"
                            name="nip"
                            class="guru-form-control"
                            placeholder="Masukkan NIP"
                            value="{{ old('nip') }}"
                            required
                        >

                        @error('nip')
                            <p class="guru-field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="guru-form-group">
                        <label for="email">Alamat Email</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="guru-form-control"
                            placeholder="contoh@email.com"
                            value="{{ old('email') }}"
                            required
                        >

                        @error('email')
                            <p class="guru-field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="guru-form-group">
                        <label for="password">Password Akun</label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="guru-form-control"
                            placeholder="Masukkan password"
                            required
                        >

                        <p class="guru-password-note">
                            Password minimal 8 karakter.
                        </p>

                        @error('password')
                            <p class="guru-field-error">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                <div class="guru-form-note">
                    Pastikan nama, NIP, dan alamat email sudah benar.
                    Informasi tersebut akan digunakan sebagai identitas
                    akun guru dalam sistem akademik.
                </div>

                <div class="guru-form-actions">
                    <a href="{{ route('admin.guru.index') }}"
                       class="guru-form-btn guru-btn-back">
                        Kembali
                    </a>

                    <button type="submit"
                            class="guru-form-btn guru-btn-save">
                        Simpan Akun Guru
                    </button>
                </div>

            </form>
        </div>
    </div>
</x-app-layout>
