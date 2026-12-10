<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title><?= esc($title) ?></title>
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <link rel="stylesheet" href="<?= base_url('assets/css/sipkm-ui.css') ?>">
</head>
<body class="bg-slate-100 p-6 text-slate-900">
  <div class="no-print max-w-5xl mx-auto mb-4 flex justify-between items-center bg-white p-4 rounded-2xl shadow-xs border border-slate-200">
    <p class="text-xs font-bold text-[#112250]">Pratinjau Cetak Laporan Rekapitulasi DKKA</p>
    <button type="button" onclick="window.print()" class="px-5 py-2 rounded-xl bg-[#112250] text-white text-xs font-extrabold">Cetak / Simpan sebagai PDF</button>
  </div>

  <div class="print-sheet max-w-5xl mx-auto bg-white p-10 rounded-xl shadow-md border border-slate-200 space-y-6">
    <div class="flex items-center gap-5 pb-4 border-b-4 border-double border-[#112250] font-serif-kop">
      <img src="<?= base_url('assets/img/logo-budiluhur.png') ?>" alt="UBL" class="w-16 h-16 object-contain">
      <div class="flex-1 text-center">
        <p class="text-sm font-bold tracking-wider uppercase">Universitas Budi Luhur</p>
        <p class="text-base font-extrabold uppercase text-[#112250]">Direktorat Kemahasiswaan dan Karir Alumni (DKKA)</p>
        <p class="text-xs text-slate-600">Jl. Raya Ciledug, Petukangan Utara, Pesanggrahan, Jakarta Selatan 12260</p>
      </div>
    </div>

    <div class="text-center space-y-1">
      <h1 class="text-base font-extrabold uppercase underline">Laporan Rekapitulasi Proposal Program Kreativitas Mahasiswa (PKM)</h1>
      <p class="text-xs text-slate-600">Periode: <?= esc($filterTahun ?: 'Semua Tahun') ?> · Skema: <?= esc($filterPkm ?: 'Semua Skema') ?> · Status: <?= esc($filterStatus ?: 'Semua Status') ?></p>
    </div>

    <table class="w-full border border-slate-400 border-collapse text-xs">
      <thead>
        <tr class="bg-slate-100">
          <th class="border border-slate-400 p-2 text-center">No</th>
          <th class="border border-slate-400 p-2">Kelompok & Ketua</th>
          <th class="border border-slate-400 p-2">Skema</th>
          <th class="border border-slate-400 p-2">Judul Proposal</th>
          <th class="border border-slate-400 p-2">Pembimbing</th>
          <th class="border border-slate-400 p-2">Peninjau</th>
          <th class="border border-slate-400 p-2">Status Proposal</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($daftarLaporan)): ?>
          <tr><td colspan="7" class="border border-slate-400 p-4 text-center">Tidak ada data proposal.</td></tr>
        <?php else: ?>
          <?php foreach ($daftarLaporan as $i => $row): ?>
            <tr>
              <td class="border border-slate-400 p-2 text-center"><?= $i + 1 ?></td>
              <td class="border border-slate-400 p-2 font-semibold"><?= esc($row['namaKelompok']) ?><br><span class="font-normal"><?= esc($row['namaKetua'] ?? '-') ?> (<?= esc($row['nimKetua'] ?? '-') ?>)</span></td>
              <td class="border border-slate-400 p-2 text-center font-bold"><?= esc($row['jenisPKM']) ?></td>
              <td class="border border-slate-400 p-2"><?= esc($row['judulProposal']) ?></td>
              <td class="border border-slate-400 p-2"><?= esc($row['namaPembimbing'] ?? '-') ?></td>
              <td class="border border-slate-400 p-2"><?= esc($row['namaPeninjau'] ?? '-') ?></td>
              <td class="border border-slate-400 p-2 font-bold text-center"><?= esc($row['statusProposal']) ?></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>

    <div class="pt-6 flex justify-end text-xs">
      <div class="w-64 text-center space-y-14">
        <p>Jakarta, <?= date('d M Y') ?><br>Dicetak oleh Pengelola DKKA,</p>
        <p class="font-bold underline"><?= esc($dicetakOleh) ?></p>
      </div>
    </div>
  </div>
</body>
</html>
