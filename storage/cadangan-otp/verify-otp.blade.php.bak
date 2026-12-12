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