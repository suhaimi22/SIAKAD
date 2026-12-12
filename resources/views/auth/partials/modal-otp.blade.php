@php
    $judul = [1 => 'Lupa Password?', 2 => 'Verifikasi OTP', 3 => 'Password Baru'];
    $aktif = max($langkah, 1);
@endphp
<style>
    .lp { position: fixed; inset: 0; z-index: 60; display: none; overflow-y: auto; padding: 16px; background: rgba(15,23,42,.65); backdrop-filter: blur(4px); }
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
           >&times;</a>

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

<script>
(function () {
    const modal = document.getElementById('modalLupa');
    const kartu = modal.querySelector('.lp-kartu');
    const awal = kartu.innerHTML;
    let alamat = window.location.href;

    // Kirim form di belakang layar, lalu ganti isi pop-up saja
    modal.addEventListener('submit', async function (e) {
        e.preventDefault();
        const form = e.target;
        const tombol = form.querySelector('button');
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
                kartu.innerHTML = baru.querySelector('.lp-kartu').innerHTML;
            } else if (form.action.endsWith('/lupa-password/baru')) {
                kartu.innerHTML = '<h3>Berhasil</h3><p class="lp-pesan ok">Password berhasil diubah. Silakan login.</p><a class="lp-tombol" style="display:block;text-align:center" href="{{ route('login') }}">Tutup</a>';
            } else {
                window.location.reload();
            }
        } catch (err) {
            tombol.disabled = false;
            tombol.innerHTML = teks;
            alert('Gagal memproses (' + err.message + '). Muat ulang halaman lalu coba lagi.');
        }
    });

    // Tutup pop-up tanpa pindah halaman
    modal.addEventListener('click', function (e) {
        const link = e.target.closest('a');
        if (!link) return;
        e.preventDefault();
        modal.classList.remove('buka');
        kartu.innerHTML = awal;
        alamat = window.location.href;
    });
})();
</script>
