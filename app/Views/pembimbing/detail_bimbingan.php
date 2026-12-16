<?= $this->extend('layouts/app_layout') ?>

<?= $this->section('content') ?>
<div class="flex items-center justify-between gap-3">
  <a href="<?= base_url('pembimbing/bimbingan?kelompok=' . (int) $sesi['idKelompok']) ?>" class="px-4 py-2 rounded-xl bg-white border border-slate-200 text-xs font-bold text-[#112250] hover:border-[#112250]">
    &larr; Kembali ke Logbook Tim
  </a>
  <span class="px-3 py-1 rounded-full bg-[#112250] text-[#E0C58F] text-xs font-extrabold">Status Sesi: <?= esc($sesi['statusBimbingan']) ?></span>
</div>

<!-- SPLIT-SCREEN FULL-PAGE: KIRI PRATINJAU GOOGLE DOCS / KANAN FORM EVALUASI -->
<div class="grid lg:grid-cols-12 gap-6 items-start">
  <!-- PANEL KIRI: IFRAME /PREVIEW GOOGLE DOCS -->
  <div class="lg:col-span-7 bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden flex flex-col">
    <div class="px-5 py-3.5 bg-[#FAF8F5] border-b border-slate-200 flex items-center justify-between">
      <span class="text-xs font-extrabold text-[#112250]">Pratinjau Draft Google Drive</span>
      <a href="<?= esc($preview['original_url']) ?>" target="_blank" rel="noopener noreferrer" class="text-xs font-bold text-[#3C507D] hover:underline">Buka di Tab Baru &#8599;</a>
    </div>
    <?php if ($preview['is_embeddable']): ?>
      <iframe src="<?= esc($preview['embed_url']) ?>" class="w-full h-[640px] border-0 bg-slate-100" allowfullscreen></iframe>
    <?php else: ?>
      <div class="p-10 text-center text-xs text-slate-500">
        Pratinjau tersemat tidak tersedia untuk format tautan ini. Silakan buka langsung pada tab baru.
      </div>
    <?php endif; ?>
  </div>

  <!-- PANEL KANAN: RIWAYAT LOGBOOK & FORM EVALUASI PEMBIMBING -->
  <?php $parsedSesi = \App\Models\BimbinganModel::parseRiwayat($sesi); ?>
  <div class="lg:col-span-5 bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs space-y-5">
    <div class="pb-4 border-b border-slate-100 space-y-1">
      <p class="text-xs font-bold text-slate-400"><?= esc($sesi['tglBimbingan']) ?> · <?= esc($sesi['namaKelompok']) ?></p>
      <h2 class="text-base font-extrabold text-[#112250]"><?= esc($sesi['topikBimbingan']) ?></h2>
    </div>

    <!-- RIWAYAT PERJALANAN LOGBOOK (PENGISIAN AWAL -> REVISI -> EVALUASI) -->
    <div class="space-y-2.5">
      <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Riwayat Logbook (<?= count($parsedSesi['riwayat']) ?> Tahap)</p>
      <div class="max-h-60 overflow-y-auto pr-1 space-y-2.5">
        <?php foreach ($parsedSesi['riwayat'] as $item):
          $isPemb = (($item['aktor'] ?? '') === 'Pembimbing');
          $stItem = (string) ($item['status'] ?? '');
        ?>
          <div class="p-3 rounded-2xl border text-xs <?= $stItem === 'Disetujui' ? 'bg-emerald-50/70 border-emerald-200' : ($stItem === 'Perlu Perbaikan' ? 'bg-rose-50/60 border-rose-200' : 'bg-[#FAF8F5] border-slate-200') ?>">
            <div class="flex items-center justify-between gap-2 mb-1">
              <span class="font-extrabold text-[#112250]"><?= esc($item['tahap'] ?? '-') ?></span>
              <span class="text-[10px] text-slate-400"><?= esc($item['tanggal'] ?? '') ?></span>
            </div>
            <p class="text-slate-700 leading-relaxed whitespace-pre-line"><?= esc($item['isi'] ?? '-') ?></p>
            <?php if (! empty($item['tautan'])): ?>
              <a href="<?= esc($item['tautan']) ?>" target="_blank" rel="noopener noreferrer" class="inline-block mt-1.5 text-[11px] font-bold text-[#3C507D] hover:underline">
                Buka Google Drive &#8599;
              </a>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <form action="<?= base_url('pembimbing/bimbingan/evaluasi/' . (int) $sesi['idBimbingan']) ?>" method="post" class="space-y-4">
      <?= csrf_field() ?>
      <div>
        <label class="block text-xs font-extrabold uppercase tracking-wider text-slate-600 mb-1.5">Catatan & Masukan Pembimbing</label>
        <textarea name="catatanPembimbing" rows="5" required placeholder="Tuliskan arahan perbaikan atau persetujuan bimbingan..."
                  class="w-full px-4 py-3 rounded-2xl bg-[#FAF8F5] border border-slate-200 text-xs sm:text-sm outline-none focus:ring-2 focus:ring-[#112250]"><?= esc($sesi['catatanPembimbing'] ?? '') ?></textarea>
      </div>

      <div class="grid grid-cols-2 gap-3 pt-2">
        <button type="submit" name="statusBimbingan" value="Perlu Perbaikan"
                class="py-3 px-4 rounded-xl bg-amber-500 text-white text-xs font-extrabold hover:bg-amber-600 transition shadow-sm">
          Perlu Perbaikan
        </button>
        <button type="submit" name="statusBimbingan" value="Disetujui"
                class="py-3 px-4 rounded-xl bg-emerald-600 text-white text-xs font-extrabold hover:bg-emerald-700 transition shadow-sm">
          Setujui Sesi Ini
        </button>
      </div>
    </form>
  </div>
</div>
<?= $this->endSection() ?>
