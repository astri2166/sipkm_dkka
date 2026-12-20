<?php
$prop     = $proposal ?? [];
$adm      = $penAdm ?? null;
$sub      = $penSub ?? null;
$hasAdm   = $adm && ($adm['statusPenugasan'] ?? '') === 'Selesai' && ! empty($adm['ttdPeninjau']);
$hasSub   = $sub && ($sub['statusPenugasan'] ?? '') === 'Selesai' && ! empty($sub['ttdPeninjau']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title><?= esc($title) ?></title>
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <link rel="stylesheet" href="<?= base_url('assets/css/sipkm-ui.css') ?>">
</head>
<body class="bg-slate-100 p-4 sm:p-8 text-slate-900">
  <div class="no-print max-w-4xl mx-auto mb-4 flex flex-wrap items-center justify-between gap-3 bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
    <div>
      <p class="text-xs font-extrabold text-[#112250]">Pratinjau Resmi Surat Hasil Peninjauan Proposal PKM (2 TTD Dosen Peninjau)</p>
      <?php if (! $hasAdm || ! $hasSub): ?>
        <p class="text-[11px] font-bold text-amber-700 mt-0.5">Menunggu peninjauan Administrasi &amp; Substansi selesai keduanya agar kedua TTD Peninjau tercantum lengkap.</p>
      <?php endif; ?>
    </div>
    <button type="button" onclick="window.print()" class="px-5 py-2.5 rounded-xl bg-[#112250] text-white text-xs font-extrabold hover:bg-[#3C507D]">
      Unduh / Cetak PDF (2 TTD Peninjau)
    </button>
  </div>

  <div class="print-sheet max-w-4xl mx-auto bg-white p-8 sm:p-10 rounded-xl shadow-md border border-slate-200 space-y-6 text-xs leading-relaxed">
    <!-- KOP SURAT UNIVERSITAS BUDI LUHUR -->
    <div class="flex items-center gap-5 pb-4 border-b-4 border-double border-[#112250] font-serif-kop">
      <img src="<?= base_url('assets/img/logo-budiluhur.png') ?>" alt="Logo Universitas Budi Luhur" class="w-16 h-16 object-contain shrink-0">
      <div class="flex-1 text-center">
        <p class="text-sm font-bold tracking-wider uppercase">Universitas Budi Luhur</p>
        <p class="text-base font-extrabold uppercase text-[#112250]">Direktorat Kemahasiswaan dan Karir Alumni (DKKA)</p>
        <p class="text-[11px] text-slate-600">Jl. Raya Ciledug, Petukangan Utara, Pesanggrahan, Jakarta Selatan 12260 · Telp. (021) 585-3753</p>
      </div>
    </div>

    <div class="text-center space-y-1">
      <h1 class="text-sm font-extrabold uppercase underline">Surat Hasil Peninjauan Proposal PKM Tahun <?= esc($prop['tahunPeriode'] ?? date('Y')) ?></h1>
      <p class="text-[11px] text-slate-500">Gabungan Evaluasi Peninjau Administrasi &amp; Peninjau Substansi DKKA</p>
    </div>

    <!-- IDENTITAS KELOMPOK & ANGGOTA -->
    <table class="w-full border border-slate-400 border-collapse">
      <tr>
        <td class="border border-slate-400 p-2 font-bold bg-slate-50 w-52">Nama Kelompok / Skema</td>
        <td class="border border-slate-400 p-2"><?= esc($prop['namaKelompok'] ?? '-') ?> · <strong><?= esc($prop['jenisPKM'] ?? '-') ?></strong></td>
      </tr>
      <tr>
        <td class="border border-slate-400 p-2 font-bold bg-slate-50">Judul Proposal</td>
        <td class="border border-slate-400 p-2 font-semibold"><?= esc($prop['judulProposal'] ?? '-') ?></td>
      </tr>
      <tr>
        <td class="border border-slate-400 p-2 font-bold bg-slate-50">Peninjau Administrasi</td>
        <td class="border border-slate-400 p-2"><?= esc($adm['namaPeninjau'] ?? 'Belum Di-plotting') ?><?= ! empty($adm['nipPeninjau']) ? ' (NIP: ' . esc($adm['nipPeninjau']) . ')' : '' ?></td>
      </tr>
      <tr>
        <td class="border border-slate-400 p-2 font-bold bg-slate-50">Peninjau Substansi</td>
        <td class="border border-slate-400 p-2"><?= esc($sub['namaPeninjau'] ?? 'Belum Di-plotting') ?><?= ! empty($sub['nipPeninjau']) ? ' (NIP: ' . esc($sub['nipPeninjau']) . ')' : '' ?></td>
      </tr>
      <tr>
        <td class="border border-slate-400 p-2 font-bold bg-slate-50 align-top">Susunan Tim Pengusul</td>
        <td class="border border-slate-400 p-2">
          <ol class="list-decimal pl-4 space-y-0.5">
            <?php foreach ($anggota as $m): ?>
              <li>
                <strong><?= $m['role'] === 'Ketua' ? 'Ketua' : 'Anggota' ?>:</strong>
                <?= esc($m['namaLengkap']) ?> (<?= esc($m['nim']) ?> — <?= esc($m['programStudi']) ?>)
              </li>
            <?php endforeach; ?>
          </ol>
        </td>
      </tr>
    </table>

    <!-- TABEL A: HASIL PENILAIAN ADMINISTRASI -->
    <div class="space-y-2">
      <h2 class="font-extrabold uppercase text-[#112250]">A. Hasil Pemeriksaan Aspek Administrasi</h2>
      <?php if (! $hasAdm): ?>
        <p class="p-3 rounded border border-dashed border-amber-400 text-amber-800 bg-amber-50/50 font-semibold">Menunggu hasil peninjauan &amp; TTD Dosen Peninjau Administrasi.</p>
      <?php else: ?>
        <table class="w-full border border-slate-400 border-collapse">
          <thead>
            <tr class="bg-slate-100">
              <th class="border border-slate-400 p-2 w-12 text-center">No</th>
              <th class="border border-slate-400 p-2 text-left">Aspek Temuan Administrasi</th>
              <th class="border border-slate-400 p-2 text-left">Catatan Peninjau</th>
            </tr>
          </thead>
          <tbody>
            <?php if (! empty($parsedAdmin['semua_sesuai']) || empty($parsedAdmin['items'])): ?>
              <tr><td colspan="3" class="border border-slate-400 p-2 text-center font-semibold text-emerald-700">Seluruh aspek administrasi proposal dinyatakan sesuai.</td></tr>
            <?php else: ?>
              <?php foreach ($parsedAdmin['items'] as $it): ?>
                <tr>
                  <td class="border border-slate-400 p-2 text-center font-bold"><?= (int) $it['no'] ?></td>
                  <td class="border border-slate-400 p-2"><?= esc($it['aspek']) ?></td>
                  <td class="border border-slate-400 p-2"><?= esc($it['note'] ?: '-') ?></td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
        <?php if (! empty($parsedAdmin['catatan_tambahan'])): ?>
          <p><strong>Catatan Tambahan Administrasi:</strong> <?= esc($parsedAdmin['catatan_tambahan']) ?></p>
        <?php endif; ?>
      <?php endif; ?>
    </div>

    <!-- TABEL B: HASIL PENILAIAN SUBSTANSI -->
    <div class="space-y-2">
      <h2 class="font-extrabold uppercase text-[#112250]">B. Hasil Penilaian Substansi (<?= esc($prop['jenisPKM'] ?? '-') ?>)</h2>
      <?php if (! $hasSub): ?>
        <p class="p-3 rounded border border-dashed border-amber-400 text-amber-800 bg-amber-50/50 font-semibold">Menunggu hasil peninjauan &amp; TTD Dosen Peninjau Substansi.</p>
      <?php else: ?>
        <table class="w-full border border-slate-400 border-collapse">
          <thead>
            <tr class="bg-slate-100">
              <th class="border border-slate-400 p-2 text-left">Kriteria Substansi</th>
              <th class="border border-slate-400 p-2 text-center w-16">Bobot</th>
              <th class="border border-slate-400 p-2 text-center w-16">Skor</th>
              <th class="border border-slate-400 p-2 text-center w-20">Nilai</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($parsedSubst['rows'] ?? [] as $r): ?>
              <tr>
                <td class="border border-slate-400 p-2"><?= esc($r['kriteria']) ?><?= ! empty($r['note']) ? '<br><span class="text-slate-500">Catatan: ' . esc($r['note']) . '</span>' : '' ?></td>
                <td class="border border-slate-400 p-2 text-center"><?= (int) $r['bobot'] ?>%</td>
                <td class="border border-slate-400 p-2 text-center"><?= (int) $r['skor'] ?></td>
                <td class="border border-slate-400 p-2 text-center font-bold"><?= (int) $r['nilai'] ?></td>
              </tr>
            <?php endforeach; ?>
            <tr class="bg-slate-50 font-extrabold">
              <td colspan="3" class="border border-slate-400 p-2 text-right">Total Nilai Substansi</td>
              <td class="border border-slate-400 p-2 text-center"><?= (int) ($parsedSubst['total_nilai'] ?? 0) ?> / 700</td>
            </tr>
          </tbody>
        </table>
        <?php if (! empty($parsedSubst['komentar'])): ?>
          <p><strong>Komentar Substansi:</strong> <?= esc($parsedSubst['komentar']) ?></p>
        <?php endif; ?>
      <?php endif; ?>
    </div>

    <!-- BLOK 2 TTD DOSEN PENINJAU BERDAMPINGAN (KIRI: ADMINISTRASI, KANAN: SUBSTANSI; TANPA TTD PEMBIMBING) -->
    <div class="grid grid-cols-2 gap-8 pt-6 border-t border-slate-200 text-center">
      <div class="space-y-2">
        <p>Jakarta, <?= esc($adm['tglSelesaiTinjau'] ?? date('Y-m-d')) ?><br><strong>Dosen Peninjau Administrasi</strong></p>
        <div class="h-24 flex items-center justify-center">
          <?php if ($hasAdm): ?>
            <img src="<?= base_url($adm['ttdPeninjau']) ?>" alt="TTD Peninjau Administrasi" class="max-h-20 object-contain">
          <?php else: ?>
            <span class="px-3 py-1.5 rounded border border-dashed border-amber-400 text-amber-700 font-bold text-[11px]">Menunggu TTD Peninjau</span>
          <?php endif; ?>
        </div>
        <p class="font-bold underline"><?= esc($adm['namaPeninjau'] ?? '-') ?></p>
        <p class="text-[11px] text-slate-500">NIP <?= esc($adm['nipPeninjau'] ?? '-') ?></p>
      </div>

      <div class="space-y-2">
        <p>Jakarta, <?= esc($sub['tglSelesaiTinjau'] ?? date('Y-m-d')) ?><br><strong>Dosen Peninjau Substansi</strong></p>
        <div class="h-24 flex items-center justify-center">
          <?php if ($hasSub): ?>
            <img src="<?= base_url($sub['ttdPeninjau']) ?>" alt="TTD Peninjau Substansi" class="max-h-20 object-contain">
          <?php else: ?>
            <span class="px-3 py-1.5 rounded border border-dashed border-amber-400 text-amber-700 font-bold text-[11px]">Menunggu TTD Peninjau</span>
          <?php endif; ?>
        </div>
        <p class="font-bold underline"><?= esc($sub['namaPeninjau'] ?? '-') ?></p>
        <p class="text-[11px] text-slate-500">NIP <?= esc($sub['nipPeninjau'] ?? '-') ?></p>
      </div>
    </div>
  </div>
</body>
</html>
