
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Data Guru
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                @if ($errors->any())
                    <div class="mb-4 text-red-600">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.guru.update', $guru->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block mb-2">Nama Guru</label>
                        <input type="text" name="name"
                            value="{{ old('name', $guru->name) }}"
                            class="w-full border-gray-300 rounded-md" required>
                    </div>

                    <div class="mb-4">
                        <label class="block mb-2">NIP</label>
                        <input type="text" name="nip"
                            value="{{ old('nip', $guru->teacher?->nip) }}"
                            class="w-full border-gray-300 rounded-md" required>
                    </div>

                    <div class="mb-4">
                        <label class="block mb-2">Email</label>
                        <input type="email" name="email"
                            value="{{ old('email', $guru->email) }}"
                            class="w-full border-gray-300 rounded-md" required>
                    </div>

                    <div class="mb-4">
                        <label class="block mb-2">Password Baru</label>
                        <input type="password" name="password"
                            class="w-full border-gray-300 rounded-md">
                        <p class="text-sm text-gray-500 mt-1">
                            Kosongkan jika tidak ingin mengubah password.
                        </p>
                    </div>

                    <div class="flex gap-2">
                        <button type="submit"
                            class="px-4 py-2 bg-blue-600 text-white rounded-md">
                            Simpan Perubahan
                        </button>

                        <a href="{{ route('admin.guru.index') }}"
                            class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md">
                            Kembali
                        </a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
