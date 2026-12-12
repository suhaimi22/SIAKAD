@php
    $aktif = max($langkah, 1);
    $judul = [1 => 'Lupa Password?', 2 => 'Verifikasi Kode OTP', 3 => 'Buat Password Baru'];
    $ket = [
        1 => 'Masukkan alamat email akun Anda. Kode verifikasi 6 angka akan dikirim ke email tersebut.',
        2 => 'Masukkan 6 digit kode verifikasi yang kami kirimkan ke email Anda.',
        3 => 'Atur kata sandi baru, minimal 8 karakter.',
    ];
    $rute = [1 => 'password.otp.kirim', 2 => 'password.otp.verifikasi', 3 => 'password.otp.simpan'];
    $aksi = [1 => 'Kirim Kode Verifikasi', 2 => 'Verifikasi Kode', 3 => 'Simpan Password'];
@endphp
<style>
    .lp { position: fixed; inset: 0; z-index: 60; display: none; overflow-y: auto; padding: 16px; background: rgba(15,23,42,.65); backdrop-filter: blur(4px); }
    .lp.buka { display: flex; }
    .lp-kartu { margin: auto; width: 100%; max-width: 460px; background: #fff; border-radius: 16px; overflow: hidden; }
    .lp-atas { background: #1a3478; color: #fff; padding: 22px 26px; }
    .lp-atas h3 { font-size: 22px; font-weight: 700; }
    .lp-atas p { margin-top: 4px; font-size: 13px; color: #bfdbfe; }
    .lp-tahap { display: flex; padding: 22px 16px 0; font-size: 11px; text-align: center; color: #94a3b8; }
    .lp-tahap div { flex: 1; position: relative; }
    .lp-tahap div + div::before { content: ''; position: absolute; top: 15px; right: calc(50% + 20px); width: calc(100% - 40px); height: 2px; background: #e2e8f0; }
    .lp-tahap b { display: grid; place-items: center; width: 32px; height: 32px; margin: 0 auto 6px; border-radius: 50%; background: #f1f5f9; }
    .lp-tahap .on { color: #1a3478; font-weight: 700; }
    .lp-tahap .on b { background: #1a3478; color: #fff; }
    .lp-tahap .ok { color: #047857; }
    .lp-tahap .ok b { background: #059669; color: #fff; }
    .lp-isi { padding: 16px 26px 22px; }
    .lp label { display: block; margin: 12px 0 6px; font-size: 13px; font-weight: 600; color: #334155; }
    .lp input:not([type=hidden]) { width: 100%; border: 1px solid #e2e8f0; border-radius: 12px; padding: 12px 14px; font-size: 14px; }
    .lp-otp { display: grid; grid-template-columns: repeat(6, 1fr); gap: 8px; }
    .lp .lp-otp input { padding: 10px 0; text-align: center; font-size: 18px; font-weight: 700; color: #1a3478; }
    .lp-sandi { position: relative; }
    .lp .lp-sandi input { padding-right: 76px; }
    .lp-sandi button { position: absolute; top: 0; bottom: 0; right: 12px; font-size: 12px; color: #1a3478; }
    .lp-kuat { height: 6px; margin-top: 8px; border-radius: 6px; background: #e2e8f0; overflow: hidden; }
    .lp-kuat i { display: block; height: 100%; width: 0; transition: width .3s; }
    .lp-kecil { display: flex; justify-content: space-between; gap: 8px; font-size: 12px; color: #64748b; }
    .lp-link { font-size: 12px; font-weight: 600; color: #1a3478; }
    .lp-link:disabled { opacity: .5; }
    .lp-pesan { margin-bottom: 8px; padding: 10px 12px; border-radius: 12px; font-size: 12px; background: #fef2f2; color: #b91c1c; }
    .lp-pesan.ok { background: #ecfdf5; color: #047857; }
    .lp-bawah { display: flex; justify-content: flex-end; gap: 12px; padding: 16px 26px; border-top: 1px solid #f1f5f9; }
    .lp-batal, .lp-utama { padding: 10px 18px; border-radius: 12px; font-size: 13px; font-weight: 600; }
    .lp-batal { background: #f1f5f9; color: #334155; }
    .lp-utama { background: #1a3478; color: #fff; }
</style>

<div id="modalLupa" class="lp {{ $langkah ? 'buka' : '' }}" role="dialog" aria-modal="true"
     data-login="{{ route('login') }}" data-lupa="{{ route('password.request') }}">
    <div class="lp-kartu" data-langkah="{{ $aktif }}">
        <div class="lp-atas">
            <h3>{{ $judul[$aktif] }}</h3>
            <p>{{ $ket[$aktif] }}</p>
        </div>

        <div class="lp-tahap">
            @foreach ([1 => 'Email Akun', 2 => 'Verifikasi OTP', 3 => 'Password Baru'] as $no => $nama)
                <div class="{{ $no === $aktif ? 'on' : ($no < $aktif ? 'ok' : '') }}"><b>{{ $no < $aktif ? '✓' : $no }}</b>{{ $nama }}</div>
            @endforeach
        </div>

        <form method="POST" action="{{ route($rute[$aktif]) }}">
            @csrf
            <div class="lp-isi">
                @if ($aktif > 1 && session('status'))
                    <div class="lp-pesan ok">{{ session('status') }}</div>
                @endif
                @if ($langkah && $errors->any())
                    <div class="lp-pesan">{{ $errors->first() }}</div>
                @endif

                @if ($aktif === 1)
                    <input type="hidden" name="lupa" value="1">
                    <label for="lp_email">Email Terdaftar</label>
                    <input id="lp_email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@gmail.com" required>
                @elseif ($aktif === 2)
                    <div class="lp-kecil">
                        <span>Email: <strong>{{ $emailTersamar }}</strong></span>
                        <button type="button" class="lp-link" data-ubah>Ubah</button>
                    </div>
                    <div class="lp-kecil" style="margin-top:12px">
                        <span>Kode 6 digit, berlaku {{ $menit }} menit</span>
                        <button type="submit" form="lp-ulang" class="lp-link" data-ulang>Kirim ulang kode</button>
                    </div>
                    <div class="lp-otp" style="margin-top:8px">
                        @for ($i = 1; $i <= 6; $i++)
                            <input inputmode="numeric" maxlength="1" aria-label="Digit {{ $i }}">
                        @endfor
                    </div>
                    <input type="hidden" name="kode">
                @else
                    @foreach (['password' => 'Password Baru', 'password_confirmation' => 'Konfirmasi Password Baru'] as $name => $label)
                        <label for="lp_{{ $name }}">{{ $label }}</label>
                        <div class="lp-sandi">
                            <input id="lp_{{ $name }}" type="password" name="{{ $name }}" minlength="8" autocomplete="new-password" required>
                            <button type="button" data-lihat>Lihat</button>
                        </div>
                        @if ($name === 'password')
                            <div class="lp-kuat"><i></i></div>
                            <div class="lp-kecil"><span data-kuat>Belum diisi</span><span>Min. 8 karakter</span></div>
                        @endif
                    @endforeach
                @endif
            </div>

            <div class="lp-bawah">
                <button type="button" class="lp-batal" data-batal>Batal</button>
                <button type="submit" class="lp-utama">{{ $aksi[$aktif] }} &rarr;</button>
            </div>
        </form>

        @if ($aktif === 2)
            <form id="lp-ulang" method="POST" action="{{ route('password.otp.ulang') }}">@csrf</form>
        @endif
    </div>
</div>

<template id="lp-sukses">
    <div class="lp-atas"><h3>Password Diperbarui</h3><p>Pemulihan akun sudah selesai.</p></div>
    <div class="lp-isi" style="text-align:center">Silakan login dengan password baru Anda.</div>
    <div class="lp-bawah"><button type="button" class="lp-utama" data-batal>Kembali ke Login &rarr;</button></div>
</template>

<script>
(function () {
    const modal = document.getElementById('modalLupa');
    const kartu = modal.querySelector('.lp-kartu');
    let alamat = window.location.href;
    let bolehUlang = 0; // waktu boleh kirim ulang (server memberi jeda 60 detik)
    let selesai = false;

    const kotak = () => Array.from(kartu.querySelectorAll('.lp-otp input'));

    function hitungMundur() {
        const tombol = kartu.querySelector('[data-ulang]');
        if (!tombol) return;
        const sisa = Math.ceil((bolehUlang - Date.now()) / 1000);
        tombol.disabled = sisa > 0;
        tombol.textContent = sisa > 0 ? 'Kirim ulang (' + sisa + ' dtk)' : 'Kirim ulang kode';
    }
    setInterval(hitungMundur, 1000);

    function isiKotak(angka, mulai) {
        const semua = kotak();
        angka.split('').forEach((a, i) => { if (semua[mulai + i]) semua[mulai + i].value = a; });
        semua[Math.min(mulai + angka.length, 5)].focus();
    }

    kartu.addEventListener('input', function (e) {
        const el = e.target;
        if (el.closest('.lp-otp')) {
            const angka = el.value.replace(/\D/g, '');
            el.value = '';
            if (angka) isiKotak(angka, kotak().indexOf(el));
        }
        if (el.name === 'password') {
            const v = el.value;
            const skor = [v.length >= 8, /[A-Z]/.test(v), /\d/.test(v), /[^A-Za-z0-9]/.test(v)].filter(Boolean).length;
            const batang = kartu.querySelector('.lp-kuat i');
            batang.style.width = (skor * 25) + '%';
            batang.style.background = ['#ef4444', '#ef4444', '#f59e0b', '#3b82f6', '#10b981'][skor];
            kartu.querySelector('[data-kuat]').textContent = v ? 'Kekuatan: ' + ['Lemah', 'Lemah', 'Cukup', 'Kuat', 'Sangat Kuat'][skor] : 'Belum diisi';
        }
    });

    kartu.addEventListener('paste', function (e) {
        if (!e.target.closest('.lp-otp')) return;
        e.preventDefault();
        isiKotak(e.clipboardData.getData('text').replace(/\D/g, '').slice(0, 6), 0);
    });

    kartu.addEventListener('keydown', function (e) {
        const i = kotak().indexOf(e.target);
        if (e.key === 'Backspace' && i > 0 && !e.target.value) kotak()[i - 1].focus();
    });

    modal.addEventListener('click', function (e) {
        const el = e.target;
        if (el.matches('[data-lihat]')) {
            const input = el.previousElementSibling;
            input.type = input.type === 'password' ? 'text' : 'password';
            el.textContent = input.type === 'password' ? 'Lihat' : 'Tutup';
        } else if (el.matches('[data-ubah]')) {
            window.location.href = modal.dataset.lupa;
        } else if (el.matches('[data-batal]')) {
            if (selesai || kartu.dataset.langkah !== '1') {
                window.location.href = modal.dataset.login;
            } else {
                modal.classList.remove('buka');
            }
        }
    });

    modal.addEventListener('submit', async function (e) {
        e.preventDefault();
        const form = e.target;
        const kode = form.querySelector('[name=kode]');
        if (kode) kode.value = kotak().map(k => k.value).join('');

        const tombol = e.submitter || form.querySelector('.lp-utama');
        const teks = tombol.innerHTML;
        tombol.disabled = true;
        tombol.textContent = 'Memproses...';

        try {
            const res = await fetch(form.action, { method: 'POST', body: new FormData(form), referrer: alamat });
            if (!res.ok) throw new Error(res.status);

            const halaman = new DOMParser().parseFromString(await res.text(), 'text/html');
            const baru = halaman.getElementById('modalLupa');
            alamat = res.url;

            if (baru && baru.classList.contains('buka')) {
                const isi = baru.querySelector('.lp-kartu');
                if (form.id === 'lp-ulang' || (kartu.dataset.langkah === '1' && isi.dataset.langkah === '2')) {
                    bolehUlang = Date.now() + 60000;
                }
                kartu.innerHTML = isi.innerHTML;
                kartu.dataset.langkah = isi.dataset.langkah;
                hitungMundur();
                const awal = kartu.querySelector('input:not([type=hidden])');
                if (awal) awal.focus();
            } else if (form.action.endsWith('/lupa-password/baru')) {
                selesai = true;
                kartu.innerHTML = document.getElementById('lp-sukses').innerHTML;
            } else {
                window.location.reload();
            }
        } catch (err) {
            tombol.disabled = false;
            tombol.innerHTML = teks;
            alert('Gagal memproses (' + err.message + '). Muat ulang halaman lalu coba lagi.');
        }
    });
})();
</script>