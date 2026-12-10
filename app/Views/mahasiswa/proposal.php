<?= $this->extend('layouts/app_layout') ?>

<?= $this->section('content') ?>
<?php
$prop      = $ctx['proposal'];
$isKetua   = $ctx['isKetua'];
$editable  = $isKetua && (! $prop || $prop['statusProposal'] === 'Diunggah');
?>

<div class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 shadow-xs space-y-6">
  <div class="flex flex-wrap items-center justify-between gap-3 pb-4 border-b border-slate-100">
    <div>
      <h2 class="text-base font-extrabold text-[#112250]">Pengajuan Proposal Awal PKM</h2>
      <p class="text-xs text-slate-500">Pastikan akses Google Docs telah diubah ke <strong>Siapa saja yang memiliki link &rarr; Pelihat (Viewer)</strong>.</p>
    </div>
    <?php if ($prop): ?>
      <span class="px-3 py-1 rounded-full bg-[#112250]/10 text-[#112250] text-xs font-extrabold">Status: <?= esc($prop['statusProposal']) ?></span>
    <?php endif; ?>
  </div>

  <?php if (! $isKetua): ?>
    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 text-xs text-slate-600">
      Mode Pantau (Anggota): Hanya Ketua Kelompok yang berhak mengisi atau memperbarui formulir pengajuan proposal.
    </div>
  <?php elseif ($prop && ! $editable): ?>
    <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-xs text-amber-900">
      Proposal Anda berstatus <strong><?= esc($prop['statusProposal']) ?></strong> sehingga draft awal terkunci dari pengubahan.
    </div>
  <?php endif; ?>

  <form action="<?= base_url('mahasiswa/proposal/simpan') ?>" method="post" class="space-y-5">
    <?= csrf_field() ?>
    <div>
      <label class="block text-xs font-extrabold uppercase tracking-wider text-slate-600 mb-1.5">Skema / Jenis PKM</label>
      <select name="jenisPKM" <?= $editable ? '' : 'disabled' ?> required class="w-full px-4 py-2.5 rounded-xl bg-[#FAF8F5] border border-slate-200 text-sm font-bold text-[#112250] outline-none focus:ring-2 focus:ring-[#112250]">
        <option value="">-- Pilih Jenis PKM --</option>
        <?php foreach ($pkmList as $pkm): ?>
          <option value="<?= esc($pkm) ?>" <?= (($prop['jenisPKM'] ?? old('jenisPKM')) === $pkm) ? 'selected' : '' ?>><?= esc($pkm) ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <div>
      <label class="block text-xs font-extrabold uppercase tracking-wider text-slate-600 mb-1.5">Judul Proposal PKM</label>
      <textarea name="judulProposal" rows="3" maxlength="150" <?= $editable ? '' : 'readonly' ?> required
                placeholder="Maksimal 20 kata dan bebas akronim tidak baku..."
                class="w-full px-4 py-2.5 rounded-xl bg-[#FAF8F5] border border-slate-200 text-sm font-semibold text-[#112250] outline-none focus:ring-2 focus:ring-[#112250]"><?= esc($prop['judulProposal'] ?? old('judulProposal')) ?></textarea>
    </div>

    <div>
      <label class="block text-xs font-extrabold uppercase tracking-wider text-slate-600 mb-1.5">Tautan Google Docs Proposal</label>
      <div class="flex flex-col sm:flex-row gap-2">
        <input type="url" id="propDriveUrl" name="tautanGoogleDocs" value="<?= esc($prop['tautanGoogleDocs'] ?? old('tautanGoogleDocs')) ?>" <?= $editable ? '' : 'readonly' ?> required
               placeholder="https://docs.google.com/document/d/..."
               class="flex-1 px-4 py-2.5 rounded-xl bg-[#FAF8F5] border border-slate-200 text-xs sm:text-sm font-semibold text-[#112250] outline-none focus:ring-2 focus:ring-[#112250]">
        <button type="button" onclick="cekAksesGoogleDrive()" class="px-4 py-2.5 rounded-xl bg-[#E0C58F]/40 text-[#112250] text-xs font-extrabold hover:bg-[#E0C58F]">
          Cek Akses Tautan
        </button>
      </div>
      <p id="driveCheckMsg" class="mt-1.5 text-xs font-semibold text-slate-500"></p>
    </div>

    <?php if ($editable): ?>
      <div class="flex justify-end pt-2">
        <button type="submit" class="px-6 py-3 rounded-xl bg-[#112250] text-white text-sm font-extrabold hover:bg-[#3C507D] shadow-md">
          <?= $prop ? 'Perbarui Proposal Awal' : 'Kirim Proposal Awal PKM' ?>
        </button>
      </div>
    <?php endif; ?>
  </form>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
  async function cekAksesGoogleDrive() {
    const url = document.getElementById('propDriveUrl')?.value || '';
    const msg = document.getElementById('driveCheckMsg');
    if (!msg) return;
    msg.textContent = 'Memeriksa keterbukaan hak akses tautan...';
    msg.className = 'mt-1.5 text-xs font-semibold text-slate-500';
    try {
      const fd = new FormData();
      fd.append('url', url);
      fd.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');
      const res = await fetch('<?= base_url('mahasiswa/proposal/cek-akses-drive') ?>', { method: 'POST', body: fd });
      const data = await res.json();
      msg.textContent = data.message || '';
      msg.className = data.ok ? 'mt-1.5 text-xs font-bold text-emerald-600' : 'mt-1.5 text-xs font-bold text-rose-600';
    } catch (e) {
      msg.textContent = 'Gagal melakukan pengecekan koneksi.';
      msg.className = 'mt-1.5 text-xs font-bold text-rose-600';
    }
  }
</script>
<?= $this->endSection() ?>
