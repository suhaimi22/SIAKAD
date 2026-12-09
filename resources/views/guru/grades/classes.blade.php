<x-app-layout>

    <x-slot name="header">
        <div>
            <h2 class="text-xl font-bold text-gray-900">
                Pengelolaan Nilai Siswa
            </h2>
            <p class="text-sm text-gray-600 mt-1">
                Pilih kelas untuk melihat dan mengelola rekap nilai siswa.
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Tombol Kembali --}}
            <div class="mb-6">
                <a href="{{ route('guru.grades.index') }}"
                   class="inline-flex items-center gap-2 px-5 py-3
                          rounded-lg text-sm font-bold text-white
                          shadow-sm transition hover:bg-blue-900"
                   style="background-color: #1e40af;">

                    <span class="text-lg">←</span>
                    Kembali ke Mata Pelajaran
                </a>
            </div>

            {{-- Identitas Mata Pelajaran --}}
            <div class="rounded-2xl p-6 md:p-8 mb-7 shadow-sm"
                 style="background: linear-gradient(120deg, #172554, #1e40af);">

                <div class="flex items-center gap-4">

                    <div class="w-14 h-14 rounded-xl flex-shrink-0
                                flex items-center justify-center"
                         style="background-color: rgba(255,255,255,0.15);">

                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="w-8 h-8"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="#ffffff"
                             stroke-width="1.5">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M12 6.253v13m0-13C10.832 5.477
                                  9.246 5 7.5 5S4.168 5.477 3 6.253v13
                                  C4.168 18.477 5.754 18 7.5 18
                                  s3.332.477 4.5 1.253m0-13
                                  C13.168 5.477 14.754 5 16.5 5
                                  s3.332.477 4.5 1.253v13
                                  C19.832 18.477 18.246 18
                                  16.5 18s-3.332.477-4.5 1.253"/>
                        </svg>

                    </div>

                    <div class="min-w-0">
                        <p class="text-xs font-bold tracking-widest mb-1"
                           style="color: #bfdbfe;">
                            MATA PELAJARAN
                        </p>

                        <h3 class="text-2xl font-bold text-white">
                            {{ $subject->name }}
                        </h3>

                        <p class="text-sm mt-1"
                           style="color: #dbeafe;">
                            Daftar kelas yang Anda ampu
                        </p>
                    </div>

                </div>
            </div>

            {{-- Notifikasi --}}
            @if (session('success'))
                <div class="rounded-xl p-4 mb-5 text-sm font-medium"
                     style="background-color: #dcfce7;
                            border: 1px solid #86efac;
                            color: #166534;">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="rounded-xl p-4 mb-5"
                     style="background-color: #fee2e2;
                            border: 1px solid #fecaca;
                            color: #991b1b;">

                    <p class="font-bold text-sm mb-2">
                        Terdapat kesalahan:
                    </p>

                    <ul class="list-disc pl-5 text-sm space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                </div>
            @endif

            {{-- Petunjuk --}}
            <div class="mt-6 rounded-xl p-5 mb-8 flex items-start gap-3"
                 style="background-color: #eff6ff;
                        border: 1px solid #bfdbfe;">

                <div class="w-10 h-10 rounded-lg flex-shrink-0
                            flex items-center justify-center"
                     style="background-color: #dbeafe;">

                    <span class="text-xl font-bold"
                          style="color: #1d4ed8;">i</span>
                </div>

                <div>
                    <h4 class="text-sm font-bold text-blue-950">
                        Petunjuk Penggunaan
                    </h4>

                    <p class="text-sm mt-1 leading-relaxed text-blue-900">
                        Tekan kartu semester dan tahun ajaran untuk
                        membuka halaman rekap nilai. Di halaman tersebut,
                        Anda dapat mengelola komponen penilaian,
                        memasukkan nilai, dan melakukan finalisasi.
                    </p>
                </div>

            </div>

            {{-- Judul Daftar Kelas --}}
            <div class="flex flex-col sm:flex-row sm:items-end
                        sm:justify-between gap-3 mb-5">

                <div>
                    <h3 class="text-xl font-bold text-gray-900">
                        Daftar Kelas
                    </h3>

                    <p class="text-sm text-gray-600 mt-1">
                        Pilih kelompok penilaian yang ingin dikelola.
                    </p>
                </div>

                <span class="inline-flex items-center w-fit px-4 py-2
                             rounded-lg text-sm font-bold"
                      style="background-color: #e2e8f0;
                             color: #334155;">
                    {{ $classGroups->count() }} Kelas
                </span>

            </div>

            {{-- Daftar Kelas --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                @forelse ($classGroups as $item)

                    <div class="rounded-2xl overflow-hidden bg-white
                                shadow-sm"
                         style="border: 1px solid #cbd5e1;">

                        {{-- Identitas Kelas --}}
                        <div class="p-5"
                             style="border-bottom: 1px solid #e2e8f0;">

                            <div class="flex items-center gap-3">

                                <div class="w-12 h-12 rounded-xl flex-shrink-0
                                            flex items-center justify-center"
                                     style="background-color: #dbeafe;">

                                    <svg xmlns="http://www.w3.org/2000/svg"
                                         class="w-6 h-6"
                                         fill="none"
                                         viewBox="0 0 24 24"
                                         stroke="#1d4ed8"
                                         stroke-width="1.7">
                                        <path stroke-linecap="round"
                                              stroke-linejoin="round"
                                              d="M12 14l9-5-9-5-9 5 9 5z"/>
                                        <path stroke-linecap="round"
                                              stroke-linejoin="round"
                                              d="M12 14l6.16-3.422
                                              A12.083 12.083 0 0121 17.5
                                              c-4.97 3.5-13.03 3.5-18 0
                                              a12.083 12.083 0 012.84-6.922L12 14z"/>
                                    </svg>

                                </div>

                                <div class="min-w-0">
                                    <h4 class="text-lg font-bold text-gray-900">
                                        {{ $item->class->class_name ?? $item->class->name ?? '-' }}
                                    </h4>

                                    <p class="text-sm text-gray-600 mt-1">
                                        {{ $subject->name }}
                                    </p>
                                </div>

                            </div>

                        </div>

                        <div class="p-5">

                            {{-- Kelompok Penilaian --}}
                            <div class="mb-6">

                                <div class="flex items-center justify-between
                                            gap-3 mb-4">

                                    <h5 class="text-base font-bold text-gray-900">
                                        Kelompok Penilaian
                                    </h5>

                                    <span class="text-xs font-semibold text-gray-600">
                                        {{ $item->groups->count() }} Kelompok
                                    </span>

                                </div>

                                @if ($item->has_components && $item->groups->isNotEmpty())

                                    <div class="space-y-4">

                                        @foreach ($item->groups as $group)

                                            @php
                                                $firstComponent = $group->components->first();
                                            @endphp

                                            @if ($firstComponent)

                                                {{-- Card yang dapat diklik --}}
                                                <a href="{{ route('guru.grades.recap', $firstComponent->id) }}"
                                                   class="group block rounded-xl p-5
                                                          transition duration-200
                                                          hover:shadow-md hover:border-blue-400"
                                                   style="background-color: #f8fafc;
                                                          border: 1px solid #cbd5e1;
                                                          text-decoration: none;">

                                                    <div class="flex items-start
                                                                justify-between gap-3">

                                                        <div class="min-w-0">

                                                            <h6 class="text-base font-bold
                                                                       text-gray-900">
                                                                Semester {{ $group->semester }}
                                                            </h6>

                                                            <p class="text-sm text-gray-700 mt-2">
                                                                Tahun Ajaran
                                                                <strong>{{ $group->academic_year }}</strong>
                                                            </p>

                                                            <p class="text-sm text-gray-600 mt-1">
                                                                {{ $group->components->count() }}
                                                                Komponen Penilaian
                                                            </p>

                                                        </div>

                                                        @if ($group->is_complete)
                                                            <span class="flex-shrink-0 px-3 py-2
                                                                         rounded-full text-xs font-bold"
                                                                  style="background-color: #dcfce7;
                                                                         color: #166534;">
                                                                Lengkap
                                                            </span>
                                                        @else
                                                            <span class="flex-shrink-0 px-3 py-2
                                                                         rounded-full text-xs font-bold"
                                                                  style="background-color: #fef3c7;
                                                                         color: #92400e;">
                                                                Belum Lengkap
                                                            </span>
                                                        @endif

                                                    </div>

                                                    <div class="mt-4 pt-4 flex items-center
                                                                justify-between gap-3"
                                                         style="border-top: 1px solid #cbd5e1;">

                                                        <span class="text-sm font-bold text-blue-800">
                                                            Buka Rekap Nilai
                                                        </span>

                                                        <span class="text-lg font-bold text-blue-800
                                                                     group-hover:translate-x-1
                                                                     transition-transform">
                                                            →
                                                        </span>

                                                    </div>

                                                </a>

                                            @endif

                                        @endforeach

                                    </div>

                                @else

                                    <div class="rounded-xl p-5 text-center"
                                         style="background-color: #f8fafc;
                                                border: 1px dashed #94a3b8;">

                                        <p class="text-sm font-bold text-gray-800">
                                            Belum Ada Kelompok Penilaian
                                        </p>

                                        <p class="text-sm text-gray-600 mt-2">
                                            Mulai kelompok penilaian untuk
                                            memasukkan nilai siswa.
                                        </p>

                                    </div>

                                @endif

                            </div>

                            {{-- Form Kelompok Baru --}}
                            <details class="rounded-xl overflow-hidden"
                                     style="border: 1px solid #bfdbfe;">

                                <summary class="cursor-pointer p-4 flex
                                                items-center justify-between gap-3
                                                font-bold text-sm"
                                         style="background-color: #eff6ff;
                                                color: #1e3a8a;">

                                    <span>+ Mulai Kelompok Penilaian</span>
                                    <span class="text-xs font-semibold">
                                        Buka Form
                                    </span>

                                </summary>

                                <div class="p-5 bg-white">

                                    <p class="text-sm text-gray-600 mb-5 leading-relaxed">
                                        Pilih semester dan tahun ajaran.
                                        Sistem akan menyediakan komponen UTS
                                        dan UAS secara otomatis.
                                    </p>

                                    <form action="{{ route('guru.grades.initialize') }}"
                                          method="POST">

                                        @csrf

                                        <input type="hidden"
                                               name="class_id"
                                               value="{{ $item->class->id }}">

                                        <input type="hidden"
                                               name="subject_id"
                                               value="{{ $subject->id }}">

                                        <div class="mb-5">

                                            <label class="block text-sm font-bold
                                                          text-gray-800 mb-2">
                                                Semester
                                            </label>

                                            <select name="semester"
                                                    required
                                                    class="w-full rounded-lg text-sm
                                                           border-gray-300 text-gray-900
                                                           focus:border-blue-500
                                                           focus:ring-blue-500"
                                                    style="min-height: 46px;">

                                                <option value="">
                                                    -- Pilih Semester --
                                                </option>

                                                <option value="Ganjil">Ganjil</option>
                                                <option value="Genap">Genap</option>

                                            </select>

                                        </div>

                                        <div class="mb-5">

                                            <label class="block text-sm font-bold
                                                          text-gray-800 mb-2">
                                                Tahun Ajaran
                                            </label>

                                            <input type="text"
                                                   name="academic_year"
                                                   placeholder="Contoh: 2026/2027"
                                                   pattern="[0-9]{4}/[0-9]{4}"
                                                   maxlength="9"
                                                   required
                                                   class="w-full rounded-lg text-sm
                                                          border-gray-300 text-gray-900
                                                          focus:border-blue-500
                                                          focus:ring-blue-500"
                                                   style="min-height: 46px;">

                                            <p class="text-xs text-gray-600 mt-2">
                                                Format: 2026/2027
                                            </p>

                                        </div>

                                        <button type="submit"
                                                class="w-full rounded-lg py-3 px-4
                                                       text-sm font-bold text-white
                                                       transition hover:bg-blue-900"
                                                style="background-color: #1d4ed8;"
                                                onclick="return confirm('Mulai kelompok penilaian untuk kelas ini? Sistem akan menyediakan UTS dan UAS secara otomatis.');">

                                            Mulai Kelompok Penilaian

                                        </button>

                                    </form>

                                </div>

                            </details>

                        </div>

                    </div>

                @empty

                    <div class="col-span-full rounded-2xl p-10 text-center bg-white"
                         style="border: 1px solid #cbd5e1;">

                        <h4 class="text-lg font-bold text-gray-900">
                            Belum Ada Kelas
                        </h4>

                        <p class="text-sm text-gray-600 mt-2">
                            Belum ada kelas yang ditugaskan untuk
                            mata pelajaran ini.
                        </p>

                    </div>

                @endforelse

            </div>

        </div>
    </div>

</x-app-layout>
