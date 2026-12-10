<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Konfirmasi Reset Kata Sandi</title></head>
<body style="font-family: Arial, sans-serif; background:#FAF8F5; padding:24px; color:#1E293B;">
  <div style="max-width:520px; margin:0 auto; background:#FFFFFF; border-radius:16px; padding:28px; border:1px solid #E2E8F0;">
    <h2 style="color:#112250; margin-top:0;">Konfirmasi Atur Ulang Kata Sandi SIPKM-DKKA</h2>
    <p>Halo <strong><?= esc($user['namaLengkap']) ?></strong>,</p>
    <p>Kami menerima permintaan untuk mengatur ulang kata sandi akun SIPKM-DKKA Anda. Tautan ini berlaku selama <strong>15 menit</strong> dan hanya dapat dipakai satu kali.</p>
    <p style="margin:24px 0;">
      <a href="<?= esc($verifyUrl) ?>" style="display:inline-block; background:#112250; color:#FFFFFF; padding:12px 20px; border-radius:10px; text-decoration:none; font-weight:bold;">Ya, Ini Saya — Ubah Sandi</a>
      &nbsp;&nbsp;
      <a href="<?= esc($rejectUrl) ?>" style="display:inline-block; background:#F1F5F9; color:#334155; padding:12px 20px; border-radius:10px; text-decoration:none; font-weight:bold;">Bukan Saya (Abaikan)</a>
    </p>
    <p style="font-size:12px; color:#64748B;">Jika Anda tidak merasa mengajukan permintaan ini, cukup abaikan surel ini — kata sandi Anda tetap aman.</p>
  </div>
</body>
</html>
