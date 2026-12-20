<?= $this->extend('layouts/app_layout') ?>

<?= $this->section('content') ?>
<?php
$prop       = $ctx['proposal'];
$isKetua    = $ctx['isKetua'];
$statusProp = $prop['statusProposal'] ?? '';
?>

<!-- PENGUMUMAN KELAYAKAN DARI ADMIN DKKA -->
<?php if (in_array($statusProp, ['Layak', 'Tidak Layak'], true)): ?>
  <div class="p-5 rounded-3xl border <?= $statusProp === 'Layak' ? 'bg-emerald-50 border-emerald-300 text-emerald-900' : 'bg-rose-50 border-rose-300 text-rose-900' ?> shadow-xs">
    <span class="px-3 py-1 rounded-full text-xs font-extrabold <?= $statusProp === 'Layak' ? 'bg-emerald-600 text-white' : 'bg-rose-600 text-white' ?>">Hasil Penetapan Kelayakan DKKA</span>
    <p class="text-base font-extrabold mt-2">Status Proposal Tim Anda: <?= esc($statusProp) ?></p>
  </div>
<?php endif; ?>

<?php if (! $hasAnyReview): ?>
  <div class="bg-white rounded-3xl border border-slate-200 p-8 text-center space-y-3">
    <h2 class="text-base font-extrabold text-[#112250]">Surat Hasil Peninjauan Belum Terbit</h2>
    <p class="text-xs text-slate-500 max-w-lg mx-auto">
      Pratinjau Surat Hasil Peninjauan resmi (gabungan Peninjau Administrasi &amp; Peninjau Substansi) akan terbuka otomatis setelah Dosen Peninjau menyelesaikan evaluasi dan membubuhkan TTD Digital.
    </p>
  </div>
