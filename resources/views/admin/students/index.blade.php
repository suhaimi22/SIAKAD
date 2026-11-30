<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Kelola Data Murid
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white p-6 shadow-sm rounded-lg" style="margin-top: 32px;">

                <div class="flex justify-between items-center mb-10">
                    <h3 class="text-lg font-bold">Daftar Data Murid</h3>

                    <a href="{{ route('admin.students.create') }}"
                        style="display:inline-block; background-color:#2563eb; color:#ffffff; padding:10px 18px; border-radius:8px; text-decoration:none; font-weight:bold; margin-bottom: 15px;">
                        + Tambah Murid
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full border-collapse border">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="border p-3 text-center">No</th>
                                <th class="border p-3 text-center">NIS</th>
                                <th class="border p-3 text-center">Nama Murid</th>
                                <th class="border p-3 text-center">Jenis Kelamin</th>
                                <th class="border p-3 text-center">Kelas</th>
                                <th class="border p-3 text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($students as $student)
                                <tr>
                                    <td class="border p-3 text-center">
                                        {{ $loop->iteration }}
                                    </td>

                                    <td class="border p-3 text-center">
                                        {{ $student->nis }}
                                    </td>

                                    <td class="border p-3 text-center">
                                        {{ $student->name }}
                                    </td>

                                    <td class="border p-3 text-center">
                                        {{ $student->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}
                                    </td>

                                    <td class="border p-3 text-center">
                                        {{ $student->schoolClass?->class_name ?? '-' }}
                                    </td>

                                    <td class="border p-3 text-center">
                                        <div class="flex items-center justify-center gap-2">

                                            <a href="{{ route('admin.students.show', $student->id) }}"
                                                style="background-color:#2563eb; color:#ffffff; padding:8px 14px; border-radius:6px; text-decoration:none; font-weight:bold;">
                                                Detail
                                            </a>

                                            <a href="{{ route('admin.students.edit', $student->id) }}"
                                                style="background-color:#eab308; color:#ffffff; padding:8px 14px; border-radius:6px; text-decoration:none; font-weight:bold;">
                                                Edit
                                            </a>

                                            <form action="{{ route('admin.students.destroy', $student->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus data murid ini?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                    style="background-color:#dc2626; color:#ffffff; padding:8px 14px; border:none; border-radius:6px; font-weight:bold; cursor:pointer;">
                                                    Hapus
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="border p-4 text-center text-gray-500">
                                        Belum ada data murid.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
