<?php

use App\Filters\RoleFilter;
use App\Libraries\SipkmHelper;
use App\Models\InformasiLombaModel;

$lang         = $lang ?? SipkmHelper::getLang();
$isLoggedIn   = (bool) (session()->get('logged_in') || session()->get('isLoggedIn'));
$dashboardUrl = $isLoggedIn ? RoleFilter::dashboardUrlByRole((string) session()->get('role')) : base_url('login');
?>
<!DOCTYPE html>
<html lang="<?= esc($lang) ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= esc($title) ?></title>
  <link rel="alternate" hreflang="id" href="<?= base_url('lang/id') ?>">
  <link rel="alternate" hreflang="en" href="<?= base_url('lang/en') ?>">
  <link rel="alternate" hreflang="x-default" href="<?= base_url('/') ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <link rel="stylesheet" href="<?= base_url('assets/css/sipkm-ui.css') ?>">
</head>
<body class="bg-[#FAF8F5] text-slate-800 antialiased">

<!-- NAVBAR PUBLIK -->
<header class="sticky top-0 z-40 bg-[#FAF8F5]/95 backdrop-blur border-b border-slate-200/80">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
    <a href="<?= base_url('/') ?>" class="flex items-center gap-3">
      <div class="w-10 h-10 rounded-xl bg-white border border-slate-200 p-1.5 flex items-center justify-center shadow-xs">
        <img src="<?= base_url('assets/img/logo-budiluhur.png') ?>" alt="Logo UBL" class="w-full h-full object-contain">
      </div>
      <div>
        <span class="text-base font-extrabold text-[#112250] tracking-tight block leading-tight">SIPKM-DKKA</span>
        <span class="text-[11px] font-semibold text-[#3C507D] block">Universitas Budi Luhur</span>
      </div>
    </a>

    <nav class="hidden md:flex items-center gap-6 text-xs font-bold text-slate-600">
      <a href="<?= base_url('/') ?>" class="hover:text-[#112250] transition"><?= $lang === 'en' ? 'Home' : 'Beranda' ?></a>
      <a href="#papan-lomba" class="hover:text-[#112250] transition"><?= $lang === 'en' ? 'Competition Board' : 'Papan Lomba' ?></a>
      <a href="#alur-pkm" class="hover:text-[#112250] transition"><?= $lang === 'en' ? 'PKM Workflow' : 'Alur PKM' ?></a>
    </nav>

    <div class="flex items-center gap-2.5 sm:gap-3">
      <div class="inline-flex items-center bg-[#F3EFEA] p-0.5 rounded-full border border-slate-200 text-xs font-bold">
        <a href="<?= base_url('lang/id') ?>" class="px-2.5 py-1 rounded-full <?= $lang === 'id' ? 'bg-[#112250] text-white' : 'text-slate-600' ?>">ID</a>
        <a href="<?= base_url('lang/en') ?>" class="px-2.5 py-1 rounded-full <?= $lang === 'en' ? 'bg-[#112250] text-white' : 'text-slate-600' ?>">EN</a>
      </div>

      <?php if ($isLoggedIn): ?>
        <a href="<?= esc($dashboardUrl) ?>" class="px-4 py-2 rounded-xl bg-[#112250] text-white text-xs sm:text-sm font-bold hover:bg-[#3C507D] transition shadow-sm">
          <?= esc(SipkmHelper::t('dashboard', $lang)) ?>
        </a>
      <?php else: ?>
        <a href="<?= base_url('login') ?>" class="px-4 py-2 rounded-xl border border-slate-300 bg-white text-[#112250] text-xs sm:text-sm font-bold hover:border-[#112250] transition">
          <?= esc(SipkmHelper::t('login', $lang)) ?>
        </a>
        <a href="<?= base_url('register') ?>" class="px-4 py-2 rounded-xl bg-[#112250] text-white text-xs sm:text-sm font-bold hover:bg-[#3C507D] transition shadow-sm">
          <?= esc(SipkmHelper::t('register', $lang)) ?>
        </a>
      <?php endif; ?>
    </div>
  </div>
</header>

