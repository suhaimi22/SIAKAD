# Pasang fitur Lupa Password dengan OTP. Jalankan dari folder proyek (yang ada file "artisan").
if (-not (Test-Path ".\artisan")) {
    Write-Host "Jalankan dari folder proyek (C:\xampp_new\htdocs\SIAKAD-temp)." -ForegroundColor Red
    exit 1
}
$utf8 = New-Object System.Text.UTF8Encoding $false
function Tulis($path, $isi) {
    $full = Join-Path (Get-Location) $path
    New-Item -ItemType Directory -Force -Path (Split-Path $full) | Out-Null
    if (Test-Path $full) { Copy-Item $full "$full.bak" -Force }
    [System.IO.File]::WriteAllText($full, $isi, $utf8)
    Write-Host "OK  $path" -ForegroundColor Green
}

Tulis 'database\migrations\2026_12_12_000000_create_password_reset_otps_table.php' @'
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('password_reset_otps', function (Blueprint $table) {
            $table->id();
            $table->string('email')->unique();
            $table->string('code_hash');                       // kode disimpan dalam bentuk hash
            $table->unsignedTinyInteger('attempts')->default(0); // jumlah percobaan salah
            $table->timestamp('expires_at');                   // batas berlaku kode
            $table->timestamp('verified_at')->nullable();      // terisi setelah kode benar
            $table->timestamp('last_sent_at')->nullable();     // untuk jeda kirim ulang
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('password_reset_otps');
    }
};
'@

Tulis 'app\Models\PasswordResetOtp.php' @'
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PasswordResetOtp extends Model
{
    protected $table = 'password_reset_otps';

    protected $fillable = [
        'email',
        'code_hash',
        'attempts',
        'expires_at',
        'verified_at',
        'last_sent_at',
    ];

    protected $casts = [
        'expires_at'   => 'datetime',
        'verified_at'  => 'datetime',
        'last_sent_at' => 'datetime',
    ];
}
'@

Tulis 'app\Mail\OtpPasswordMail.php' @'
<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class OtpPasswordMail extends Mailable
{
    public function __construct(
        public string $kode,
        public string $nama,
        public int $menit = 10,
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Kode Verifikasi Reset Password SIAKAD');
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.otp-password',
            text: 'emails.otp-password-text',
        );
    }
}
'@

