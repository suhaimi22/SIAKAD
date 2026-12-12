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