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