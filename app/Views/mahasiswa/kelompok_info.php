<?php use App\Libraries\SipkmHelper; ?>
<?= $this->extend('layouts/app_layout') ?>

<?= $this->section('content') ?>
<?php
$isEn        = SipkmHelper::getLang() === 'en';
$kel         = $ctx['kelompok'];
$anggota     = $ctx['anggota'];
$isKetua     = $ctx['isKetua'];
$prodiCounts = [];
foreach ($anggota as $a) {
    $p = $a['programStudi'] ?: ($isEn ? 'Other' : 'Lainnya');
    $prodiCounts[$p] = ($prodiCounts[$p] ?? 0) + 1;
}
?>

<div class="grid lg:grid-cols-12 gap-6 items-start">
  <div class="lg:col-span-7 min-w-0 bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs space-y-5">
    <div class="flex flex-wrap items-center justify-between gap-3 pb-4 border-b border-slate-100">
      <div>
        <h2 class="text-lg font-extrabold text-[#112250]"><?= esc($kel['namaKelompok']) ?></h2>
        <p class="text-xs text-slate-500">
          <?= $isEn ? 'Period' : 'Periode' ?> <?= esc($kel['tahunPeriode']) ?> · <?= $isEn ? 'Advisor Lecturer' : 'Dosen Pembimbing' ?>: <strong class="text-[#112250]"><?= esc($kel['namaPembimbing']) ?></strong>
        </p>
      </div>
      <span class="px-3 py-1 rounded-full bg-[#112250]/10 text-[#112250] text-xs font-extrabold whitespace-nowrap">
        <?= count($anggota) ?> / 5 <?= $isEn ? 'Members' : 'Anggota' ?> (<?= count($prodiCounts) ?> <?= $isEn ? 'Programs' : 'Prodi' ?>)
      </span>
    </div>

    <div class="space-y-3">
      <?php foreach ($anggota as $m):
        $parsed = SipkmHelper::parseNimUbl((string) $m['nim']);
      ?>
        <div class="p-4 rounded-2xl bg-[#FAF8F5] border border-slate-200/80 flex items-center justify-between gap-3">
          <div>
            <div class="flex items-center gap-2">
              <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold <?= $m['role'] === 'Ketua' ? 'bg-[#112250] text-[#E0C58F]' : 'bg-slate-200 text-slate-700' ?>">
                <?= $m['role'] === 'Ketua' ? ($isEn ? 'Team Leader' : 'Ketua Kelompok') : ($isEn ? 'Member' : 'Anggota') ?>
              </span>
              <span class="text-sm font-extrabold text-[#112250]"><?= esc($m['namaLengkap']) ?></span>
            </div>
            <p class="text-xs text-slate-500 mt-1 font-mono">
              <?= esc($m['nim']) ?> · <?= esc($m['programStudi']) ?> · <?= $isEn ? 'Cohort' : 'Angkatan' ?> <?= esc($parsed['angkatan'] ?? '-') ?>
            </p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <?php if ($isKetua && count($anggota) < 5): ?>
      <form action="<?= base_url('mahasiswa/kelompok/tambah-anggota') ?>" method="post" class="pt-4 border-t border-slate-100 space-y-3">
        <?= csrf_field() ?>
        <label class="block text-xs font-extrabold uppercase tracking-wider text-slate-600">
          <?= $isEn ? 'Add Additional Member (Max. 5 People)' : 'Tambah Anggota Susulan (Maks 5 Orang)' ?>
        </label>
        <div class="flex flex-col sm:flex-row gap-2.5 min-w-0">
          <select name="member_nim" required class="w-full sm:flex-1 min-w-0 px-3.5 py-2.5 rounded-xl bg-[#FAF8F5] border border-slate-200 text-xs font-semibold text-[#112250] outline-none focus:ring-2 focus:ring-[#112250] truncate">
            <option value=""><?= $isEn ? '-- Select Available Registered Student --' : '-- Pilih Mahasiswa Bebas Terdaftar --' ?></option>
            <?php foreach ($freeStudents as $fs): ?>
              <option value="<?= esc($fs['nim']) ?>"><?= esc($fs['namaLengkap']) ?> (<?= esc($fs['nim']) ?> · <?= esc($fs['programStudi']) ?>)</option>
            <?php endforeach; ?>
          </select>
          <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#112250] text-white text-xs font-extrabold hover:bg-[#3C507D] whitespace-nowrap shrink-0">
            <?= $isEn ? '+ Add Member' : '+ Tambah Anggota' ?>
          </button>
        </div>
      </form>
    <?php elseif (! $isKetua): ?>
      <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs text-slate-600">
        <?= $isEn
          ? 'You are registered as a <strong>Member</strong> (Read-Only Monitoring Mode). Team updates and proposal submissions are managed by the Team Leader.'
          : 'Anda terdaftar sebagai <strong>Anggota</strong> (Mode Pantau / Read-Only). Perubahan komposisi atau pengajuan proposal dilakukan oleh Ketua Kelompok.' ?>
      </div>
    <?php endif; ?>
  </div>

  <div class="lg:col-span-5 bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs">
    <h3 class="text-sm font-extrabold text-[#112250] mb-1"><?= $isEn ? 'Team Study Program Composition' : 'Komposisi Program Studi Tim' ?></h3>
    <p class="text-xs text-slate-500 mb-4"><?= $isEn ? 'Minimum 2 different Study Programs requirement met' : 'Syarat minimal 2 Program Studi berbeda terpenuhi' ?></p>
    <div class="h-64">
      <canvas id="chartKomposisiProdi"></canvas>
    </div>
  </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
  renderSipkmDoughnut(
    'chartKomposisiProdi',
    <?= json_encode(array_keys($prodiCounts)) ?>,
    <?= json_encode(array_values($prodiCounts)) ?>,
    ['#112250', '#3C507D', '#E0C58F', '#10B981', '#F59E0B'],
    <?= json_encode($isEn ? 'PROGRAMS' : 'PRODI') ?>
  );
</script>
<?= $this->endSection() ?>
