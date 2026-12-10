<?= $this->extend('layouts/app_layout') ?>

<?= $this->section('content') ?>
<?php
$isKetua          = $ctx['isKetua'];
$bimbinganList    = $ctx['bimbingan'];
$pen              = $ctx['peninjauan'];
$prop             = $ctx['proposal'];
$hasTtdPeninjau   = $pen && ! empty($pen['ttdPeninjau']) && $pen['statusSuratRevisi'] !== 'Belum Terbit';
$hasTtdPembimbing = $pen && ! empty($pen['ttdPembimbing']) && $pen['statusSuratRevisi'] === 'Disetujui & Ber-TTD';
?>

<!-- 2 TAB BIMBINGAN -->
<div class="flex flex-wrap items-center gap-2">
  <a href="<?= base_url('mahasiswa/bimbingan?tab=logbook') ?>"
     class="px-5 py-2.5 rounded-full text-xs font-extrabold transition <?= $activeTab !== 'pra_final' ? 'bg-[#112250] text-white shadow-sm' : 'bg-white border border-slate-200 text-slate-600 hover:border-[#112250]' ?>">
    1. Logbook Bimbingan Rutin (<?= count($bimbinganList) ?>)
  </a>
  <a href="<?= base_url('mahasiswa/bimbingan?tab=pra_final') ?>"
     class="px-5 py-2.5 rounded-full text-xs font-extrabold transition <?= $activeTab === 'pra_final' ? 'bg-[#112250] text-white shadow-sm' : 'bg-white border border-slate-200 text-slate-600 hover:border-[#112250]' ?>">
    2. Pengajuan Draft Pra-Final ke Pembimbing
  </a>
</div>

<?php if ($activeTab !== 'pra_final'): ?>
  <?php if ($isKetua): ?>
    <!-- FORM CATAT SESI LOGBOOK BARU -->
    <form action="<?= base_url('mahasiswa/bimbingan/tambah') ?>" method="post" class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs space-y-4">
      <?= csrf_field() ?>
      <h2 class="text-sm font-extrabold text-[#112250]">Catat Sesi Logbook Bimbingan Baru</h2>
      <div class="grid sm:grid-cols-3 gap-4">
        <div>
          <label class="block text-xs font-bold text-slate-600 mb-1">Tanggal Bimbingan</label>
          <input type="date" name="tglBimbingan" value="<?= date('Y-m-d') ?>" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold">
        </div>
        <div class="sm:col-span-2">
          <label class="block text-xs font-bold text-slate-600 mb-1">Topik Bimbingan</label>
          <input type="text" name="topikBimbingan" required maxlength="100" placeholder="Mis. Finalisasi Bab 2 Tinjauan Pustaka & RAB" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold">
        </div>
      </div>
      <div>
        <label class="block text-xs font-bold text-slate-600 mb-1">Tautan Draft Google Docs / Drive (Akses Viewer Dibuka)</label>
        <input type="url" name="tautanDraftDocs" required placeholder="https://docs.google.com/document/d/..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs">
      </div>
      <div>
        <label class="block text-xs font-bold text-slate-600 mb-1">Ringkasan Progres Mahasiswa</label>
        <textarea name="progresMahasiswa" rows="2" required placeholder="Jelaskan bagian yang telah disusun atau diperbaiki..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs"></textarea>
      </div>
      <div class="flex justify-end">
        <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#112250] text-white text-xs font-extrabold hover:bg-[#3C507D]">Simpan Logbook Bimbingan</button>
      </div>
    </form>
  <?php else: ?>
    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 text-xs text-slate-600">
      Anda login sebagai <strong>Anggota</strong> (Mode Pantau). Penambahan atau pengiriman ulang logbook bimbingan dilakukan oleh Ketua Kelompok.
    </div>
  <?php endif; ?>

  <!-- DAFTAR SESI LOGBOOK -->
  <div class="space-y-4">
    <?php if (empty($bimbinganList)): ?>
      <div class="bg-white rounded-3xl border border-slate-200 p-8 text-center text-xs text-slate-500">Belum ada catatan sesi bimbingan.</div>
    <?php else: ?>
      <?php foreach ($bimbinganList as $b):
        $badgeCls = match ($b['statusBimbingan']) {
          'Disetujui'       => 'bg-emerald-100 text-emerald-700',
          'Perlu Perbaikan' => 'bg-rose-100 text-rose-700',
          default           => 'bg-amber-100 text-amber-800',
        };
      ?>
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs space-y-3">
          <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
              <span class="text-[11px] font-bold text-slate-400"><?= esc($b['tglBimbingan']) ?> · Sesi #<?= (int) $b['idBimbingan'] ?></span>
              <h3 class="text-sm font-extrabold text-[#112250] mt-0.5"><?= esc($b['topikBimbingan']) ?></h3>
            </div>
            <span class="px-3 py-1 rounded-full text-[11px] font-extrabold <?= $badgeCls ?>"><?= esc($b['statusBimbingan']) ?></span>
          </div>

          <p class="text-xs text-slate-600 leading-relaxed"><?= esc($b['progresMahasiswa']) ?></p>
          <a href="<?= esc($b['tautanDraftDocs']) ?>" target="_blank" rel="noopener noreferrer" class="inline-block text-xs font-bold text-[#3C507D] hover:underline">Buka Tautan Draft &#8599;</a>

          <?php if (! empty($b['catatanPembimbing'])): ?>
            <div class="p-3.5 rounded-xl bg-[#FAF8F5] border border-slate-200 text-xs">
              <p class="font-extrabold text-[#112250] mb-1">Catatan Dosen Pembimbing:</p>
              <p class="text-slate-700"><?= esc($b['catatanPembimbing']) ?></p>
            </div>
          <?php endif; ?>

          <!-- INLINE PERBAIKAN SESI SAMA (TANPA BARIS DUPLIKAT) -->
          <?php if ($isKetua && $b['statusBimbingan'] === 'Perlu Perbaikan'): ?>
            <form action="<?= base_url('mahasiswa/bimbingan/perbaikan/' . (int) $b['idBimbingan']) ?>" method="post" class="pt-3 border-t border-rose-100 bg-rose-50/40 p-4 rounded-xl space-y-3">
              <?= csrf_field() ?>
              <p class="text-xs font-extrabold text-rose-800">Perbarui Sesi #<?= (int) $b['idBimbingan'] ?> Ini Setelah Perbaikan:</p>
              <input type="url" name="tautanDraftDocs" value="<?= esc($b['tautanDraftDocs']) ?>" required class="w-full px-3.5 py-2 rounded-xl border border-rose-200 bg-white text-xs">
              <textarea name="progresMahasiswa" rows="2" required placeholder="Tuliskan poin perbaikan yang sudah dikerjakan..." class="w-full px-3.5 py-2 rounded-xl border border-rose-200 bg-white text-xs"></textarea>
              <button type="submit" class="px-4 py-2 rounded-xl bg-[#112250] text-white text-xs font-bold hover:bg-[#3C507D]">Kirim Perbaikan Sesi Ini</button>
            </form>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>

