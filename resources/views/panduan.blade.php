<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panduan Penggunaan - SIAKAD SMA Negeri 1 Sukamara</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-800 antialiased">

    <header style="background-color: #102747;" class="text-white py-9 px-6 shadow-sm">
        <div class="max-w-4xl mx-auto flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">
                    Panduan Pakai SIAKAD
                </h1>
                <p class="mt-1 text-sm text-blue-200">
                    SMA Negeri 1 Sukamara (NPSN: 30202575) — Petunjuk pelan-pelan untuk sehari-hari
                </p>
            </div>
            <a href="{{ route('login') }}"
               class="inline-flex items-center justify-center rounded-xl bg-white px-4 py-2.5 text-sm font-semibold text-[#102747] hover:bg-blue-50 transition shrink-0">
                &larr; Kembali ke Halaman Masuk
            </a>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-6 py-8 space-y-6">

        <div class="rounded-2xl border border-blue-200 bg-blue-50 p-5 text-sm sm:text-base text-slate-800 leading-relaxed">
            Tidak perlu takut salah klik. Ikuti saja langkahnya satu per satu sesuai keperluanmu. Kalau bingung, lihat judul bagian yang sesuai dengan pekerjaanmu sekarang.
        </div>

        {{-- 1. Masuk dan Keluar --}}
        <section class="rounded-2xl border border-slate-200 bg-white p-6 sm:p-7 shadow-xs">
            <h2 class="text-lg sm:text-xl font-bold text-[#102747] mb-3">1. Cara Masuk dan Keluar Akun</h2>
            <ol class="list-decimal list-inside space-y-2.5 text-sm sm:text-base text-slate-700 leading-relaxed">
                <li>Buka halaman masuk (login), lalu ketik <strong>email</strong> dan <strong>kata sandi</strong> yang sudah diberikan.</li>
                <li>Kalau ragu salah ketik huruf atau angka sandi, klik <strong>gambar mata</strong> di sebelah kotak kata sandi supaya tulisannya terlihat.</li>
                <li>Klik tombol <strong>MASUK</strong>. Setelah itu layar akan terbuka ke halaman utama.</li>
                <li>Kalau sudah selesai atau memakai komputer bersama, klik <strong>Logout</strong> di bagian paling bawah menu sebelah kiri agar akunmu aman.</li>
            </ol>
        </section>

        {{-- 2. Cara Melihat Detail, Mengubah, dan Menghapus Data --}}
        <section class="rounded-2xl border border-slate-200 bg-white p-6 sm:p-7 shadow-xs">
            <h2 class="text-lg sm:text-xl font-bold text-[#102747] mb-3">2. Cara Melihat Detail, Mengubah, dan Menghapus Data</h2>
            <p class="text-sm sm:text-base text-slate-700 leading-relaxed mb-3">
                Di halaman daftar, tombol-tombol aksi di samping tabel sudah dihilangkan supaya tampilannya bersih dan tidak ramai. Cara bukanya gampang:
            </p>
            <ul class="list-disc list-inside space-y-2.5 text-sm sm:text-base text-slate-700 leading-relaxed">
                <li><strong>Klik langsung namanya:</strong> Mau lihat rincian kelas? Klik <strong>nama kelas</strong>. Mau lihat data guru? Klik <strong>nama gurunya</strong>. Mau lihat data siswa? Klik <strong>nama siswanya</strong>.</li>
                <li><strong>Tombol Edit dan Hapus ada di dalam detail:</strong> Setelah nama tadi diklik dan halaman rinciannya terbuka, barulah kamu akan menemukan tombol <strong>Edit</strong> (untuk mengubah data) dan <strong>Hapus</strong> (untuk menghapus data).</li>
                <li><strong>Mencari data cepat:</strong> Ketik nama, nomor induk, atau nama kelas di kotak pencarian, lalu klik <strong>Cari</strong>.</li>
            </ul>
        </section>

        {{-- 3. Panduan untuk Admin --}}
        <section class="rounded-2xl border border-slate-200 bg-white p-6 sm:p-7 shadow-xs">
            <h2 class="text-lg sm:text-xl font-bold text-[#102747] mb-3">3. Panduan untuk Admin</h2>
            <div class="space-y-3 text-sm sm:text-base text-slate-700 leading-relaxed">
                <p>
                    <strong>Halaman Utama (Dashboard):</strong> Kotak angka di bagian atas (Total Guru, Total Siswa, Total Kelas, Mata Pelajaran) bisa langsung diklik untuk membuka halamannya. Di bawahnya ada daftar pesan/keluhan dari halaman login serta menu pintasan.
                </p>
                <p>
                    <strong>Menambah data satu per satu atau banyak sekaligus:</strong> Klik tombol <strong>+ Tambah</strong> kalau cuma menambah satu data. Kalau datanya banyak, klik <strong>Export Excel</strong> dulu untuk melihat contoh susunan kolomnya, isi datanya di Excel, lalu unggah lewat <strong>Import Excel</strong>.
                </p>
                <p>
                    <strong>Mata Pelajaran dan Jadwal:</strong> Atur mata pelajaran dan jadwal kelas di menu sebelah kiri agar sesuai dengan guru dan kelas yang ada.
                </p>
            </div>
        </section>

        {{-- 4. Panduan untuk Guru --}}
        <section class="rounded-2xl border border-slate-200 bg-white p-6 sm:p-7 shadow-xs">
            <h2 class="text-lg sm:text-xl font-bold text-[#102747] mb-3">4. Panduan untuk Guru</h2>
            <ul class="list-disc list-inside space-y-2.5 text-sm sm:text-base text-slate-700 leading-relaxed">
                <li><strong>Halaman Utama (Dashboard):</strong> Melihat ringkasan jadwal hari ini, catatan kehadiran, dan nilai yang belum selesai.</li>
                <li><strong>Jadwal Mengajar dan Kelas/Siswa:</strong> Mengecek jam mengajar dan melihat daftar siswa sebelum masuk kelas.</li>
                <li><strong>Absensi dan Nilai Siswa:</strong> Mencatat siapa yang hadir/izin/sakit/alfa serta mengisi nilai siswa.</li>
            </ul>
        </section>

        {{-- 5. Kalau Lupa Sandi atau Ada Masalah --}}
        <section class="rounded-2xl border border-slate-200 bg-white p-6 sm:p-7 shadow-xs">
            <h2 class="text-lg sm:text-xl font-bold text-[#102747] mb-3">5. Kalau Lupa Kata Sandi atau Bingung</h2>
            <p class="text-sm sm:text-base text-slate-700 leading-relaxed">
                Kalau lupa kata sandi atau tidak bisa masuk, buka kembali halaman masuk lalu kirim pesan lewat bagian bantuan/pengaduan akun atau hubungi admin sekolah supaya dibantu.
            </p>
        </section>

    </main>

    <footer class="text-center text-xs text-slate-500 py-7">
        &copy; {{ date('Y') }} SIAKAD SMA Negeri 1 Sukamara
    </footer>

</body>
</html>
