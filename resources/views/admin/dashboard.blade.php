
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard Admin SIAKAD
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                <h3 class="text-2xl font-bold text-gray-800">
                    Selamat Datang, Admin!
                </h3>

                <p class="mt-2 text-gray-600">
                    Anda masuk sebagai Administrator SIAKAD.
                </p>

                
                            
                <!-- Menu Dashboard -->
                
                    <style>
                        .dashboard-menu {
                            display: grid;
                            grid-template-columns: repeat(3, minmax(0, 1fr));
                            gap: 20px;
                            margin-top: 32px;
                        }

                        .menu-card {
                            display: block;
                            padding: 22px;
                            min-height: 145px;
                            border-radius: 18px;
                            text-decoration: none;
                            transition: 0.2s ease;
                            border: 1px solid rgba(0,0,0,0.04);
                        }

                        .menu-card:hover {
                            transform: translateY(-4px);
                            box-shadow: 0 8px 18px rgba(0,0,0,0.08);
                        }

                        .menu-card h4 {
                            font-size: 19px;
                            font-weight: 700;
                            margin-bottom: 10px;
                        }

                        .menu-card p {
                            font-size: 14px;
                            margin-top: 8px;
                        }

                        @media (max-width: 768px) {
                            .dashboard-menu {
                                grid-template-columns: repeat(2, minmax(0, 1fr));
                            }
                        }

                        @media (max-width: 480px) {
                            .dashboard-menu {
                                grid-template-columns: 1fr;
                            }
                        }
                    </style>

                    <div class="dashboard-menu">

                        <a href="{{ route('admin.guru.index') }}"
                        class="menu-card" style="background:#dbeafe; color:#1e3a8a;">
                            <h4>Data Guru</h4>
                            <p>Kelola akun dan data guru.</p>
                            <p><strong>Lihat Data Guru →</strong></p>
                        </a>

                        <a href="{{ route('admin.students.index') }}"
                        class="menu-card" style="background:#dcfce7; color:#166534;">
                            <h4>Data Siswa</h4>
                            <p>Kelola identitas dan data akademik siswa.</p>
                            <p><strong>Lihat Data Siswa →</strong></p>
                        </a>

                        <a href="{{ route('admin.classes.index') }}"
                        class="menu-card" style="background:#fef3c7; color:#92400e;">
                            <h4>Data Kelas</h4>
                            <p>Kelola kelas dan tahun ajaran.</p>
                            <p><strong>Lihat Data Kelas →</strong></p>
                        </a>

                        <a href="{{ route('admin.subjects.index') }}"
                        class="menu-card" style="background:#f3e8ff; color:#6b21a8;">
                            <h4>Mata Pelajaran</h4>
                            <p>Kelola data mata pelajaran sekolah.</p>
                            <p><strong>Lihat Mata Pelajaran →</strong></p>
                        </a>

                        <a href="{{ route('admin.schedules.index') }}"
                        class="menu-card" style="background:#fee2e2; color:#991b1b;">
                            <h4>Jadwal Pelajaran</h4>
                            <p>Kelola jadwal kelas, guru, dan mata pelajaran.</p>
                            <p><strong>Lihat Jadwal →</strong></p>
                        </a>

                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