<?php else: ?>

  <!-- ALERT ACTIVITY DIAGRAM 33 BILA BARU 1 PENINJAU SELESAI -->
  <?php if (! $bothReviewDone): ?>
    <div id="alertPendingReviewer" class="p-4 rounded-2xl bg-amber-50 border-2 border-amber-300 text-amber-950 flex items-start gap-3">
      <span class="w-6 h-6 rounded-full bg-amber-500 text-white text-xs font-extrabold flex items-center justify-center shrink-0 mt-0.5">!</span>
      <div class="text-xs space-y-1">
        <p class="font-extrabold text-amber-900">Menunggu Peninjauan Administrasi &amp; Substansi Selesai Keduanya</p>
        <p>Saat ini baru 1 Dosen Peninjau yang menyelesaikan evaluasi &amp; TTD. Unduhan PDF Surat Hasil Peninjauan (2 TTD Peninjau) dan pengiriman Revisi Final akan aktif otomatis setelah kedua Dosen Peninjau selesai meninjau.</p>
      </div>
    </div>
  <?php endif; ?>

  <!-- INFO PENGAJUAN TTD PEMBIMBING (DI MENU CATATAN BIMBINGAN TAB 2) -->
  <?php if ($bothReviewDone && ! $hasTtdPembimbing): ?>
    <div class="p-4 rounded-2xl bg-indigo-50/80 border border-indigo-200 text-indigo-950 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
      <div class="space-y-0.5 text-xs">
        <p class="font-extrabold text-[#112250]">Langkah Selanjutnya: Ajukan Surat Pengajuan TTD Dosen Pembimbing</p>
        <p class="text-slate-600">Setelah mengunduh PDF Surat Hasil Peninjauan ini dan merevisi proposal, silakan unggah lampiran bukti revisi &amp; ajukan Surat Pengajuan TTD pada menu <strong>Catatan Bimbingan &rarr; Tab 2</strong>.</p>
      </div>
      <a href="<?= base_url('mahasiswa/bimbingan?tab=pra_final') ?>" class="shrink-0 px-4 py-2 rounded-xl bg-[#112250] text-white text-xs font-extrabold hover:bg-[#3C507D] whitespace-nowrap">
        Buka Pengajuan TTD Pembimbing &rarr;
      </a>
    </div>
  <?php endif; ?>

  <!-- PRATINJAU SURAT HASIL PENINJAUAN GABUNGAN (2 TTD DOSEN PENINJAU, TANPA TTD PEMBIMBING) -->
  <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3 pb-4 border-b border-slate-100">
      <div>
        <h2 class="text-base font-extrabold text-[#112250]">Surat Hasil Peninjauan Proposal PKM</h2>
        <p class="text-xs text-slate-500">
          Administrasi: <strong class="text-[#112250]"><?= $hasTtdAdm ? esc($penAdm['namaPeninjau']) . ' (Selesai ✓)' : 'Menunggu TTD Peninjau' ?></strong>
          · Substansi: <strong class="text-[#112250]"><?= $hasTtdSub ? esc($penSub['namaPeninjau']) . ' (Selesai ✓)' : 'Menunggu TTD Peninjau' ?></strong>
        </p>
      </div>

      <?php if ($bothReviewDone): ?>
        <a href="<?= base_url('mahasiswa/proposal/cetak-surat-revisi') ?>" target="_blank"
           class="px-5 py-2.5 rounded-xl bg-emerald-600 text-white text-xs font-extrabold hover:bg-emerald-700 shadow-sm whitespace-nowrap">
          Unduh / Cetak PDF (2 TTD Peninjau)
        </a>
      <?php else: ?>
        <button type="button"
                onclick="alert('Menunggu peninjauan Administrasi & Substansi selesai keduanya (beserta TTD kedua Dosen Peninjau) sebelum mencetak/mengunduh PDF Surat Hasil Peninjauan.');"
                class="px-5 py-2.5 rounded-xl bg-amber-500 text-white text-xs font-extrabold hover:bg-amber-600 shadow-sm whitespace-nowrap">
          Cetak / Unduh PDF Surat Hasil Peninjauan
        </button>
      <?php endif; ?>
    </div>

    <div class="grid lg:grid-cols-2 gap-6">
      <!-- RINGKASAN ADMINISTRASI -->
      <div class="p-4 rounded-2xl bg-[#FAF8F5] border border-slate-200 space-y-3">
        <div class="flex items-center justify-between gap-2">
          <h3 class="text-xs font-extrabold uppercase tracking-wider text-[#112250]">A. Evaluasi Administrasi</h3>
          <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold <?= $hasTtdAdm ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-800' ?>">
            <?= $hasTtdAdm ? 'Selesai' : 'Menunggu' ?>
          </span>
        </div>
        <?php if (! $hasTtdAdm): ?>
          <p class="text-xs font-semibold text-amber-700">Menunggu penilaian &amp; TTD dari Dosen Peninjau Administrasi.</p>
        <?php elseif (! empty($parsedAdmin['semua_sesuai']) || empty($parsedAdmin['items'])): ?>
          <p class="text-xs font-semibold text-emerald-700">Tidak ada temuan kesalahan administrasi.</p>
        <?php else: ?>
          <ul class="space-y-1.5 text-xs text-slate-700">
            <?php foreach ($parsedAdmin['items'] as $it): ?>
              <li><strong>#<?= (int) $it['no'] ?>.</strong> <?= esc($it['aspek']) ?><?= $it['note'] !== '' ? ' <span class="text-rose-700 font-semibold">(' . esc($it['note']) . ')</span>' : '' ?></li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
        <?php if ($hasTtdAdm && ! empty($parsedAdmin['catatan_tambahan'])): ?>
          <p class="text-xs text-slate-600 pt-2 border-t border-slate-200"><strong>Catatan:</strong> <?= esc($parsedAdmin['catatan_tambahan']) ?></p>
        <?php endif; ?>
      </div>

      <!-- RINGKASAN SUBSTANSI -->
      <div class="p-4 rounded-2xl bg-[#FAF8F5] border border-slate-200 space-y-3">
        <div class="flex items-center justify-between gap-2">
          <h3 class="text-xs font-extrabold uppercase tracking-wider text-[#112250]">B. Evaluasi Substansi (<?= esc($prop['jenisPKM']) ?>)</h3>
          <?php if ($hasTtdSub): ?>
            <span class="px-2.5 py-1 rounded-full bg-[#112250] text-[#E0C58F] text-xs font-extrabold">Total: <?= (int) ($parsedSubst['total_nilai'] ?? 0) ?> / 700</span>
          <?php else: ?>
            <span class="px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[10px] font-extrabold">Menunggu</span>
          <?php endif; ?>
        </div>
        <?php if (! $hasTtdSub): ?>
          <p class="text-xs font-semibold text-amber-700">Menunggu penilaian &amp; TTD dari Dosen Peninjau Substansi.</p>
        <?php else: ?>
          <div class="space-y-1.5 text-xs">
            <?php foreach ($parsedSubst['rows'] ?? [] as $r): ?>
              <div class="flex justify-between gap-2 pb-1 border-b border-slate-200/70">
                <span class="text-slate-700"><?= esc($r['kriteria']) ?></span>
                <span class="font-bold text-[#112250] shrink-0">Skor <?= (int) $r['skor'] ?> · <?= (int) $r['nilai'] ?></span>
              </div>
            <?php endforeach; ?>
          </div>
          <?php if (! empty($parsedSubst['komentar'])): ?>
            <p class="text-xs text-slate-600 pt-2 border-t border-slate-200"><strong>Komentar Substansi:</strong> <?= esc($parsedSubst['komentar']) ?></p>
          <?php endif; ?>
        <?php endif; ?>
      </div>
    </div>

    <!-- 2 BLOK TTD DOSEN PENINJAU BERDAMPINGAN (KIRI: ADMINISTRASI, KANAN: SUBSTANSI; TANPA TTD PEMBIMBING) -->
    <div class="grid sm:grid-cols-2 gap-4 pt-3 border-t border-slate-100">
      <div class="p-4 rounded-2xl border border-slate-200 text-center space-y-2">
        <p class="text-[11px] font-semibold text-slate-500">Jakarta, <?= esc($penAdm['tglSelesaiTinjau'] ?? date('Y-m-d')) ?></p>
        <p class="text-xs font-extrabold text-[#112250]">Dosen Peninjau Administrasi</p>
        <?php if ($hasTtdAdm): ?>
          <img src="<?= base_url($penAdm['ttdPeninjau']) ?>" alt="TTD Peninjau Administrasi" class="h-16 mx-auto object-contain">
          <p class="text-xs font-extrabold text-[#112250] underline"><?= esc($penAdm['namaPeninjau']) ?></p>
          <p class="text-[11px] text-slate-500">NIP <?= esc($penAdm['nipPeninjau'] ?? '-') ?></p>
        <?php else: ?>
          <div class="py-4">
            <span class="px-3 py-1.5 rounded-lg border border-dashed border-amber-400 bg-amber-50 text-amber-700 text-xs font-bold">Menunggu TTD Peninjau</span>
          </div>
          <p class="text-xs font-bold text-slate-400"><?= esc($penAdm['namaPeninjau'] ?? 'Belum Di-plotting') ?></p>
        <?php endif; ?>
      </div>

      <div class="p-4 rounded-2xl border border-slate-200 text-center space-y-2">
        <p class="text-[11px] font-semibold text-slate-500">Jakarta, <?= esc($penSub['tglSelesaiTinjau'] ?? date('Y-m-d')) ?></p>
        <p class="text-xs font-extrabold text-[#112250]">Dosen Peninjau Substansi</p>
        <?php if ($hasTtdSub): ?>
          <img src="<?= base_url($penSub['ttdPeninjau']) ?>" alt="TTD Peninjau Substansi" class="h-16 mx-auto object-contain">
          <p class="text-xs font-extrabold text-[#112250] underline"><?= esc($penSub['namaPeninjau']) ?></p>
          <p class="text-[11px] text-slate-500">NIP <?= esc($penSub['nipPeninjau'] ?? '-') ?></p>
        <?php else: ?>
          <div class="py-4">
            <span class="px-3 py-1.5 rounded-lg border border-dashed border-amber-400 bg-amber-50 text-amber-700 text-xs font-bold">Menunggu TTD Peninjau</span>
          </div>
          <p class="text-xs font-bold text-slate-400"><?= esc($penSub['namaPeninjau'] ?? 'Belum Di-plotting') ?></p>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- FORM PENGIRIMAN FOLDER GOOGLE DRIVE REVISI FINAL KE DKKA -->
  <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs space-y-4">
    <h2 class="text-base font-extrabold text-[#112250]">Pengumpulan Folder Google Drive Revisi Final (DKKA)</h2>
    <p class="text-xs text-slate-500">Kumpulkan folder Google Drive berisi berkas proposal final, PDF Surat Hasil Peninjauan (2 TTD Peninjau), dan PDF Surat Pengajuan TTD Pembimbing yang telah disahkan.</p>

    <?php if (! empty($prop['tautanRevisiFinal'])): ?>
      <div class="p-4 rounded-2xl bg-indigo-50 border border-indigo-200 text-xs flex flex-wrap items-center justify-between gap-2">
        <div>
          <p class="font-bold text-indigo-900">Folder Revisi Final Sudah Terkirim (<?= esc($prop['tglUnggahRevisi']) ?>)</p>
          <a href="<?= esc($prop['tautanRevisiFinal']) ?>" target="_blank" class="text-indigo-700 font-bold hover:underline"><?= esc($prop['tautanRevisiFinal']) ?> &#8599;</a>
        </div>
        <span class="px-3 py-1 rounded-full bg-indigo-600 text-white font-bold"><?= esc($statusProp) ?></span>
      </div>
    <?php endif; ?>

    <?php if ($isKetua && $bothReviewDone && ! in_array($statusProp, ['Layak', 'Tidak Layak'], true)): ?>
      <form action="<?= base_url('mahasiswa/proposal/kirim-revisi-final') ?>" method="post" class="flex flex-col sm:flex-row gap-3">
        <?= csrf_field() ?>
        <input type="url" name="tautanRevisiFinal" value="<?= esc($prop['tautanRevisiFinal'] ?? '') ?>" required
               placeholder="https://drive.google.com/drive/folders/..."
               class="flex-1 px-4 py-2.5 rounded-xl bg-[#FAF8F5] border border-slate-200 text-xs sm:text-sm font-semibold outline-none focus:ring-2 focus:ring-[#112250]">
        <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#112250] text-white text-xs sm:text-sm font-extrabold hover:bg-[#3C507D]">
          Kirim Revisi Final ke DKKA
        </button>
      </form>
    <?php elseif ($isKetua && ! $bothReviewDone): ?>
      <p class="text-xs font-semibold text-amber-700 bg-amber-50 border border-amber-200 p-3 rounded-xl">
        Form pengiriman Folder Revisi Final terbuka otomatis setelah kedua Dosen Peninjau (Administrasi &amp; Substansi) menyelesaikan evaluasi &amp; TTD.
      </p>
    <?php endif; ?>
  </div>
<?php endif; ?>
<?= $this->endSection() ?>
