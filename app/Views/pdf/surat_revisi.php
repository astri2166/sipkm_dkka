<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Surat Pengesahan Hasil Revisi Proposal PKM — <?= esc($tracking['nama_kelompok'] ?? '') ?></title>
  <style>
    @page { size: A4; margin: 18mm; }
    body { font-family: "Times New Roman", Times, serif; font-size: 11.5pt; color: #0f172a; line-height: 1.5; margin: 0; padding: 24px; }
    .kop { text-align: center; border-bottom: 3px double #0D2448; padding-bottom: 10px; margin-bottom: 18px; }
    .kop h2 { margin: 0; font-size: 14pt; color: #0D2448; text-transform: uppercase; }
    .kop h3 { margin: 2px 0; font-size: 12pt; color: #0D2448; }
    .kop p { margin: 2px 0; font-size: 9.5pt; color: #475569; }
    .judul-surat { text-align: center; margin-bottom: 16px; }
    .judul-surat h4 { margin: 0; font-size: 12.5pt; text-decoration: underline; text-transform: uppercase; }
    table.meta { width: 100%; border-collapse: collapse; margin-bottom: 14px; font-size: 11pt; }
    table.meta td { padding: 3px 6px; vertical-align: top; }
    table.tim { width: 100%; border-collapse: collapse; margin-bottom: 16px; font-size: 10.5pt; }
    table.tim th, table.tim td { border: 1px solid #cbd5e1; padding: 6px 8px; }
    table.tim th { background: #f1f5f9; text-align: left; }
    .card-revisi { border: 1px solid #94a3b8; border-radius: 6px; padding: 12px; margin-bottom: 12px; background: #f8fafc; }
    .card-revisi-title { font-weight: bold; color: #0D2448; border-bottom: 1px solid #cbd5e1; padding-bottom: 4px; margin-bottom: 6px; }
    .ttd-area { width: 100%; margin-top: 24px; text-align: right; }
    .ttd-box { display: inline-block; width: 270px; text-align: center; }
    .no-print { margin-bottom: 18px; padding: 12px 16px; background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 8px; font-family: sans-serif; font-size: 13px; display: flex; justify-content: space-between; align-items: center; }
    @media print { .no-print { display: none; } body { padding: 0; } }
  </style>
</head>
<body>
  <div class="no-print">
    <div>
      <strong>Surat Revisi Digital Ber-TTD:</strong> Gunakan tombol di samping lalu pilih <em>Save as PDF</em> untuk digabungkan ke Folder Drive Revisi Final.
    </div>
    <button onclick="window.print()" style="padding: 8px 16px; background: #0D2448; color: #fff; border: none; border-radius: 6px; font-weight: 600; cursor: pointer;">
      Cetak / Simpan PDF
    </button>
  </div>

  <div class="kop">
    <h2>Universitas Budi Luhur</h2>
    <h3>Direktorat Kemahasiswaan dan Karir Alumni (DKKA)</h3>
    <p>Jl. Ciledug Raya, Petukangan Utara, Jakarta Selatan 12260 — Sistem Informasi Pengelolaan PKM (SIPKM-DKKA)</p>
  </div>

  <div class="judul-surat">
    <h4>Surat Pengesahan Hasil Revisi Proposal PKM</h4>
    <div style="font-size: 10.5pt;">Periode Akademik <?= esc($tracking['tahun_periode'] ?? date('Y')) ?></div>
  </div>

  <table class="meta">
    <tr><td style="width: 175px;"><strong>Nama Kelompok</strong></td><td>: <?= esc($tracking['nama_kelompok'] ?? '-') ?></td></tr>
    <tr><td><strong>Skema PKM</strong></td><td>: <?= esc($tracking['jenis_pkm'] ?? '-') ?></td></tr>
    <tr><td><strong>Judul Proposal</strong></td><td>: <?= esc($tracking['judul_proposal'] ?? '-') ?></td></tr>
    <tr><td><strong>Ketua Kelompok</strong></td><td>: <?= esc($tracking['nama_ketua'] ?? '-') ?> (NIM: <?= esc($tracking['nim_ketua'] ?? '-') ?>)</td></tr>
    <tr><td><strong>Dosen Peninjau</strong></td><td>: <?= esc($tracking['nama_peninjau'] ?? '-') ?> (NIP: <?= esc($tracking['nip_peninjau'] ?? '-') ?>)</td></tr>
    <tr><td><strong>Dosen Pembimbing</strong></td><td>: <?= esc($tracking['nama_pembimbing'] ?? '-') ?> (NIP: <?= esc($tracking['nip_pembimbing'] ?? '-') ?>)</td></tr>
  </table>

  <table class="tim">
    <thead>
      <tr>
        <th style="width: 40px; text-align: center;">No</th>
        <th>NIM</th>
        <th>Nama Mahasiswa</th>
        <th>Program Studi</th>
        <th style="text-align: center;">Peran</th>
      </tr>
    </thead>
    <tbody>
      <?php $no = 1; foreach (($anggota ?? []) as $ang): ?>
        <tr>
          <td style="text-align: center;"><?= $no++ ?></td>
          <td><?= esc($ang['nim'] ?? '-') ?></td>
          <td><?= esc($ang['nama_lengkap'] ?? '-') ?></td>
          <td><?= esc($ang['program_studi'] ?? '-') ?></td>
          <td style="text-align: center;"><?= esc($ang['role'] ?? 'Member') ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <div class="card-revisi">
    <div class="card-revisi-title">Card 1 — Catatan Evaluasi Administrasi (Dosen Peninjau)</div>
    <div><?= nl2br(esc($tracking['catatan_administrasi'] ?? '-')) ?></div>
  </div>

  <div class="card-revisi">
    <div class="card-revisi-title">Card 2 — Catatan Evaluasi Substansi (Dosen Peninjau)</div>
    <div><?= nl2br(esc($tracking['catatan_substansi'] ?? '-')) ?></div>
  </div>

  <p style="font-size: 11pt;">
    Berdasarkan pemeriksaan dokumen Google Drive hasil perbaikan tim mahasiswa terhadap catatan evaluasi di atas, proposal ini dinyatakan <strong>telah direvisi dan disetujui</strong> untuk dikumpulkan sebagai berkas Revisi Final ke DKKA Universitas Budi Luhur.
  </p>

  <div class="ttd-area">
    <div class="ttd-box">
      <div>Jakarta, <?= esc($tracking['tgl_ttd_pembimbing'] ?? date('Y-m-d')) ?></div>
      <div><strong>Dosen Pembimbing PKM,</strong></div>
      <?php if (! empty($tracking['ttd_pembimbing'])): ?>
        <img src="<?= esc($tracking['ttd_pembimbing']) ?>" alt="TTD Digital Pembimbing" style="max-height: 92px; max-width: 220px; display: block; margin: 8px auto;">
      <?php else: ?>
        <div style="height: 80px;"></div>
      <?php endif; ?>
      <div style="font-weight: bold; text-decoration: underline;"><?= esc($tracking['nama_pembimbing'] ?? '-') ?></div>
      <div style="font-size: 10.5pt;">NIP. <?= esc($tracking['nip_pembimbing'] ?? '-') ?></div>
    </div>
  </div>
</body>
</html>
