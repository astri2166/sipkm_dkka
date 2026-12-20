<?php
$prop      = $proposal ?? [];
$hasTtd    = ! empty($prop['ttdPembimbing']) && ($prop['statusPengajuanTtd'] ?? '') === 'Disetujui & Ber-TTD';
$rincian   = trim((string) ($prop['rincianRevisiKetua'] ?? ''));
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
      <p class="text-xs font-extrabold text-[#112250]">Pratinjau Resmi Surat Pengajuan TTD Dosen Pembimbing PKM</p>
      <p class="text-[11px] text-slate-500 mt-0.5">Status Pengajuan: <strong class="text-[#112250]"><?= esc($prop['statusPengajuanTtd'] ?? 'Belum Diajukan') ?></strong></p>
    </div>
    <button type="button" onclick="window.print()" class="px-5 py-2.5 rounded-xl bg-[#112250] text-white text-xs font-extrabold hover:bg-[#3C507D]">
      Cetak / Simpan sebagai PDF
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
      <h1 class="text-sm font-extrabold uppercase underline">Surat Pengajuan Tanda Tangan Dosen Pembimbing PKM</h1>
      <p class="text-[11px] text-slate-500">Program Kreativitas Mahasiswa (PKM) Tahun Periode <?= esc($prop['tahunPeriode'] ?? date('Y')) ?></p>
    </div>

    <!-- IDENTITAS KELOMPOK & PROPOSAL (OTOMATIS DARI DATABASE) -->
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
        <td class="border border-slate-400 p-2 font-bold bg-slate-50">Dosen Pembimbing</td>
        <td class="border border-slate-400 p-2"><?= esc($prop['namaPembimbing'] ?? '-') ?> (NIP: <?= esc($prop['nipPembimbing'] ?? '-') ?>)</td>
      </tr>
      <tr>
        <td class="border border-slate-400 p-2 font-bold bg-slate-50">Tahun Periode</td>
        <td class="border border-slate-400 p-2"><?= esc($prop['tahunPeriode'] ?? date('Y')) ?></td>
      </tr>
    </table>

    <!-- TABEL SUSUNAN TIM PENGUSUL -->
    <div class="space-y-2">
      <h2 class="font-extrabold uppercase text-[#112250]">Susunan Tim Pengusul</h2>
      <table class="w-full border border-slate-400 border-collapse">
        <thead>
          <tr class="bg-slate-100">
            <th class="border border-slate-400 p-2 w-10 text-center">No</th>
            <th class="border border-slate-400 p-2 text-left">Nama Lengkap</th>
            <th class="border border-slate-400 p-2 text-center w-28">NIM</th>
            <th class="border border-slate-400 p-2 text-left">Program Studi</th>
            <th class="border border-slate-400 p-2 text-center w-24">Peran</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($anggota as $idx => $m): ?>
            <tr>
              <td class="border border-slate-400 p-2 text-center"><?= $idx + 1 ?></td>
              <td class="border border-slate-400 p-2 font-semibold"><?= esc($m['namaLengkap']) ?></td>
              <td class="border border-slate-400 p-2 text-center font-mono"><?= esc($m['nim']) ?></td>
              <td class="border border-slate-400 p-2"><?= esc($m['programStudi']) ?></td>
              <td class="border border-slate-400 p-2 text-center font-bold"><?= $m['role'] === 'Ketua' ? 'Ketua' : 'Anggota' ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <!-- RINCIAN PERBAIKAN / REVISI YANG TELAH DILAKUKAN TIM -->
    <div class="space-y-2">
      <h2 class="font-extrabold uppercase text-[#112250]">Rincian Perbaikan / Revisi yang Telah Dilakukan Tim</h2>
      <div class="p-4 rounded border border-slate-400 bg-slate-50/50 whitespace-pre-line min-h-[100px]">
        <?= $rincian !== '' ? esc($rincian) : 'Belum ada rincian perbaikan yang diisi.' ?>
      </div>
    </div>

    <!-- HANYA 1 BLOK TTD: DOSEN PEMBIMBING (TANPA BLOK PERNYATAAN & TANPA TTD MAHASISWA) -->
    <div class="pt-6 flex justify-end">
      <div class="w-72 text-center space-y-2">
        <p>Jakarta, <?= esc($prop['tglTtdPembimbing'] ?? date('Y-m-d')) ?><br>Menyetujui,<br><strong>Dosen Pembimbing PKM</strong></p>
        <div class="h-24 flex items-center justify-center">
          <?php if ($hasTtd): ?>
            <img src="<?= base_url($prop['ttdPembimbing']) ?>" alt="TTD Dosen Pembimbing" class="max-h-20 object-contain">
          <?php else: ?>
            <span class="px-3 py-1.5 rounded border border-dashed border-amber-400 text-amber-700 font-bold text-[11px]">Menunggu TTD Dosen Pembimbing</span>
          <?php endif; ?>
        </div>
        <p class="font-bold underline"><?= esc($prop['namaPembimbing'] ?? '-') ?></p>
        <p class="text-[11px] text-slate-500">NIP <?= esc($prop['nipPembimbing'] ?? '-') ?></p>
      </div>
    </div>
  </div>
</body>
</html>