Tulis 'app\Http\Controllers\Auth\OtpPasswordController.php' @'
<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\OtpPasswordMail;
use App\Models\PasswordResetOtp;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class OtpPasswordController extends Controller
{
    private const MASA_BERLAKU_MENIT = 10; // kode dan sesi verifikasi berlaku 10 menit
    private const JEDA_KIRIM_DETIK   = 60; // jeda minimal sebelum kirim ulang
    private const MAKS_PERCOBAAN     = 5;  // salah memasukkan kode maksimal 5 kali

    // Langkah 1: pengguna memasukkan email, kode dikirim
    public function kirim(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email'    => 'Format email tidak valid.',
        ]);

        $email = Str::lower(trim($request->email));

        if ($this->buatDanKirimKode($email) === 'gagal') {
            return back()
                ->withInput()
                ->withErrors(['email' => 'Email gagal dikirim. Coba lagi beberapa saat lagi.']);
        }

        session(['otp_email' => $email]);

        return redirect()->route('password.otp.form')
            ->with('status', 'Jika email terdaftar, kode verifikasi sudah dikirim.');
    }

    // Langkah 2: halaman memasukkan kode
    public function formKode()
    {
        $email = session('otp_email');

        if (! $email) {
            return redirect()->route('password.request');
        }

        return view('auth.verify-otp', [
            'emailTersamar' => $this->samarkan($email),
            'menit'         => self::MASA_BERLAKU_MENIT,
        ]);
    }

    public function kirimUlang()
    {
        $email = session('otp_email');

        if (! $email) {
            return redirect()->route('password.request');
        }

        $hasil = $this->buatDanKirimKode($email);

        if ($hasil === 'jeda') {
            return back()->withErrors(['kode' => 'Mohon tunggu 1 menit sebelum meminta kode baru.']);
        }

        if ($hasil === 'gagal') {
            return back()->withErrors(['kode' => 'Email gagal dikirim. Coba lagi beberapa saat lagi.']);
        }

        return back()->with('status', 'Jika email terdaftar, kode baru sudah dikirim.');
    }

    // Langkah 3: cek kode
    public function verifikasi(Request $request)
    {
        $email = session('otp_email');

        if (! $email) {
            return redirect()->route('password.request');
        }

        $request->validate([
            'kode' => ['required', 'digits:6'],
        ], [
            'kode.required' => 'Masukkan kode 6 angka.',
            'kode.digits'   => 'Kode harus 6 angka.',
        ]);

        $otp = PasswordResetOtp::where('email', $email)->first();

        if (! $otp || $otp->expires_at->isPast()) {
            return back()->withErrors(['kode' => 'Kode tidak valid atau sudah kedaluwarsa. Minta kode baru.']);
        }

        if ($otp->attempts >= self::MAKS_PERCOBAAN) {
            $otp->delete();

            return back()->withErrors(['kode' => 'Terlalu banyak percobaan salah. Minta kode baru.']);
        }

        if (! Hash::check($request->kode, $otp->code_hash)) {
            $otp->increment('attempts');
            $sisa = max(self::MAKS_PERCOBAAN - $otp->attempts, 0);

            return back()->withErrors(['kode' => "Kode salah. Sisa percobaan: {$sisa}."]);
        }

        $otp->update(['verified_at' => now()]);
        session(['otp_verified_email' => $email]);

        return redirect()->route('password.otp.baru');
    }

    // Langkah 4: form password baru (hanya setelah kode benar)
    public function formBaru()
    {
        if (! $this->sudahTerverifikasi()) {
            return redirect()->route('password.request');
        }

        return view('auth.new-password');
    }

    public function simpan(Request $request)
    {
        if (! $this->sudahTerverifikasi()) {
            return redirect()->route('password.request');
        }

        $request->validate([
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'password.required'  => 'Password baru wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
            'password.min'       => 'Password minimal 8 karakter.',
        ]);

        $email = session('otp_verified_email');
        $user  = User::where('email', $email)->first();

        if (! $user) {
            return redirect()->route('password.request');
        }

        $user->forceFill([
            'password'       => Hash::make($request->password),
            'remember_token' => Str::random(60),
        ])->save();

        PasswordResetOtp::where('email', $email)->delete();
        $request->session()->forget(['otp_email', 'otp_verified_email']);

        event(new PasswordReset($user));

        return redirect()->route('login')
            ->with('status', 'Password berhasil diubah. Silakan login dengan password baru.');
    }

    // ---------- bantuan ----------

    // Hasil: 'terkirim', 'jeda' (belum boleh kirim ulang), atau 'gagal'
    private function buatDanKirimKode(string $email): string
    {
        $user = User::where('email', $email)->first();

        // Email tidak terdaftar: tetap tampil seolah berhasil agar daftar email tidak bisa ditebak
        if (! $user) {
            return 'terkirim';
        }

        $otp = PasswordResetOtp::where('email', $email)->first();

        if ($otp && $otp->last_sent_at && $otp->last_sent_at->gt(now()->subSeconds(self::JEDA_KIRIM_DETIK))) {
            return 'jeda';
        }

        $kode = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        PasswordResetOtp::updateOrCreate(
            ['email' => $email],
            [
                'code_hash'    => Hash::make($kode),
                'attempts'     => 0,
                'expires_at'   => now()->addMinutes(self::MASA_BERLAKU_MENIT),
                'verified_at'  => null,
                'last_sent_at' => now(),
            ]
        );

        try {
            Mail::to($user->email)->send(new OtpPasswordMail($kode, $user->name, self::MASA_BERLAKU_MENIT));
        } catch (\Throwable $e) {
            report($e);
            PasswordResetOtp::where('email', $email)->delete();

            return 'gagal';
        }

        return 'terkirim';
    }

    private function sudahTerverifikasi(): bool
    {
        $email = session('otp_verified_email');

        if (! $email) {
            return false;
        }

        $otp = PasswordResetOtp::where('email', $email)->first();

        return $otp
            && $otp->verified_at
            && $otp->verified_at->gt(now()->subMinutes(self::MASA_BERLAKU_MENIT));
    }

    private function samarkan(string $email): string
    {
        [$lokal, $domain] = array_pad(explode('@', $email, 2), 2, '');

        return mb_substr($lokal, 0, 2)
            . str_repeat('*', max(mb_strlen($lokal) - 2, 1))
            . '@' . $domain;
    }
}
'@

