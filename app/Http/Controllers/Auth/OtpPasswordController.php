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