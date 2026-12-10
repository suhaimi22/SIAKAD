<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Panduan Pengguna - SIAKAD SMA Negeri 1 Sukamara</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-800 antialiased">

    {{-- Header Biru Gelap (Menggunakan inline style agar warna pasti muncul) --}}
    <header style="background-color: #102747;" class="text-white py-10 px-6 shadow-md">
        <div class="max-w-3xl mx-auto flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-white">
                    Buku Panduan Pengguna
                </h1>
                <p class="mt-1.5 text-sm sm:text-base text-blue-200">
                    Cara mudah menggunakan SIAKAD SMA Negeri 1 Sukamara
                </p>
            </div>
            <a href="{{ route('login') }}"
               class="inline-flex items-center justify-center rounded-xl bg-white px-5 py-2.5 text-sm font-semibold text-[#102747] shadow-sm hover:bg-blue-50 transition">
                ← Kembali ke Halaman Masuk
            </a>
        </div>
    </header>

    {{-- Konten Panduan --}}
    <main class="max-w-3xl mx-auto px-6 py-8 space-y-6">

        {{-- Kotak Pengantar --}}
        <div class="rounded-2xl border border-blue-200 bg-blue-50 p-6 text-blue-950 shadow-sm">
            <p class="text-base leading-relaxed">
                <strong>Halo!</strong> Halaman ini dibuat untuk membantu Bapak/Ibu Guru dan Admin dalam menggunakan sistem akademik sekolah dengan mudah. Ikuti langkah-langkah berurutan di bawah ini.
            </p>
        </div>

        {{-- Langkah 1: Cara Login --}}
        <section class="rounded-2xl border border-slate-200 bg-white p-6 sm:p-8 shadow-sm">
            <div class="flex items-center gap-3 mb-4">
                <span style="background-color: #102747;" class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-sm font-bold text-white">
                    1
                </span>
                <h2 class="text-xl font-bold text-slate-900">Cara Masuk ke Akun (Login)</h2>
            </div>

            <ol class="list-decimal list-inside space-y-3 text-base text-slate-700 leading-relaxed pl-1">
                <li>Buka halaman awal website SIAKAD.</li>
                <li>Ketik <strong>Alamat Email</strong> Anda pada kotak pertama (contoh: <code class="rounded bg-slate-100 px-1.5 py-0.5 text-sm text-slate-800">nama@siakad.com</code>).</li>
                <li>Ketik <strong>Kata Sandi (Password)</strong> Anda pada kotak kedua. <span class="text-slate-500 italic">(Klik ikon gambar mata di sebelah kanan kotak jika ingin melihat tulisan sandi Anda agar tidak salah ketik)</span>.</li>
                <li>Klik tombol biru bertuliskan <strong>MASUK →</strong>.</li>
            </ol>
        </section>

        {{-- Langkah 2: Mengenal Menu --}}
        <section class="rounded-2xl border border-slate-200 bg-white p-6 sm:p-8 shadow-sm">
            <div class="flex items-center gap-3 mb-4">
                <span style="background-color: #102747;" class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-sm font-bold text-white">
                    2
                </span>
                <h2 class="text-xl font-bold text-slate-900">Mengenal Menu di Layar Utama</h2>
            </div>

            <p class="text-base text-slate-700 mb-4">
                Setelah berhasil masuk, lihat daftar menu berwarna biru gelap di sebelah kiri layar:
            </p>

            <div class="grid gap-4 sm:grid-cols-2">
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <h3 class="font-bold text-slate-900">Untuk Bapak/Ibu Guru</h3>
                    <ul class="mt-2 space-y-2 text-sm text-slate-700">
                        <li>• <strong>Dashboard:</strong> Melihat ringkasan jadwal mengajar hari ini.</li>
                        <li>• <strong>Jadwal Mengajar:</strong> Mengecek jam dan kelas mengajar.</li>
                        <li>• <strong>Presensi Siswa:</strong> Mencatat kehadiran siswa di kelas.</li>
                        <li>• <strong>Input Nilai:</strong> Mengisi nilai tugas, UTS, dan UAS siswa.</li>
                    </ul>
                </div>

                <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <h3 class="font-bold text-slate-900">Untuk Admin Sekolah</h3>
                    <ul class="mt-2 space-y-2 text-sm text-slate-700">
                        <li>• <strong>Data Guru &amp; Siswa:</strong> Menambah atau mengubah akun pengguna.</li>
                        <li>• <strong>Data Kelas &amp; Mapel:</strong> Mengatur daftar kelas dan mata pelajaran.</li>
                        <li>• <strong>Keluhan Masuk:</strong> Membaca laporan lupa sandi atau kendala akun dari halaman login.</li>
                    </ul>
                </div>
            </div>
        </section>

        {{-- Langkah 3: Lupa Sandi / Bantuan --}}
        <section class="rounded-2xl border border-slate-200 bg-white p-6 sm:p-8 shadow-sm">
            <div class="flex items-center gap-3 mb-4">
                <span style="background-color: #102747;" class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-sm font-bold text-white">
                    3
                </span>
                <h2 class="text-xl font-bold text-slate-900">Jika Lupa Kata Sandi atau Mengalami Kendala</h2>
            </div>

            <ol class="list-decimal list-inside space-y-3 text-base text-slate-700 leading-relaxed pl-1">
                <li>Kembali ke <strong>Halaman Masuk (Login)</strong>.</li>
                <li>Gunakan formulir <strong>Bantuan &amp; Pengaduan Akun</strong> di bagian bawah/samping halaman login untuk mengirim pesan langsung ke Admin.</li>
                <li>Atau klik tombol <strong>Hubungi Admin via WhatsApp</strong> agar kendala Anda segera dibantu.</li>
            </ol>
        </section>

        {{-- Langkah 4: Keluar (Logout) --}}
        <section class="rounded-2xl border border-slate-200 bg-white p-6 sm:p-8 shadow-sm">
            <div class="flex items-center gap-3 mb-4">
                <span style="background-color: #102747;" class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-sm font-bold text-white">
                    4
                </span>
                <h2 class="text-xl font-bold text-slate-900">Cara Keluar dari Sistem (Logout)</h2>
            </div>

            <p class="text-base text-slate-700 leading-relaxed">
                Demi keamanan akun Anda (terutama jika menggunakan komputer sekolah bersama), klik nama Anda di pojok kanan atas atau menu <strong>Keluar / Logout</strong> di bagian paling bawah daftar menu setelah selesai menggunakan aplikasi.
            </p>
        </section>

    </main>

    <footer class="text-center text-xs text-slate-500 py-8">
        &copy; {{ date('Y') }} SIAKAD SMA Negeri 1 Sukamara. Hak Cipta Dilindungi.
    </footer>

</body>
</html>