<?php else: ?>
  <!-- TAB 2: PENGAJUAN DRAFT PRA-FINAL KE PEMBIMBING (TTD SURAT REVISI) -->
  <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs space-y-5">
    <h2 class="text-base font-extrabold text-[#112250]">Pengajuan Draft Pra-Final untuk Pengesahan TTD Pembimbing</h2>

    <?php if (! $hasTtdPeninjau): ?>
      <div class="p-6 rounded-2xl bg-[#FAF8F5] border border-slate-200 text-xs text-slate-600 space-y-1">
        <p class="font-bold text-[#112250]">Menunggu Surat Hasil Revisi dari Dosen Peninjau</p>
        <p>Pengajuan pengesahan TTD ke Dosen Pembimbing baru aktif setelah proposal Anda ditinjau dan ditandatangani oleh Dosen Peninjau DKKA.</p>
      </div>
    <?php elseif ($hasTtdPembimbing): ?>
      <div class="p-5 rounded-2xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-900 space-y-2">
        <p class="font-extrabold text-sm text-emerald-800">Surat Revisi Sudah Disetujui & Ber-TTD Pembimbing</p>
        <p>Dosen Pembimbing telah mengesahkan Surat Revisi pada tanggal <?= esc($pen['tglTtdPembimbing']) ?>. Lanjutkan unduh PDF & unggah Folder Drive Final pada menu Surat & Revisi Final.</p>
        <a href="<?= base_url('mahasiswa/revisi') ?>" class="inline-block mt-1 px-4 py-2 rounded-xl bg-emerald-700 text-white font-bold">Ke Menu Surat & Revisi Final &rarr;</a>
      </div>
    <?php else: ?>
      <?php if ($pen['statusSuratRevisi'] === 'Ditolak Pembimbing'): ?>
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-xs text-rose-900 space-y-1">
          <p class="font-extrabold text-rose-800">Pengajuan TTD Ditolak Pembimbing — Harap Perbaiki Draft Pra-Final</p>
          <p>Alasan Pembimbing: <strong><?= esc($pen['catatanPenolakanPembimbing']) ?></strong></p>
        </div>
      <?php endif; ?>

      <div class="p-4 rounded-2xl bg-[#FAF8F5] border border-slate-200 text-xs">
        Status Saat Ini: <strong class="text-[#112250]"><?= esc($pen['statusSuratRevisi']) ?></strong>
      </div>

      <?php if ($isKetua): ?>
        <form action="<?= base_url('mahasiswa/bimbingan/ajukan-pra-final') ?>" method="post" class="space-y-4">
          <?= csrf_field() ?>
          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Tautan Google Docs Draft Pra-Final (Sudah Direvisi sesuai Surat Peninjau)</label>
            <input type="url" name="tautanGoogleDocs" value="<?= esc($prop['tautanGoogleDocs'] ?? '') ?>" required
                   placeholder="https://docs.google.com/document/d/..."
                   class="w-full px-4 py-2.5 rounded-xl bg-[#FAF8F5] border border-slate-200 text-xs font-semibold outline-none focus:ring-2 focus:ring-[#112250]">
          </div>
          <button type="submit" class="px-6 py-3 rounded-xl bg-[#112250] text-white text-xs font-extrabold hover:bg-[#3C507D]">
            <?= $pen['statusSuratRevisi'] === 'Ditolak Pembimbing' ? 'Ajukan Ulang Pra-Final ke Pembimbing' : 'Ajukan Draft Pra-Final untuk TTD Pembimbing' ?>
          </button>
        </form>
      <?php endif; ?>
    <?php endif; ?>
  </div>
<?php endif; ?>
<?= $this->endSection() ?>
