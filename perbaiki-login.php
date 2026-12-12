<?php
// Jalankan dari folder proyek: php perbaiki-login.php

$file = __DIR__ . '/resources/views/auth/login.blade.php';

if (!is_file($file)) {
    exit("File login.blade.php tidak ditemukan. Taruh skrip ini sejajar dengan file artisan.\n");
}

$isi = file_get_contents($file);

if (str_contains($isi, '.brand-panel')) {
    exit("Perbaikan sudah pernah diterapkan. Tidak ada yang diubah.\n");
}

$css = <<<'CSS'

        /* Panel kiri responsif */
        .brand-logo { width: 56px; height: 56px; }
        .brand-name { font-size: clamp(1rem, 4.5vw, 1.5rem); }
        .brand-title { font-size: clamp(1.875rem, 7vw, 3rem); line-height: 1.15; }

        @media (min-width: 1024px) {
            section.brand-panel {
                width: 33%;
                padding: clamp(1.25rem, 5vh, 3.5rem) 0 clamp(1.25rem, 5vh, 3.5rem) 3vw;
            }
            .brand-logo { width: clamp(44px, 4.2vw, 78px); height: clamp(44px, 4.2vw, 78px); }
            .brand-name { font-size: clamp(0.9rem, 1.5vw, 1.5rem); }
            .brand-title { font-size: clamp(1.75rem, min(2.8vw, 7vh), 3rem); }
            .brand-desc { max-width: 27vw; font-size: clamp(0.875rem, 1.2vw, 1.125rem); }
        }
    </style>
CSS;

$ganti = [
    'class="flex flex-col justify-between gap-10 bg-white/80 p-6 backdrop-blur-md sm:p-10 lg:w-[42%] lg:bg-transparent lg:p-14 lg:backdrop-blur-none"'
        => 'class="brand-panel flex flex-col justify-between gap-10 bg-white/80 p-6 backdrop-blur-md sm:p-10 lg:bg-transparent lg:backdrop-blur-none"',
    'anim-left flex items-center gap-4' => 'anim-left flex items-center gap-3',
    'class="h-[78px] w-[78px] shrink-0"' => 'class="brand-logo shrink-0"',
    'class="text-xl font-extrabold text-slate-900 sm:text-2xl"'
        => 'class="brand-name font-extrabold text-slate-900"',
    'class="mt-1 text-4xl font-extrabold leading-tight text-[#0f1f3d] sm:text-5xl"'
        => 'class="brand-title mt-1 font-extrabold text-[#0f1f3d]"',
    'class="mt-4 max-w-md text-lg leading-snug text-slate-700"'
        => 'class="brand-desc mt-4 max-w-md text-lg leading-snug text-slate-700"',
    '</style>' => $css,
];

// Semua bagian harus ada, supaya file tidak berubah setengah-setengah
foreach (array_keys($ganti) as $lama) {
    if (!str_contains($isi, $lama)) {
        exit("Bagian ini tidak ditemukan, file tidak diubah:\n$lama\n");
    }
}

copy($file, __DIR__ . '/storage/login.blade.php.bak');

$baru = str_replace(array_keys($ganti), array_values($ganti), $isi);
$baru = preg_replace('~</form>\s*</form>~', '</form>', $baru);

file_put_contents($file, $baru);

echo "Berhasil. Cadangan file lama: storage/login.blade.php.bak\n";