Tulis 'resources\views\emails\otp-password.blade.php' @'
<!DOCTYPE html>
<html lang="id">
<head><meta charset="utf-8"></head>
<body style="margin:0;padding:24px;background:#f1f5f9;font-family:Arial,Helvetica,sans-serif;color:#1e293b;">
    <div style="max-width:480px;margin:0 auto;background:#ffffff;border-radius:12px;overflow:hidden;border:1px solid #e2e8f0;">
        <div style="background:#1f3258;padding:20px 24px;color:#ffffff;">
            <div style="font-size:16px;font-weight:bold;">SIAKAD SMA Negeri 1 Sukamara</div>
            <div style="font-size:12px;color:#cbd5e1;margin-top:2px;">Portal Akademik Terpadu</div>
        </div>

        <div style="padding:24px;">
            <p style="margin:0 0 12px;font-size:15px;">Halo, <strong>{{ $nama }}</strong>.</p>
            <p style="margin:0 0 16px;font-size:14px;line-height:1.5;color:#475569;">
                Kami menerima permintaan untuk mengatur ulang password akun SIAKAD Anda.
                Masukkan kode berikut di halaman verifikasi:
            </p>

            <div style="text-align:center;margin:20px 0;">
                <span style="display:inline-block;background:#eef3fe;border:1px dashed #1f3258;border-radius:10px;padding:14px 28px;font-size:32px;font-weight:bold;letter-spacing:10px;color:#1f3258;">{{ $kode }}</span>
            </div>

            <p style="margin:0 0 8px;font-size:13px;color:#475569;">Kode berlaku selama <strong>{{ $menit }} menit</strong> dan hanya bisa dipakai satu kali.</p>
            <p style="margin:0;font-size:13px;color:#b91c1c;">Jangan bagikan kode ini kepada siapa pun, termasuk pihak yang mengaku dari sekolah.</p>

            <hr style="border:none;border-top:1px solid #e2e8f0;margin:20px 0;">
            <p style="margin:0;font-size:12px;color:#64748b;">Jika Anda tidak meminta reset password, abaikan email ini. Password Anda tidak akan berubah.</p>
        </div>
    </div>
</body>
</html>
'@

Tulis 'resources\views\emails\otp-password-text.blade.php' @'
Halo, {{ $nama }}.

Kode verifikasi SIAKAD Anda: {{ $kode }}

Kode berlaku {{ $menit }} menit dan hanya bisa dipakai satu kali.
Jangan bagikan kode ini kepada siapa pun.

Jika Anda tidak meminta reset password, abaikan email ini.
'@