<!-- HERO SECTION INTERAKTIF (GRADASI HALUS FULL-BLEED FOTO MAHASISWA UBL) -->
<section id="heroSpotlightSection" class="relative overflow-hidden bg-[#112250] text-white min-h-[460px] lg:min-h-[540px] flex items-center">
  <!-- Lapisan Foto Full-Bleed Sisi Kanan + Gradasi Mulus dari Royal Blue Kiri -->
  <div class="absolute inset-0 pointer-events-none select-none">
    <!-- Foto Mahasiswa & Gerbang UBL full-bleed di sisi kanan -->
    <div class="absolute inset-0 lg:left-[30%]">
      <img src="<?= base_url('assets/img/hero-students.jpg') ?>"
           alt="Mahasiswa PKM Universitas Budi Luhur"
           class="w-full h-full object-cover object-center lg:object-[center_18%]">
    </div>

    <!-- Gradasi Mobile (baca teks nyaman di layar kecil) -->
    <div class="absolute inset-0 lg:hidden bg-gradient-to-b from-[#112250]/90 via-[#112250]/80 to-[#112250]/92"></div>

    <!-- Gradasi Desktop Horizontal Seamless (#112250 kiri -> transparan ke foto kanan) -->
    <div class="hidden lg:block absolute inset-0"
         style="background: linear-gradient(90deg, #112250 0%, #112250 36%, rgba(17, 34, 80, 0.94) 45%, rgba(17, 34, 80, 0.62) 55%, rgba(17, 34, 80, 0.18) 68%, rgba(17, 34, 80, 0.03) 84%, rgba(17, 34, 80, 0.06) 100%);"></div>

    <!-- Vignette tipis bagian bawah agar transisi ke konten rapi -->
    <div class="absolute inset-x-0 bottom-0 h-20 bg-gradient-to-t from-[#112250]/55 to-transparent"></div>

    <!-- Interactive Cursor Spotlight -->
    <div id="heroGlow" class="pointer-events-none absolute -inset-px opacity-0 transition-opacity duration-300"
         style="background: radial-gradient(520px circle at 50% 50%, rgba(224, 197, 143, 0.18), transparent 65%);"></div>
  </div>

  <!-- Konten Hero Kiri -->
  <div class="relative z-10 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-20">
    <div class="max-w-xl lg:max-w-[560px] space-y-5">
      <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 backdrop-blur-xs border border-[#E0C58F]/35 text-[#E0C58F] text-xs font-bold">
        <span class="w-2 h-2 rounded-full bg-[#E0C58F]"></span>
        <span><?= esc(SipkmHelper::t('hero_badge', $lang)) ?></span>
      </div>

      <h1 class="text-3xl sm:text-4xl lg:text-[2.85rem] font-extrabold tracking-tight leading-[1.14]">
        <?= esc(SipkmHelper::t('hero_title', $lang)) ?>
      </h1>

      <p class="text-sm sm:text-base text-slate-200/95 leading-relaxed">
        <?= esc(SipkmHelper::t('hero_subtitle', $lang)) ?>
      </p>

      <div class="flex flex-wrap items-center gap-3 pt-2">
        <a href="<?= esc($dashboardUrl) ?>" class="px-6 py-3 rounded-xl bg-[#E0C58F] text-[#112250] text-sm font-extrabold hover:bg-[#ebd3a6] transition shadow-lg">
          <?= esc(SipkmHelper::t('cta_portal', $lang)) ?>
        </a>
        <a href="#papan-lomba" class="px-6 py-3 rounded-xl bg-white/10 backdrop-blur-xs border border-white/25 text-white text-sm font-bold hover:bg-white/20 transition">
          <?= esc(SipkmHelper::t('cta_explore', $lang)) ?>
        </a>
      </div>

      <div class="pt-3 flex flex-wrap items-center gap-3">
        <div class="inline-flex items-center gap-2.5 px-4 py-2 rounded-2xl bg-white/10 backdrop-blur-sm border border-white/15">
          <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
          <span class="text-xs font-semibold text-slate-200"><?= esc(SipkmHelper::t('hero_open_label', $lang)) ?>:</span>
          <span class="text-xs font-extrabold text-[#E0C58F]"><?= count($daftarLomba) ?> <?= esc(SipkmHelper::t('hero_competitions', $lang)) ?></span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- PAPAN INFORMASI LOMBA PUBLIK + SIDE DRAWER NON-BLOCKING -->
<section id="papan-lomba" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
  <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-6">
    <div>
      <h2 class="text-2xl font-extrabold text-[#112250]"><?= esc(SipkmHelper::t('lomba_heading', $lang)) ?></h2>
      <p class="text-sm text-slate-500 mt-1"><?= esc(SipkmHelper::t('lomba_sub', $lang)) ?></p>
    </div>

    <form method="get" action="<?= base_url('/') ?>#papan-lomba" class="flex items-center gap-2 w-full md:w-auto">
      <?php if ($kategoriAktif !== ''): ?>
        <input type="hidden" name="kategori" value="<?= esc($kategoriAktif) ?>">
      <?php endif; ?>
      <input type="text" name="search" value="<?= esc($keyword) ?>" placeholder="<?= esc(SipkmHelper::t('search_lomba', $lang)) ?>"
             class="w-full md:w-72 px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-sm focus:ring-2 focus:ring-[#112250] outline-none">
      <button type="submit" class="px-4 py-2.5 rounded-xl bg-[#112250] text-white text-sm font-bold hover:bg-[#3C507D] transition"><?= esc(SipkmHelper::t('search_btn', $lang)) ?></button>
    </form>
  </div>

  <!-- Strip Filter Kategori (Horizontal Scroll) -->
  <div class="flex items-center gap-2 overflow-x-auto pb-2 mb-5">
    <a href="<?= base_url('/') ?>#papan-lomba"
       class="shrink-0 whitespace-nowrap px-4 py-2 rounded-full text-xs font-bold transition <?= $kategoriAktif === '' ? 'bg-[#112250] text-white shadow-sm' : 'bg-white border border-slate-200 text-slate-600 hover:border-[#112250]' ?>">
      <?= esc(SipkmHelper::t('all_categories', $lang)) ?>
    </a>
    <?php foreach ($daftarKategori as $kat): ?>
      <a href="<?= base_url('/?kategori=' . urlencode($kat) . ($keyword !== '' ? '&search=' . urlencode($keyword) : '')) ?>#papan-lomba"
         class="shrink-0 whitespace-nowrap px-4 py-2 rounded-full text-xs font-bold transition <?= $kategoriAktif === $kat ? 'bg-[#112250] text-white shadow-sm' : 'bg-white border border-slate-200 text-slate-600 hover:border-[#112250]' ?>">
        <?= esc($kat) ?>
      </a>
    <?php endforeach; ?>
  </div>

  <!-- Wrapper Flex Reflow (Kiri: Grid Lomba, Kanan: Desktop Side Drawer Non-Blocking) -->
  <div class="flex flex-col md:flex-row items-start gap-6 transition-all">

    <div id="lombaGridWrapper" class="flex-1 min-w-0 w-full">
      <?php if (empty($daftarLomba)): ?>
        <div class="bg-white rounded-3xl border border-slate-200 p-10 text-center">
          <p class="text-base font-bold text-[#112250]"><?= esc(SipkmHelper::t('lomba_empty_title', $lang)) ?></p>
          <p class="text-xs text-slate-500 mt-1"><?= esc(SipkmHelper::t('lomba_empty_sub', $lang)) ?></p>
        </div>
      <?php else: ?>
        <?php if (count($daftarLomba) > 3): ?>
          <div class="flex items-center justify-end gap-2 mb-3">
            <button type="button" onclick="scrollLombaCarousel(-340)" class="w-9 h-9 rounded-full bg-white border border-slate-200 text-[#112250] font-bold hover:bg-slate-50 shadow-xs">&lsaquo;</button>
            <button type="button" onclick="scrollLombaCarousel(340)" class="w-9 h-9 rounded-full bg-white border border-slate-200 text-[#112250] font-bold hover:bg-slate-50 shadow-xs">&rsaquo;</button>
          </div>
        <?php endif; ?>

        <div id="lombaCardsGrid" class="<?= count($daftarLomba) > 3 ? 'flex gap-5 overflow-x-auto pb-4 snap-x snap-mandatory' : 'grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6' ?>">
          <?php foreach ($daftarLomba as $lomba):
            $sisaHari = max(0, (int) floor((strtotime($lomba['timelineSelesai']) - strtotime(date('Y-m-d'))) / 86400));
            $parsed   = InformasiLombaModel::parseDeskripsiDanSyarat((string) $lomba['deskripsiLomba']);
            $hasUrl   = ! empty($lomba['posterBanner']);
          ?>
            <article onclick="openLombaDetail(<?= (int) $lomba['idLomba'] ?>)"
                     data-lomba-card="<?= (int) $lomba['idLomba'] ?>"
                     class="<?= count($daftarLomba) > 3 ? 'min-w-[300px] sm:min-w-[330px] snap-start' : '' ?> group cursor-pointer bg-white rounded-2xl border border-slate-200/90 overflow-hidden shadow-xs hover:shadow-xl hover:border-[#3C507D]/50 transition flex flex-col">
              <div class="h-44 bg-gradient-to-br from-[#112250] to-[#3C507D] relative overflow-hidden">
                <?php if ($hasUrl): ?>
                  <img src="<?= base_url($lomba['posterBanner']) ?>" alt="<?= esc($lomba['judulLomba']) ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                <?php else: ?>
                  <div class="w-full h-full flex flex-col justify-end p-5 text-white">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#E0C58F]"><?= esc($lomba['kategoriLomba']) ?></span>
                    <p class="text-sm font-bold mt-1 line-clamp-2"><?= esc($lomba['judulLomba']) ?></p>
                  </div>
                <?php endif; ?>
                <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-[#112250]/90 text-[#E0C58F] text-[11px] font-bold backdrop-blur">
                  <?= esc($lomba['kategoriLomba']) ?>
                </span>
                <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full <?= $sisaHari <= 7 ? 'bg-rose-500 text-white' : 'bg-emerald-500 text-white' ?> text-[11px] font-bold shadow-sm">
                  <?= $lang === 'en' ? ($sisaHari . ' ' . SipkmHelper::t('days_unit', $lang)) : (SipkmHelper::t('days_left', $lang) . ' ' . $sisaHari . ' ' . SipkmHelper::t('days_unit', $lang)) ?>
                </span>
              </div>

              <div class="p-5 flex-1 flex flex-col justify-between space-y-3">
                <div>
                  <h3 class="text-base font-extrabold text-[#112250] group-hover:text-[#3C507D] line-clamp-2"><?= esc($lomba['judulLomba']) ?></h3>
                  <p class="text-xs text-slate-500 mt-2 line-clamp-3 leading-relaxed"><?= esc($parsed['ringkasan']) ?></p>
                </div>
                <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                  <span class="text-slate-500 font-medium"><?= esc(SipkmHelper::t('until_short', $lang)) ?> <?= date('d M Y', strtotime($lomba['timelineSelesai'])) ?></span>
                  <span class="font-bold text-[#112250] group-hover:translate-x-0.5 transition"><?= esc(SipkmHelper::t('view_detail', $lang)) ?> &rarr;</span>
                </div>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>

  </div>
</section>

<!-- MODAL DETAIL LOMBA (CENTERED GLASS BACKDROP, TIDAK MENGGESER GRID LOMBA) -->
<div id="lombaDetailDrawer" onclick="if(event.target === this) closeLombaDetail()"
     class="hidden fixed inset-0 z-50 bg-[#112250]/60 backdrop-blur-xs flex items-center justify-center p-4 sm:p-6">
  <div class="w-full max-w-2xl bg-white rounded-3xl shadow-2xl border border-slate-200 max-h-[88vh] flex flex-col overflow-hidden">
    <div class="px-6 py-4 bg-gradient-to-r from-[#112250] to-[#1E356E] text-white flex items-center justify-between gap-3 shrink-0">
      <span id="drawerKat" class="px-3 py-1 rounded-full bg-[#E0C58F]/20 border border-[#E0C58F]/40 text-[#E0C58F] text-xs font-extrabold">Kategori</span>
      <button type="button" onclick="closeLombaDetail()" aria-label="Tutup"
              class="w-8 h-8 rounded-full bg-white/15 text-white hover:bg-white/25 font-bold flex items-center justify-center transition">&times;</button>
    </div>
    <div id="drawerBody" class="p-6 sm:p-7 space-y-5 overflow-y-auto"></div>
  </div>
</div>

<!-- ALUR PENGELOLAAN PKM DI SIPKM-DKKA (4 LANGKAH) -->
<section id="alur-pkm" class="bg-white border-t border-slate-200/80 py-14 sm:py-16">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <h2 class="text-center text-xl sm:text-2xl font-extrabold text-[#112250] tracking-tight mb-8 sm:mb-10">
      <?= $lang === 'en' ? 'PKM Management Workflow in SIPKM-DKKA' : 'Alur Pengelolaan PKM di SIPKM-DKKA' ?>
    </h2>

    <?php
    $alurSteps = $lang === 'en' ? [
      [
        'num'   => '01',
        'title' => 'Form a Team',
        'desc'  => 'Register with your 10-digit NIM, select cross-program team members, and choose an Advisor Lecturer with available quota.',
      ],
      [
        'num'   => '02',
        'title' => 'Mentoring Logbook',
        'desc'  => 'Upload your Google Drive draft link per session, receive preview & advisor feedback until status is Approved.',
      ],
      [
        'num'   => '03',
        'title' => 'Review & Digital Sign',
        'desc'  => 'Reviewer Lecturers evaluate Administration & Substance rubrics, then Advisor Lecturers add their digital signature.',
      ],
      [
        'num'   => '04',
        'title' => 'Final Revision & Eligibility',
        'desc'  => 'Combine the revised proposal + signed Revision Letter PDF in Google Drive for final DKKA eligibility decision.',
      ],
    ] : [
      [
        'num'   => '01',
        'title' => 'Bentuk Kelompok',
        'desc'  => 'Daftar akun dengan NIM 10 digit, pilih anggota tim lintas prodi, dan pilih Dosen Pembimbing sesuai sisa kuota.',
      ],
      [
        'num'   => '02',
        'title' => 'Logbook Bimbingan',
        'desc'  => 'Unggah tautan draft Google Drive per sesi, terima pratinjau & catatan pembimbing hingga berstatus Disetujui.',
      ],
      [
        'num'   => '03',
        'title' => 'Peninjauan & TTD',
        'desc'  => 'Dosen Peninjau mengevaluasi Administrasi & Substansi, lalu Dosen Pembimbing membubuhkan TTD digital.',
      ],
      [
        'num'   => '04',
        'title' => 'Revisi Final & Layak',
        'desc'  => 'Gabungkan proposal revisi + PDF Surat Revisi ber-TTD ke Google Drive untuk penetapan kelayakan DKKA.',
      ],
    ];
    ?>

    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
      <?php foreach ($alurSteps as $step): ?>
        <div class="group rounded-3xl bg-[#FAF8F5] border border-slate-200/80 p-6 transition-all duration-200 hover:bg-white hover:border-[#112250]/30 hover:shadow-xl hover:-translate-y-1">
          <div class="w-10 h-10 rounded-xl bg-[#112250] text-[#E0C58F] text-xs font-extrabold flex items-center justify-center shadow-xs mb-4">
            <?= esc($step['num']) ?>
          </div>
          <h3 class="text-sm sm:text-base font-extrabold text-[#112250] mb-2">
            <?= esc($step['title']) ?>
          </h3>
          <p class="text-xs text-slate-600 leading-relaxed">
            <?= esc($step['desc']) ?>
          </p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<footer class="bg-[#112250] text-slate-200 py-5 text-center text-xs">
  &copy; <?= date('Y') ?> <?= esc(SipkmHelper::t('footer_copy', $lang)) ?>
</footer>

<script src="<?= base_url('assets/js/sipkm-ui.js') ?>"></script>
<script>
  // Spotlight cursor glow Hero
  const hero = document.getElementById('heroSpotlightSection');
  const glow = document.getElementById('heroGlow');
  if (hero && glow) {
    hero.addEventListener('mousemove', (e) => {
      const rect = hero.getBoundingClientRect();
      const x = e.clientX - rect.left;
      const y = e.clientY - rect.top;
      glow.style.opacity = '1';
      glow.style.background = `radial-gradient(520px circle at ${x}px ${y}px, rgba(224, 197, 143, 0.24), transparent 65%)`;
    });
    hero.addEventListener('mouseleave', () => { glow.style.opacity = '0'; });
  }

  function scrollLombaCarousel(delta) {
    const grid = document.getElementById('lombaCardsGrid');
    if (grid) grid.scrollBy({ left: delta, behavior: 'smooth' });
  }

  async function openLombaDetail(idLomba) {
    const drawer = document.getElementById('lombaDetailDrawer');
    const body = document.getElementById('drawerBody');
    const kat = document.getElementById('drawerKat');
    if (!drawer || !body) return;

    drawer.classList.remove('hidden');
    document.body.classList.add('overflow-hidden');
    body.innerHTML = '<div class="py-12 text-center text-xs text-slate-400 font-semibold"><?= esc(SipkmHelper::t('loading_detail', $lang)) ?></div>';

    document.querySelectorAll('[data-lomba-card]').forEach((el) => {
      el.classList.toggle('ring-2', el.dataset.lombaCard === String(idLomba));
      el.classList.toggle('ring-[#112250]', el.dataset.lombaCard === String(idLomba));
    });

    try {
      const res = await fetch(`<?= base_url('lomba/detail') ?>/${idLomba}`, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
      });
      const json = await res.json();
      if (!res.ok || !json.lomba) throw new Error(json.error || 'Gagal memuat detail.');

      const d = json.lomba;
      kat.textContent = d.kategoriLomba || 'Informasi Lomba';

      let html = '';
      if (d.posterUrl) {
        html += `<img src="${d.posterUrl}" alt="Poster" class="w-full max-h-56 object-cover rounded-2xl border border-slate-200">`;
      }
      html += `
        <div>
          <h3 class="text-lg font-extrabold text-[#112250] leading-snug">${escapeHtml(d.judulLomba)}</h3>
          <p class="text-xs font-semibold text-slate-500 mt-1.5"><?= esc(SipkmHelper::t('period_label', $lang)) ?>: ${escapeHtml(d.timelineMulai)} <?= esc(SipkmHelper::t('until_short', $lang)) ?> ${escapeHtml(d.timelineSelesai)}</p>
        </div>
        <div class="bg-[#FAF8F5] rounded-2xl p-4 border border-slate-200/80 text-xs sm:text-sm text-slate-700 leading-relaxed">
          ${escapeHtml(d.ringkasan || d.deskripsiLomba)}
        </div>
      `;

      if (Array.isArray(d.syaratList) && d.syaratList.length > 0) {
        html += `<div>
          <h4 class="text-xs font-extrabold uppercase tracking-wider text-[#112250] mb-2"><?= esc(SipkmHelper::t('requirements', $lang)) ?></h4>
          <ul class="space-y-1.5 text-xs text-slate-600">
            ${d.syaratList.map((s) => `<li class="flex items-start gap-2"><span class="text-emerald-600 font-bold mt-0.5">&#10003;</span><span>${escapeHtml(s)}</span></li>`).join('')}
          </ul>
        </div>`;
      }

      if (d.tautanPendaftaran) {
        html += `<div class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-4 bg-[#FAF8F5] p-4 rounded-2xl border border-slate-200/70">
          <div class="flex-1 space-y-2 text-center sm:text-left">
            <p class="text-xs font-extrabold text-[#112250]"><?= $lang === 'en' ? 'Official External Registration' : 'Pendaftaran Resmi Eksternal' ?></p>
            <p class="text-[11px] text-slate-500"><?= $lang === 'en' ? 'Click the button below or scan the QR Code to open the competition registration page.' : 'Klik tombol di bawah atau pindai QR Code untuk membuka halaman pendaftaran lomba.' ?></p>
            <a href="${encodeURI(d.tautanPendaftaran)}" target="_blank" rel="noopener noreferrer"
               class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-[#112250] text-white text-xs font-extrabold hover:bg-[#3C507D] transition shadow-sm">
              <span><?= esc(SipkmHelper::t('register_link', $lang)) ?></span>
              <span>&#8599;</span>
            </a>
          </div>
          <div class="shrink-0">${buildQrCodeHtml(d.tautanPendaftaran)}</div>
        </div>`;
      }

      body.innerHTML = html;
    } catch (err) {
      body.innerHTML = `<div class="p-4 rounded-xl bg-rose-50 text-rose-700 text-xs font-semibold">${escapeHtml(err.message)}</div>`;
    }
  }

  function closeLombaDetail() {
    const drawer = document.getElementById('lombaDetailDrawer');
    if (drawer) drawer.classList.add('hidden');
    document.body.classList.remove('overflow-hidden');
    document.querySelectorAll('[data-lomba-card]').forEach((el) => {
      el.classList.remove('ring-2', 'ring-[#112250]');
    });
  }

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeLombaDetail();
  });

  function escapeHtml(str) {
    return String(str || '').replace(/[&<>"']/g, (m) => ({
      '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
    }[m]));
  }
</script>
</body>
</html>
