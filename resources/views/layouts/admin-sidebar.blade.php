{{-- resources/views/layouts/admin-sidebar.blade.php --}}
@include('layouts.sidebar', [
    'roleLabel' => 'Administrator',
    'menuItems' => [
        ['label' => 'Dashboard',      'route' => 'admin.dashboard',       'icon' => 'home',     'active' => ['admin.dashboard']],
        ['label' => 'Data Guru',      'route' => 'admin.guru.index',      'icon' => 'teacher',  'active' => ['admin.guru.*']],
        ['label' => 'Data Siswa',     'route' => 'admin.students.index',  'icon' => 'users',    'active' => ['admin.students.*']],
        ['label' => 'Data Kelas',     'route' => 'admin.classes.index',   'icon' => 'building', 'active' => ['admin.classes.*']],
        ['label' => 'Mata Pelajaran', 'route' => 'admin.subjects.index',  'icon' => 'book',     'active' => ['admin.subjects.*']],
        ['label' => 'Jadwal',         'route' => 'admin.schedules.index', 'icon' => 'calendar', 'active' => ['admin.schedules.*']],
    ],
])