Tulis 'resources\views\layouts\auth-glass.blade.php' @'
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('judul', 'Lupa Password') - SMA Negeri 1 Sukamara</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Inter', ui-sans-serif, system-ui, sans-serif; }

        /* Foto sekolah. Simpan di: public/images/bg_sekolah.jpeg
           Kalau gerbang kurang pas, ubah "center" jadi mis. "60% center" */
        .login-photo {
            position: absolute;
            inset: 0;
            background-image: url('{{ asset("images/bg_sekolah.jpeg") }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            animation: photoZoom 2s cubic-bezier(.22, 1, .36, 1) both;
        }

        /* ===== Animasi masuk ===== */
        @keyframes photoZoom { from { transform: scale(1.12); opacity: .3; } to { transform: scale(1); opacity: 1; } }
        @keyframes swooshIn  { from { transform: translateX(-6%); opacity: 0; } to { transform: none; opacity: 1; } }
        @keyframes fadeUp    { from { opacity: 0; transform: translateY(26px); } to { opacity: 1; transform: none; } }
        @keyframes fadeLeft  { from { opacity: 0; transform: translateX(-34px); } to { opacity: 1; transform: none; } }
        @keyframes popIn     { from { opacity: 0; transform: translateY(14px) scale(.88); } to { opacity: 1; transform: none; } }
        @keyframes shine     { 0% { left: -60%; } 35%, 100% { left: 130%; } }

        .swoosh-in { animation: swooshIn 1.3s cubic-bezier(.22, 1, .36, 1) .1s both; }
        .anim-up   { animation: fadeUp .8s cubic-bezier(.22, 1, .36, 1) var(--d, 0s) backwards; }
        .anim-left { animation: fadeLeft .9s cubic-bezier(.22, 1, .36, 1) var(--d, 0s) backwards; }
        .anim-pop  { animation: popIn .7s cubic-bezier(.34, 1.56, .64, 1) var(--d, 0s) backwards; }

        /* Efek tombol: naik sedikit saat disentuh + kilau berkala */
        .btn-login { position: relative; overflow: hidden; transition: transform .2s ease, filter .2s ease; }
        .btn-login:hover { transform: translateY(-2px); }
        .btn-login:active { transform: none; }
        .btn-login::after {
            content: '';
            position: absolute;
            top: 0; left: -60%;
            width: 40%; height: 100%;
            background: linear-gradient(120deg, transparent, rgba(255, 255, 255, .35), transparent);
            transform: skewX(-20deg);
            animation: shine 4s ease-in-out 2.5s infinite;
        }

        /* Hormati pengguna yang mematikan animasi di perangkatnya */
        @media (prefers-reduced-motion: reduce) {
            .login-photo, .swoosh-in, .anim-up, .anim-left, .anim-pop, .btn-login::after { animation: none !important; }
        }
    </style>
</head>

<body class="antialiased text-slate-800">

    {{-- Bentuk lengkung pemotong panel kiri (hanya dipakai di layar besar) --}}
    <svg width="0" height="0" class="absolute" aria-hidden="true">
        <defs>
            <clipPath id="leftClip" clipPathUnits="objectBoundingBox">
                <path d="M0,0 H0.36 C0.30,0.28 0.37,0.7 0.46,1 H0 Z"/>
            </clipPath>
        </defs>
    </svg>

    <div class="relative min-h-screen overflow-hidden bg-slate-200">

        <div class="login-photo"></div>

        {{-- Panel kiri berkaca buram dengan tepi lengkung --}}
        <div class="swoosh-in hidden lg:block absolute inset-0 bg-white/75 backdrop-blur-md" style="clip-path: url(#leftClip)"></div>

        {{-- Garis lengkung biru + emas --}}
        <svg class="swoosh-in hidden lg:block pointer-events-none absolute inset-0 h-full w-full" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true">
            <path d="M36,0 C30,28 37,70 46,100" fill="none" stroke="#ffffff" stroke-opacity=".45" stroke-width="44" vector-effect="non-scaling-stroke"/>
            <path d="M36.6,0 C30.6,28 37.6,70 46.6,100" fill="none" stroke="#1e3a8a" stroke-width="18" vector-effect="non-scaling-stroke"/>
            <path d="M38,0 C32,28 39,70 48,100" fill="none" stroke="#d6b25e" stroke-width="3" vector-effect="non-scaling-stroke"/>
        </svg>

        <div class="relative z-10 flex min-h-screen flex-col lg:flex-row">

            {{-- ============ KIRI: branding ============ --}}
            <section class="flex flex-col justify-between gap-10 bg-white/80 p-6 backdrop-blur-md sm:p-10 lg:w-[42%] lg:bg-transparent lg:p-14 lg:backdrop-blur-none">

                <div class="anim-left flex items-center gap-4" style="--d:.4s">
                    {{-- Ganti dengan <img src="{{ asset('images/logo.png') }}" class="h-[78px] w-[78px]"> jika punya logo sendiri --}}
                    <svg class="h-[78px] w-[78px] shrink-0" viewBox="0 0 80 80" fill="none">
                        <circle cx="40" cy="40" r="38" fill="#1e3a8a" stroke="#c9a24b" stroke-width="3"/>
                        <circle cx="40" cy="40" r="28" fill="#fff"/>
                        <path d="M40 17 24 24.5l16 7.5 16-7.5L40 17Z" fill="#1e3a8a"/>
                        <path d="M31 28.5v5c0 2 4 4 9 4s9-2 9-4v-5l-9 4-9-4Z" fill="#12306e"/>
                        <path d="M28 41c4-2 8-2 12 0 4-2 8-2 12 0v12c-4-2-8-2-12 0-4-2-8-2-12 0V41Z" fill="#dbe6ff" stroke="#1e3a8a" stroke-width="1.6"/>
                    </svg>
                    <div class="leading-tight">
                        <div class="text-xl font-extrabold text-slate-900 sm:text-2xl">SMA NEGERI 1 SUKAMARA</div>
                        <div class="mt-0.5 text-sm text-slate-600">SIAKAD &bull; Portal Akademik Terpadu</div>
                    </div>
                </div>

                <div class="anim-left" style="--d:.65s">
                    <p class="text-2xl font-light text-slate-700">@yield('kiri-kecil')</p>
                    <h1 class="mt-1 text-4xl font-extrabold leading-tight text-[#0f1f3d] sm:text-5xl">@yield('kiri-judul')</h1>
                    <p class="mt-4 max-w-md text-lg leading-snug text-slate-700">@yield('kiri-teks')</p>
                </div>

                <div></div>
            </section>

            {{-- ============ KANAN: kartu (isi berbeda tiap halaman) ============ --}}
            <section class="flex items-center justify-center px-4 py-10 sm:px-8 lg:ml-auto lg:w-[38%] lg:py-10 lg:pl-0 lg:pr-14">
                <div class="anim-up w-full max-w-md rounded-3xl border border-white/70 bg-white/75 p-7 shadow-[0_20px_50px_-12px_rgba(15,23,42,.35)] backdrop-blur-xl sm:p-8" style="--d:.6s">
                    @yield('kartu')
                </div>
            </section>
        </div>
    </div>

</body>
</html>
'@

Tulis 'resources\views\auth\forgot-password.blade.php' @'
@extends('layouts.auth-glass')

@section('judul', 'Lupa Password')
@section('kiri-kecil', 'Lupa Password?')
@section('kiri-judul')
    Pulihkan Akses<br>Akun Anda
@endsection
@section('kiri-teks', 'Masukkan email akun Anda. Kami akan mengirim kode verifikasi 6 angka ke email tersebut.')

@section('kartu')
    <h2 class="text-2xl font-extrabold uppercase tracking-tight text-[#14307a]">Lupa Password</h2>
    <div class="mt-1.5 h-1 w-12 rounded-full bg-[#d6b25e]"></div>

    <p class="mt-4 text-sm leading-relaxed text-slate-600">
        Masukkan alamat email akun Anda. Kode verifikasi 6 angka akan dikirim ke email tersebut.
    </p>

    <form method="POST" action="{{ route('password.otp.kirim') }}" class="mt-5">
        @csrf

        <div>
            <label for="email" class="block text-sm font-medium text-slate-800">Email</label>
            <div class="relative mt-1.5">
                <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-blue-800">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M3 5h18a1 1 0 0 1 1 1v.4l-10 6.2L2 6.4V6a1 1 0 0 1 1-1Zm19 3.7V18a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V8.7l10 6.2 10-6.2Z"/></svg>
                </span>
                <input id="email" type="email" name="email" value="{{ old('email') }}"
                    required autofocus placeholder="nama@siakad.com"
                    class="block w-full rounded-full border-slate-200 bg-white py-3 pl-12 pr-4 text-sm shadow-md focus:border-blue-800 focus:ring-blue-800" />
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <button type="submit" class="btn-login mt-6 inline-flex w-full items-center justify-center gap-2 rounded-full bg-gradient-to-b from-[#2459b8] to-[#0f3a7d] px-4 py-3.5 text-sm font-bold uppercase tracking-wide text-white shadow-lg ring-2 ring-[#e0c07a]/80 transition hover:brightness-110 focus:outline-none">
            Kirim Kode Verifikasi
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/></svg>
        </button>
    </form>

    <p class="mt-5 text-center text-sm text-slate-600">
        Ingat password Anda?
        <a href="{{ route('login') }}" class="font-medium text-blue-800 hover:underline">Kembali ke halaman login</a>
    </p>
@endsection
'@

Tulis 'resources\views\auth\verify-otp.blade.php' @'
@extends('layouts.auth-glass')

@section('judul', 'Verifikasi Kode')
@section('kiri-kecil', 'Cek Email Anda')
@section('kiri-judul')
    Masukkan Kode<br>Verifikasi
@endsection
@section('kiri-teks', 'Kode 6 angka sudah dikirim ke email Anda. Periksa juga folder Spam jika belum terlihat.')

@section('kartu')
    <h2 class="text-2xl font-extrabold uppercase tracking-tight text-[#14307a]">Verifikasi Kode</h2>
    <div class="mt-1.5 h-1 w-12 rounded-full bg-[#d6b25e]"></div>

    <p class="mt-4 text-sm leading-relaxed text-slate-600">
        Kode 6 angka dikirim ke <strong class="text-slate-800">{{ $emailTersamar }}</strong>.
        Kode berlaku {{ $menit }} menit.
    </p>

    @if (session('status'))
        <div class="mt-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.otp.verifikasi') }}" class="mt-5">
        @csrf

        <label for="kode" class="block text-sm font-medium text-slate-800">Kode verifikasi</label>
        <input id="kode" type="text" name="kode" inputmode="numeric" autocomplete="one-time-code"
               maxlength="6" pattern="[0-9]*" required autofocus placeholder="000000"
               oninput="this.value = this.value.replace(/\D/g, '')"
               class="mt-1.5 block w-full rounded-full border-slate-200 bg-white py-3 text-center text-2xl font-bold tracking-[0.5em] text-[#1f3258] shadow-md focus:border-blue-800 focus:ring-blue-800" />
        <x-input-error :messages="$errors->get('kode')" class="mt-2" />

        <button type="submit" class="btn-login mt-6 inline-flex w-full items-center justify-center gap-2 rounded-full bg-gradient-to-b from-[#2459b8] to-[#0f3a7d] px-4 py-3.5 text-sm font-bold uppercase tracking-wide text-white shadow-lg ring-2 ring-[#e0c07a]/80 transition hover:brightness-110 focus:outline-none">
            Verifikasi
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/></svg>
        </button>
    </form>

    <div class="mt-5 flex items-center justify-between text-sm">
        <form method="POST" action="{{ route('password.otp.ulang') }}">
            @csrf
            <button type="submit" class="font-medium text-blue-800 hover:underline">Kirim ulang kode</button>
        </form>
        <a href="{{ route('password.request') }}" class="font-medium text-slate-600 hover:underline">Ganti email</a>
    </div>
@endsection
'@

Tulis 'resources\views\auth\new-password.blade.php' @'
@extends('layouts.auth-glass')

@section('judul', 'Password Baru')
@section('kiri-kecil', 'Kode Benar')
@section('kiri-judul')
    Buat Password<br>Baru
@endsection
@section('kiri-teks', 'Pilih password baru yang kuat dan mudah Anda ingat. Setelah disimpan, silakan login kembali.')

@section('kartu')
    <h2 class="text-2xl font-extrabold uppercase tracking-tight text-[#14307a]">Password Baru</h2>
    <div class="mt-1.5 h-1 w-12 rounded-full bg-[#d6b25e]"></div>

    <form method="POST" action="{{ route('password.otp.simpan') }}" class="mt-5" x-data="{ show: false }">
        @csrf

        <div>
            <label for="password" class="block text-sm font-medium text-slate-800">Password baru</label>
            <div class="relative mt-1.5">
                <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-blue-800"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a5 5 0 0 0-5 5v3H6a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8a2 2 0 0 0-2-2h-1V7a5 5 0 0 0-5-5Zm-3 8V7a3 3 0 1 1 6 0v3H9Z"/></svg></span>
                <input id="password" :type="show ? 'text' : 'password'" name="password" required autofocus
                       autocomplete="new-password" placeholder="Minimal 8 karakter"
                       class="block w-full rounded-full border-slate-200 bg-white py-3 pl-12 pr-12 text-sm shadow-md focus:border-blue-800 focus:ring-blue-800" />
                <button type="button" @click="show = !show"
                        class="absolute inset-y-0 right-0 flex items-center pr-4 text-slate-500 hover:text-slate-800"
                        aria-label="Tampilkan atau sembunyikan password">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3" fill="currentColor"/></svg>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-5">
            <label for="password_confirmation" class="block text-sm font-medium text-slate-800">Ulangi password baru</label>
            <div class="relative mt-1.5">
                <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-blue-800"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a5 5 0 0 0-5 5v3H6a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8a2 2 0 0 0-2-2h-1V7a5 5 0 0 0-5-5Zm-3 8V7a3 3 0 1 1 6 0v3H9Z"/></svg></span>
                <input id="password_confirmation" :type="show ? 'text' : 'password'" name="password_confirmation" required
                       autocomplete="new-password" placeholder="Ketik ulang password"
                       class="block w-full rounded-full border-slate-200 bg-white py-3 pl-12 pr-4 text-sm shadow-md focus:border-blue-800 focus:ring-blue-800" />
            </div>
        </div>

        <button type="submit" class="btn-login mt-6 inline-flex w-full items-center justify-center gap-2 rounded-full bg-gradient-to-b from-[#2459b8] to-[#0f3a7d] px-4 py-3.5 text-sm font-bold uppercase tracking-wide text-white shadow-lg ring-2 ring-[#e0c07a]/80 transition hover:brightness-110 focus:outline-none">
            Simpan Password Baru
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/></svg>
        </button>
    </form>
@endsection
'@

$rute = @'
// ---- Lupa password dengan kode OTP 6 angka ----
Route::middleware('guest')->group(function () {
    Route::post('/lupa-password/kirim-kode', [\App\Http\Controllers\Auth\OtpPasswordController::class, 'kirim'])
        ->middleware('throttle:5,1')->name('password.otp.kirim');
    Route::get('/lupa-password/verifikasi', [\App\Http\Controllers\Auth\OtpPasswordController::class, 'formKode'])
        ->name('password.otp.form');
    Route::post('/lupa-password/verifikasi', [\App\Http\Controllers\Auth\OtpPasswordController::class, 'verifikasi'])
        ->middleware('throttle:10,1')->name('password.otp.verifikasi');
    Route::post('/lupa-password/kirim-ulang', [\App\Http\Controllers\Auth\OtpPasswordController::class, 'kirimUlang'])
        ->middleware('throttle:3,1')->name('password.otp.ulang');
    Route::get('/lupa-password/baru', [\App\Http\Controllers\Auth\OtpPasswordController::class, 'formBaru'])
        ->name('password.otp.baru');
    Route::post('/lupa-password/baru', [\App\Http\Controllers\Auth\OtpPasswordController::class, 'simpan'])
        ->name('password.otp.simpan');
});
'@

$web = Join-Path (Get-Location) 'routes\web.php'
if (Select-String -Path $web -Pattern 'password.otp.kirim' -Quiet) {
    Write-Host "SKIP routes\web.php (route OTP sudah ada)" -ForegroundColor Yellow
} else {
    [System.IO.File]::AppendAllText($web, "`r`n" + $rute + "`r`n", $utf8)
    Write-Host "OK  routes\web.php (route OTP ditambahkan di akhir file)" -ForegroundColor Green
}
php artisan view:clear
php artisan route:clear
Write-Host ""
Write-Host "Selesai. Langkah berikutnya: php artisan migrate" -ForegroundColor Cyan
