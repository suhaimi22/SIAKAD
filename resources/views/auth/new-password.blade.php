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