{{-- resources/views/layouts/guru-sidebar.blade.php --}}
@include('layouts.sidebar', [
    'roleLabel' => 'Guru',
    'menuItems' => [
        ['label' => 'Dashboard',       'route' => 'guru.dashboard',    'icon' => 'home',      'active' => ['guru.dashboard']],
        ['label' => 'Jadwal Mengajar', 'route' => 'guru.jadwal.index', 'icon' => 'calendar',  'active' => ['guru.jadwal.*']],
        ['label' => 'Kelas & Siswa',   'route' => 'guru.kelas.index',  'icon' => 'building',  'active' => ['guru.kelas.*']],
        ['label' => 'Absensi',         'route' => 'guru.absensi.index','icon' => 'clipboard', 'active' => ['guru.absensi.*']],
        ['label' => 'Nilai Siswa',     'route' => 'guru.grades.index', 'icon' => 'chart',     'active' => ['guru.grades.*']],
    ],
])
