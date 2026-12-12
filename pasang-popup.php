<?php
// Jalankan dari folder proyek: php pasang-popup.php

$dir   = __DIR__ . '/resources/views/auth';
$login = "$dir/login.blade.php";

if (!is_file($login)) {
    exit("login.blade.php tidak ditemukan. Taruh skrip ini sejajar dengan file artisan.\n");
}
$isi = file_get_contents($login);
if (str_contains($isi, 'modal-otp')) {
    exit("Pop-up sudah pernah dipasang.\n");
}
$link = "href=\"{{ route('password.request') }}\"";
if (!str_contains($isi, $link) || !str_contains($isi, '</body>')) {
    exit("Link Lupa Password tidak ditemukan. Tidak ada yang diubah.\n");
}

$modal = <<<'BLADE'
@php
    $judul = [1 => 'Lupa Password?', 2 => 'Verifikasi OTP', 3 => 'Password Baru'];
    $aktif = max($langkah, 1);
@endphp
<style>
    .lp { position: fixed; inset: 0; z-index: 60; display: none; overflow-y: auto; padding: 16px; background: rgba(15,23,42,.65); }
    .lp.buka { display: flex; }
    .lp-kartu { position: relative; margin: auto; width: 100%; max-width: 460px; background: #fff; border-radius: 20px; padding: 28px; color: #0f1b33; }
    .lp-tutup { position: absolute; top: 10px; right: 16px; font-size: 28px; color: #64748b; }
    .lp-kepala { display: flex; gap: 12px; align-items: center; }
    .lp-ikon { flex: none; width: 46px; height: 46px; border-radius: 12px; background: #0f1b33; color: #f2b92d; display: grid; place-items: center; font-size: 22px; }
    .lp-kecil { font-size: 13px; color: #64748b; }
    .lp-tahap { display: flex; justify-content: space-between; margin: 24px 0; font-size: 12px; color: #94a3b8; text-align: center; }
    .lp-tahap b { display: grid; place-items: center; width: 34px; height: 34px; margin: 0 auto 6px; border-radius: 50%; background: #e2e8f0; color: #64748b; }
    .lp-tahap .on { color: #0f1b33; font-weight: 700; }
    .lp-tahap .on b { background: #0f1b33; color: #fff; }
    .lp h3 { font-size: 26px; font-weight: 800; margin-bottom: 6px; }
    .lp label { display: block; margin: 16px 0 6px; font-size: 12px; font-weight: 700; color: #64748b; }
    .lp input:not([type=hidden]) { width: 100%; border: 1px solid #cbd5e1; border-radius: 10px; padding: 12px 14px; background: #f8fafc; }
    .lp-tombol { width: 100%; margin-top: 18px; padding: 13px; border-radius: 10px; background: #2563eb; color: #fff; font-weight: 700; }
    .lp-pesan { margin-top: 12px; padding: 10px; border-radius: 8px; font-size: 13px; background: #fee2e2; color: #991b1b; }
    .lp-pesan.ok { background: #dcfce7; color: #166534; }
    .lp-bawah { margin-top: 20px; text-align: center; font-size: 14px; color: #64748b; }
    .lp a.tebal, .lp button.tebal { font-weight: 700; color: #0f1b33; }
</style>

<div id="modalLupa" class="lp {{ $langkah ? 'buka' : '' }}" role="dialog" aria-modal="true">
    <div class="lp-kartu">
        <a class="lp-tutup" href="{{ route('login') }}" aria-label="Tutup"
           @if ($aktif === 1) onclick="document.getElementById('modalLupa').classList.remove('buka'); return false;" @endif>&times;</a>

        <div class="lp-kepala">
            <div class="lp-ikon">🎓</div>
            <div>
                <strong>SMA NEGERI 1 SUKAMARA</strong>
                <div class="lp-kecil">SIAKAD &bull; Portal Akademik Terpadu</div>
            </div>
        </div>

        <div class="lp-tahap">
            @foreach ([1 => 'Email Akun', 2 => 'Verifikasi OTP', 3 => 'Password Baru'] as $no => $nama)
                <div class="{{ $no === $aktif ? 'on' : '' }}"><b>{{ $no }}</b>{{ $nama }}</div>
            @endforeach
        </div>

        <h3>{{ $judul[$aktif] }}</h3>

        @if ($aktif > 1 && session('status'))
            <div class="lp-pesan ok">{{ session('status') }}</div>
        @endif
        @if ($langkah && $errors->any())
            <div class="lp-pesan">{{ $errors->first() }}</div>
        @endif

        @if ($aktif === 1)
            <p class="lp-kecil">Masukkan alamat email akun Anda. Kode verifikasi 6 angka akan dikirim ke email tersebut.</p>
            <form method="POST" action="{{ route('password.otp.kirim') }}">
                @csrf
                <input type="hidden" name="lupa" value="1">
                <label for="lp_email">EMAIL TERDAFTAR</label>
                <input id="lp_email" type="email" name="email" value="{{ old('email') }}" required>
                <button class="lp-tombol">Kirim Kode Verifikasi &rarr;</button>
            </form>
        @elseif ($aktif === 2)
            <p class="lp-kecil">Kode dikirim ke {{ $emailTersamar }}. Berlaku {{ $menit }} menit.</p>
            <form method="POST" action="{{ route('password.otp.verifikasi') }}">
                @csrf
                <label for="lp_kode">KODE 6 ANGKA</label>
                <input id="lp_kode" name="kode" inputmode="numeric" maxlength="6" autocomplete="one-time-code" required>
                <button class="lp-tombol">Verifikasi Kode</button>
            </form>
            <form method="POST" action="{{ route('password.otp.ulang') }}" class="lp-bawah">
                @csrf
                Belum menerima kode? <button class="tebal">Kirim ulang</button>
            </form>
        @else
            <p class="lp-kecil">Buat password baru, minimal 8 karakter.</p>
            <form method="POST" action="{{ route('password.otp.simpan') }}">
                @csrf
                <label for="lp_baru">PASSWORD BARU</label>
                <input id="lp_baru" type="password" name="password" minlength="8" autocomplete="new-password" required>
                <label for="lp_ulang">ULANGI PASSWORD</label>
                <input id="lp_ulang" type="password" name="password_confirmation" autocomplete="new-password" required>
                <button class="lp-tombol">Simpan Password</button>
            </form>
        @endif

        <div class="lp-bawah">Ingat password Anda? <a class="tebal" href="{{ route('login') }}">Kembali ke halaman login</a></div>
    </div>
</div>
BLADE;

$cadangan = __DIR__ . '/storage/cadangan-otp';
@mkdir($cadangan, 0777, true);
@mkdir("$dir/partials", 0777, true);

$halaman = ['forgot-password' => 1, 'verify-otp' => 2, 'new-password' => 3];
foreach (['login', ...array_keys($halaman)] as $nama) {
    if (is_file("$dir/$nama.blade.php")) {
        copy("$dir/$nama.blade.php", "$cadangan/$nama.blade.php.bak");
    }
}

file_put_contents("$dir/partials/modal-otp.blade.php", $modal);

// Ketiga halaman lama menjadi: halaman login + pop-up pada langkah yang sesuai
foreach ($halaman as $nama => $no) {
    file_put_contents("$dir/$nama.blade.php", "@include('auth.login', ['langkahOtp' => $no])\n");
}

$buka = " onclick=\"document.getElementById('modalLupa').classList.add('buka'); return false;\"";
$isi = str_replace($link, $link . $buka, $isi);
$isi = str_replace('</body>', "    @include('auth.partials.modal-otp', ['langkah' => \$langkahOtp ?? (old('lupa') ? 1 : 0)])\n</body>", $isi);
file_put_contents($login, $isi);

echo "Berhasil. Cadangan ada di storage/cadangan-otp\n";
