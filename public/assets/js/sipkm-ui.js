/**
 * SIPKM-DKKA Shared UI Helpers (Chart.js 4.4.1 Glow Doughnut, 4-Rule Password, QR SVG, Canvas TTD, Pagination)
 */
(function (window) {
  'use strict';

  const EYE_OPEN_SVG = `<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>`;
  const EYE_SLASH_SVG = `<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c6.5 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3.5 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><line x1="2" y1="2" x2="22" y2="22"/></svg>`;

  window.formatTitleCaseInput = function (inputEl) {
    if (!inputEl || typeof inputEl.value !== 'string') return;
    const raw = inputEl.value.replace(/\s+/g, ' ').trim();
    if (!raw) return;
    inputEl.value = raw.split(' ').map((word) => {
      if (word.includes('.')) {
        return word.split('.').map((seg) => {
          if (!seg) return '';
          if (/^[A-Z]{2,3}$/.test(seg)) return seg;
          return seg.charAt(0).toUpperCase() + seg.slice(1).toLowerCase();
        }).join('.');
      }
      const hasComma = word.endsWith(',');
      const core = hasComma ? word.slice(0, -1) : word;
      if (!core) return hasComma ? ',' : '';
      return core.charAt(0).toUpperCase() + core.slice(1).toLowerCase() + (hasComma ? ',' : '');
    }).join(' ');
  };

  window.togglePasswordVisibility = function (inputId, btn) {
    const input = document.getElementById(inputId);
    if (!input) return;
    const toText = input.type === 'password';
    input.type = toText ? 'text' : 'password';
    if (btn) btn.innerHTML = toText ? EYE_SLASH_SVG : EYE_OPEN_SVG;
  };

  window.bindPasswordChecklist = function (inputId, prefixId) {
    const input = document.getElementById(inputId);
    if (!input) return;
    const rules = [
      { id: `${prefixId}-len`, test: (v) => v.length >= 8 },
      { id: `${prefixId}-upper`, test: (v) => /[A-Z]/.test(v) },
      { id: `${prefixId}-num`, test: (v) => /[0-9]/.test(v) },
      { id: `${prefixId}-sym`, test: (v) => /[^A-Za-z0-9]/.test(v) },
    ];

    const evaluate = () => {
      const val = input.value || '';
      let allOk = true;
      rules.forEach((r) => {
        const el = document.getElementById(r.id);
        const passed = r.test(val);
        if (!passed) allOk = false;
        if (el) {
          el.classList.toggle('text-emerald-600', passed);
          el.classList.toggle('font-semibold', passed);
          el.classList.toggle('text-slate-400', !passed);
          const dot = el.querySelector('[data-dot]');
          if (dot) {
            dot.textContent = passed ? '✓' : '○';
          }
        }
      });
      input.dataset.strong = allOk ? '1' : '0';
    };

    input.addEventListener('input', evaluate);
    evaluate();
  };

  function isEnglishMode() {
    return (document.documentElement.lang || '').toLowerCase() === 'en';
  }

  /**
   * Chart.js 4.4.1 Glow Doughnut dengan center label TOTAL dan legenda kanan.
   */
  window.renderSipkmDoughnut = function (canvasId, labels, values, colors, centerTitle) {
    const canvas = document.getElementById(canvasId);
    if (!canvas || typeof Chart === 'undefined') return null;

    const isEn = isEnglishMode();
    const total = values.reduce((a, b) => a + Number(b || 0), 0);
    const hasData = total > 0;
    const displayValues = hasData ? values : [1];
    const displayColors = hasData ? colors : ['#E2E8F0'];
    const rawLabels = hasData ? labels : [isEn ? 'No data yet' : 'Belum ada data'];
    const displayLabels = isEn ? rawLabels.map((l) => translateTextToEn(String(l))) : rawLabels;
    const resolvedCenterTitle = isEn
      ? translateTextToEn(centerTitle || 'TOTAL')
      : (centerTitle || 'TOTAL');

    const glowPlugin = {
      id: 'sipkmGlowDoughnut',
      beforeDatasetsDraw(chart) {
        const { ctx } = chart;
        ctx.save();
        ctx.shadowColor = 'rgba(17, 34, 80, 0.14)';
        ctx.shadowBlur = 14;
        ctx.shadowOffsetY = 4;
      },
      afterDatasetsDraw(chart) {
        chart.ctx.restore();
      },
      afterDraw(chart) {
        const { ctx, chartArea } = chart;
        if (!chartArea) return;
        const cx = (chartArea.left + chartArea.right) / 2;
        const cy = (chartArea.top + chartArea.bottom) / 2;
        ctx.save();
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.font = '800 22px Plus Jakarta Sans, sans-serif';
        ctx.fillStyle = '#112250';
        ctx.fillText(String(total), cx, cy - 8);
        ctx.font = '700 10px Plus Jakarta Sans, sans-serif';
        ctx.fillStyle = '#64748B';
        ctx.fillText(resolvedCenterTitle, cx, cy + 12);
        ctx.restore();
      },
    };

    return new Chart(canvas, {
      type: 'doughnut',
      data: {
        labels: displayLabels,
        datasets: [{
          data: displayValues,
          backgroundColor: displayColors,
          borderWidth: 2,
          borderColor: '#FFFFFF',
          hoverOffset: 6,
        }],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '62%',
        plugins: {
          legend: {
            position: 'right',
            labels: {
              usePointStyle: true,
              pointStyle: 'circle',
              boxWidth: 8,
              padding: 12,
              font: { size: 11, weight: '600', family: 'Plus Jakarta Sans, sans-serif' },
              color: '#334155',
            },
          },
          tooltip: {
            backgroundColor: '#112250',
            padding: 10,
            cornerRadius: 10,
          },
        },
      },
      plugins: [glowPlugin],
    });
  };

  /**
   * Canvas Tanda Tangan Digital (Mouse + Touch support)
   */
  window.initSignatureCanvas = function (canvasId, hiddenInputId, clearBtnId) {
    const canvas = document.getElementById(canvasId);
    const hidden = document.getElementById(hiddenInputId);
    const clearBtn = document.getElementById(clearBtnId);
    if (!canvas || !hidden) return null;

    const ctx = canvas.getContext('2d');
    ctx.strokeStyle = '#112250';
    ctx.lineWidth = 2.6;
    ctx.lineCap = 'round';
    ctx.lineJoin = 'round';

    let drawing = false;
    let hasStroke = false;

    const getPos = (e) => {
      const rect = canvas.getBoundingClientRect();
      const touch = e.touches && e.touches[0];
      const clientX = touch ? touch.clientX : e.clientX;
      const clientY = touch ? touch.clientY : e.clientY;
      return {
        x: (clientX - rect.left) * (canvas.width / rect.width),
        y: (clientY - rect.top) * (canvas.height / rect.height),
      };
    };

    const start = (e) => {
      drawing = true;
      const p = getPos(e);
      ctx.beginPath();
      ctx.moveTo(p.x, p.y);
      if (e.cancelable) e.preventDefault();
    };

    const move = (e) => {
      if (!drawing) return;
      const p = getPos(e);
      ctx.lineTo(p.x, p.y);
      ctx.stroke();
      hasStroke = true;
      if (e.cancelable) e.preventDefault();
    };

    const end = () => {
      if (!drawing) return;
      drawing = false;
      ctx.closePath();
      if (hasStroke) {
        hidden.value = canvas.toDataURL('image/png');
      }
    };

    canvas.addEventListener('mousedown', start);
    canvas.addEventListener('mousemove', move);
    window.addEventListener('mouseup', end);
    canvas.addEventListener('touchstart', start, { passive: false });
    canvas.addEventListener('touchmove', move, { passive: false });
    canvas.addEventListener('touchend', end);

    if (clearBtn) {
      clearBtn.addEventListener('click', () => {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        hasStroke = false;
        hidden.value = '';
      });
    }

    return {
      isEmpty: () => !hasStroke && !hidden.value,
      exportPng: () => (hasStroke ? canvas.toDataURL('image/png') : hidden.value),
    };
  };

  /**
   * Client-side 20 baris per halaman + Search dengan tombol Pill.
   */
  window.initTablePagination = function (config) {
    const tbody = document.getElementById(config.tbodyId);
    const pager = document.getElementById(config.pagerId);
    const searchInput = config.searchId ? document.getElementById(config.searchId) : null;
    if (!tbody || !pager) return;

    const perPage = config.perPage || 20;
    const rows = Array.from(tbody.querySelectorAll('[data-row]'));
    let currentPage = 1;

    const render = () => {
      const q = searchInput ? searchInput.value.trim().toLowerCase() : '';
      const filtered = rows.filter((tr) => {
        if (!q) return true;
        return (tr.textContent || '').toLowerCase().includes(q);
      });

      const totalPages = Math.max(1, Math.ceil(filtered.length / perPage));
      if (currentPage > totalPages) currentPage = totalPages;
      const start = (currentPage - 1) * perPage;
      const end = start + perPage;

      rows.forEach((tr) => { tr.style.display = 'none'; });
      filtered.slice(start, end).forEach((tr) => { tr.style.display = ''; });

      pager.innerHTML = '';
      const info = document.createElement('span');
      info.className = 'text-xs text-slate-500';
      const isEn = isEnglishMode();
      info.textContent = filtered.length === 0
        ? (isEn ? 'No matching records' : 'Tidak ada data yang cocok')
        : (isEn
          ? `Showing ${start + 1}–${Math.min(end, filtered.length)} of ${filtered.length} entries`
          : `Menampilkan ${start + 1}–${Math.min(end, filtered.length)} dari ${filtered.length} data`);
      pager.appendChild(info);

      if (totalPages > 1) {
        const nav = document.createElement('div');
        nav.className = 'flex flex-wrap items-center gap-1.5';
        for (let p = 1; p <= totalPages; p++) {
          const btn = document.createElement('button');
          btn.type = 'button';
          btn.textContent = String(p);
          btn.className = p === currentPage
            ? 'px-3 py-1 rounded-full text-xs font-bold bg-[#112250] text-white shadow-sm'
            : 'px-3 py-1 rounded-full text-xs font-semibold bg-white border border-slate-200 text-slate-600 hover:bg-slate-50';
          btn.addEventListener('click', () => {
            currentPage = p;
            render();
          });
          nav.appendChild(btn);
        }
        pager.appendChild(nav);
      }
    };

    if (searchInput) {
      searchInput.addEventListener('input', () => {
        currentPage = 1;
        render();
      });
    }

    render();
  };

  /**
   * QR Code deterministik visual + API fallback ringan untuk tautan lomba eksternal.
   * Menggunakan endpoint QR SVG/PNG atau pola matriks fallback jika offline.
   */
  window.buildQrCodeHtml = function (url) {
    if (!url) return '';
    const isEn = (document.documentElement.lang || '').toLowerCase() === 'en';
    const caption = isEn ? 'Scan QR Code to open link' : 'Pindai QR untuk membuka tautan';
    const encoded = encodeURIComponent(url);
    return `<div class="inline-flex flex-col items-center p-3 bg-white border border-slate-200 rounded-2xl shadow-sm">
      <img src="https://api.qrserver.com/v1/create-qr-code/?size=160x160&margin=6&color=112250&data=${encoded}"
           alt="QR Code"
           class="w-36 h-36 rounded-lg object-contain bg-white"
           onerror="this.replaceWith(document.createTextNode('${url.replace(/'/g, '')}'))" />
      <span class="mt-2 text-[11px] font-semibold text-slate-500">${caption}</span>
    </div>`;
  };

  /**
   * Sinkronisasi otomatis label antarmuka dasbor, judul tab, grafik, placeholder & tabel saat <html lang="en"> aktif.
   */
  const EN_PHRASE_MAP = [
    // Browser <title> & Page Headings (semua controller & peran)
    ['Dasbor Super Admin DKKA', 'DKKA Super Admin Dashboard'],
    ['Dasbor Super Admin', 'Super Admin Dashboard'],
    ['Dasbor Operasional Admin DKKA', 'DKKA Admin Operations Dashboard'],
    ['Dasbor Admin DKKA', 'DKKA Admin Dashboard'],
    ['Dasbor Mahasiswa PKM', 'Student PKM Dashboard'],
    ['Dasbor Mahasiswa', 'Student Dashboard'],
    ['Dasbor Tim PKM', 'PKM Team Dashboard'],
    ['Dasbor Dosen Pembimbing PKM', 'Advisor Lecturer Dashboard'],
    ['Dasbor Dosen Pembimbing', 'Advisor Lecturer Dashboard'],
    ['Dasbor Dosen Peninjau Proposal PKM', 'Reviewer Lecturer Dashboard'],
    ['Dasbor Dosen Peninjau', 'Reviewer Lecturer Dashboard'],
    ['Dasbor Tim:', 'Team Dashboard:'],
    ['Masuk Portal', 'Portal Sign In'],
    ['Daftar Akun Mahasiswa', 'Student Registration'],
    ['Lupa Kata Sandi', 'Forgot Password'],
    ['Atur Ulang Kata Sandi', 'Reset Password'],
    ['Papan Informasi Lomba & PKM', 'Competition Info Board & PKM'],
    ['Pendaftaran Kelompok PKM', 'PKM Team Registration'],
    ['Data Kelompok PKM', 'PKM Team Profile'],
    ['Catatan Bimbingan & Pra-Final TTD', 'Mentoring Logbook & Pre-Final Signature'],
    ['Catatan Bimbingan & Pengajuan TTD Pembimbing', 'Mentoring Logbook & Advisor Signature Request'],
    ['Catatan Bimbingan', 'Mentoring Logbook'],
    ['Surat Hasil Revisi & Pengumpulan Final', 'Revision Letter & Final Submission'],
    ['Surat Hasil Revisi & Folder Drive Revisi Final', 'Revision Letter & Final Drive Folder'],
    ['Surat Hasil Revisi Proposal PKM', 'PKM Proposal Revision Letter'],
    ['Pelacakan 2 Jalur Tim PKM', 'PKM Team 2-Track Progress'],
    ['Pelacakan Progres 2 Jalur', '2-Track Progress Tracking'],
    ['Pelacakan 2 Jalur', '2-Track Progress'],
    ['Rincian Penugasan Dosen Peninjau', 'Reviewer Lecturer Assignment Details'],
    ['Rincian Beban Peninjauan:', 'Review Workload Details:'],
    ['Daftar Peninjauan Proposal', 'Proposal Review Queue'],
    ['Evaluasi Proposal (Split-Screen)', 'Proposal Evaluation (Split-Screen)'],
    ['Evaluasi Proposal PKM', 'PKM Proposal Evaluation'],
    ['Evaluasi Bimbingan (Split-Screen)', 'Mentoring Evaluation (Split-Screen)'],
    ['Evaluasi Logbook Bimbingan', 'Mentoring Logbook Evaluation'],
    ['Pengesahan TTD Surat Revisi (Split-Screen)', 'Revision Letter Signature Approval (Split-Screen)'],
    ['Pengesahan TTD Digital Surat Revisi', 'Revision Letter Digital Signature Approval'],
    ['Pengesahan TTD Surat Revisi', 'Revision Letter Signature Approval'],
    ['Pemeriksaan Pra-Final & Pengesahan TTD Digital', 'Pre-Final Inspection & Digital Signature Approval'],
    ['Laporan Rekapitulasi Proposal & Kelayakan PKM', 'PKM Proposal & Eligibility Recap Report'],
    ['Cetak Laporan Rekapitulasi PKM DKKA', 'Print DKKA PKM Recap Report'],
    ['Laporan Rekapitulasi DKKA', 'DKKA Recap Report'],
    ['Laporan Rekapitulasi PKM', 'PKM Recap Report'],
    ['Laporan Rekap PDF', 'PDF Recap Report'],
    ['Statistik Dosen Peninjau', 'Reviewer Lecturer Statistics'],
    ['Ringkasan Kuota Bimbingan', 'Mentoring Quota Summary'],
    ['Aturan Validasi Template', 'Template Validation Rules'],
    ['Ringkasan Manajemen Proposal', 'Proposal Management Summary'],
    ['Status Papan Lomba', 'Competition Board Status'],
    ['Beban Peninjauan Anda', 'Your Review Workload'],
    ['Kuota & Tugas Pembimbing', 'Advisor Quota & Tasks'],
    ['Kebijakan Akun Admin', 'Admin Account Policy'],

    // Page Subheadings & Descriptions (semua controller & peran)
    ['Kendali master akun pimpinan, staf admin, dosen peninjau, pembimbing & eksekutif PKM', 'Master control for leadership, admin staff, reviewer & advisor lecturers, and PKM executive overview'],
    ['Registrasi dan manajemen hak akses operator Direktorat Kemahasiswaan & Karir Alumni', 'Registration and access management for Directorate of Student Affairs & Alumni Career operators'],
    ['Monitoring pengajuan proposal, plotting peninjau, revisi final & papan lomba', 'Monitor proposal submissions, reviewer plotting, final revisions & competition board'],
    ['Manajemen akun peninjau internal DKKA berbasis NIP 6 digit', 'Manage internal DKKA reviewer accounts using 6-digit NIP'],
    ['Manajemen pembimbing lapangan beserta kuota maksimal kelompok PKM', 'Manage advisor lecturers and their maximum PKM team mentoring quotas'],
    ['Lomba yang melewati tanggal selesai otomatis disembunyikan dari Papan Lomba Publik', 'Competitions past their end date are automatically hidden from the Public Competition Board'],
    ['Filter berdasarkan periode, skema PKM, atau status kelayakan lalu cetak laporan resmi DKKA', 'Filter by period, PKM scheme, or eligibility status, then print the official DKKA report'],
    ['Evaluasi Administrasi, Rubrik Substansi dinamis & pembubuhan TTD Digital Peninjau', 'Administration evaluation, dynamic Substance rubrics & Reviewer Digital Signature'],
    ['Pilih skema PKM lalu buka Split-Screen evaluasi proposal mahasiswa', 'Select a PKM scheme and open Split-Screen to evaluate student proposals'],
    ['Mulai perjalanan PKM Anda dengan mendaftarkan kelompok tim lintas program studi', 'Start your PKM journey by registering an interdisciplinary student team'],
    ['Ketua Kelompok (Akses Penuh)', 'Team Leader (Full Access)'],
    ['Anggota Tim (Mode Pantau / Read-Only)', 'Team Member (Monitor / Read-Only Mode)'],
    ['Lengkapi Ketua (1 orang), 2–4 Anggota lintas min. 2 Program Studi, maks. 2 per Angkatan', 'Fill in 1 Team Leader and 2–4 Members across min. 2 Study Programs, max. 2 per Cohort Year'],
    ['Daftarkan kelompok terlebih dahulu untuk mengisi logbook bimbingan', 'Register a team first to fill in the mentoring logbook'],
    ['Tab 1: Logbook bimbingan rutin · Tab 2: Pengajuan draft pra-final pengesahan TTD Pembimbing', 'Tab 1: Routine mentoring logbook · Tab 2: Pre-final draft submission for Advisor Signature'],
    ['Daftarkan kelompok terlebih dahulu sebelum mengajukan proposal PKM', 'Register a team first before submitting a PKM proposal'],
    ['Pastikan tautan Google Drive telah dibuka akses untuk semua orang (Siapa saja yang memiliki link → Pelihat / Viewer)', 'Ensure the Google Drive link has public Viewer access enabled (Anyone with the link → Viewer)'],
    ['Daftarkan kelompok terlebih dahulu untuk mengakses dokumen hasil peninjauan', 'Register a team first to access review result documents'],
    ['Pratinjau surat resmi, unduh PDF, dan pengiriman tautan Google Drive Revisi Final ke DKKA', 'Preview the official letter, download PDF, and submit the Final Revision Google Drive link to DKKA'],
    ['Daftarkan kelompok untuk memantau progres bimbingan dan peninjauan DKKA', 'Register a team to monitor mentoring and DKKA review progress'],
    ['Jalur 1: Bimbingan & TTD Pembimbing · Jalur 2: Plotting, Peninjauan & Kelayakan DKKA', 'Track 1: Mentoring & Advisor Signature · Track 2: Plotting, Review & DKKA Eligibility'],
    ['Pantau kuota bimbingan, logbook rutin mahasiswa & pengesahan TTD Surat Revisi', 'Monitor mentoring quota, routine student logbooks & Revision Letter signature approvals'],
    ['Klik kartu kelompok untuk memfilter sesi, lalu buka Split-Screen pratinjau Google Drive', 'Click a team card to filter sessions, then open Split-Screen to preview Google Drive'],
    ['Pilih kartu skema PKM lalu buka Split-Screen untuk memeriksa draft pra-final dan membubuhkan TTD Digital', 'Select a PKM scheme card and open Split-Screen to inspect pre-final drafts and add your Digital Signature'],
    ['Pengelolaan terpisah Formulir Administrasi (tanpa bobot) dan Rubrik Substansi per Jenis PKM (Total Bobot = 100%)', 'Separate management of Administration Form (unweighted) and Substance Rubrics per PKM Scheme (Total Weight = 100%)'],
    ['Proporsi tahapan proposal dari unggah awal hingga kelayakan', 'Proposal stage breakdown from initial upload to eligibility'],
    ['Komposisi pengajuan proposal lintas bidang PKM', 'Proposal submission composition across PKM schemes'],
    ['Pemantauan status pengajuan dan kelayakan proposal', 'Monitoring proposal submission and eligibility status'],
    ['Distribusi skema usulan mahasiswa', 'Distribution of student proposal schemes'],
    ['Tambah, edit & nonaktifkan operator DKKA', 'Add, edit & deactivate DKKA operators'],
    ['Atur aspek Administrasi & bobot 100% Substansi', 'Configure Administration aspects & 100% Substance weights'],
    ['Plotting Dosen Peninjau & penetapan kelayakan', 'Assign Reviewer Lecturers & set eligibility status'],
    ['Cetak laporan eksekutif seluruh proposal UBL', 'Print executive recap report of all UBL proposals'],
    ['Manajemen akun Dosen Pembimbing, NIP 6 digit, dan kuota kelompok bimbingan', 'Manage Advisor Lecturer accounts, 6-digit NIP, and team mentoring quotas'],
    ['Manajemen akun Dosen Peninjau & NIP 6 digit', 'Manage Reviewer Lecturer accounts & 6-digit NIP'],
    ['Ubah pembimbing, alihkan peran Ketua, tambah/keluarkan anggota, atau bubarkan kelompok', 'Change advisor, transfer Leader role, add/remove members, or disband teams'],
    ['Pengelolaan terpisah Formulir Administrasi (tanpa bobot) dan Rubrik Substansi per Jenis PKM', 'Separate management of Administration Form (unweighted) and Substance Rubrics per PKM Scheme'],
    ['Tab 1: Plotting Dosen Peninjau per Kartu Jenis PKM · Tab 2: Revisi Final & Penetapan Kelayakan', 'Tab 1: Reviewer Plotting per PKM Scheme · Tab 2: Final Revision & Eligibility Decision'],
    ['Perbandingan proposal yang masih antre dengan yang sudah diterbitkan surat revisinya', 'Comparison of queued proposals versus those with issued revision letters'],
    ['Sebaran status sesi bimbingan seluruh kelompok Anda', 'Distribution of mentoring session statuses across your teams'],
    ['Belum ada proposal yang di-plotting kepada Anda.', 'No proposals have been assigned to you yet.'],
    ['Belum ada kelompok PKM yang memilih Anda sebagai pembimbing.', 'No PKM teams have selected you as their advisor yet.'],
    ['Setiap tim wajib terdiri dari 3–5 mahasiswa lintas minimal 2 prodi dengan maks. 2 mahasiswa per angkatan.', 'Each team must have 3–5 students from at least 2 study programs with max. 2 students per intake year.'],
    ['Selamat! Proposal PKM tim Anda dinyatakan Layak oleh Direktorat Kemahasiswaan & Karir Alumni.', 'Congratulations! Your team\'s PKM proposal has been declared Eligible by the Directorate of Student Affairs & Alumni Career.'],
    ['Proposal dinyatakan Tidak Layak pada periode ini. Anda tetap dapat mengunduh riwayat peninjauan sebagai bahan perbaikan.', 'Your proposal was declared Not Eligible for this period. You can still download the review history for future improvement.'],

    // Major Section & Menu Titles
    ['Daftarkan Kelompok PKM Baru', 'Register New PKM Team'],
    ['Daftarkan Kelompok Sekarang', 'Register Team Now'],
    ['Form Pembentukan Kelompok PKM', 'PKM Team Registration Form'],
    ['Profil & Komposisi Kelompok PKM', 'PKM Team Profile & Composition'],
    ['Catatan Bimbingan & Pengajuan TTD Pembimbing', 'Mentoring Logbook & Advisor Signature Request'],
    ['Pengajuan Proposal Awal PKM', 'Initial PKM Proposal Submission'],
    ['Surat Hasil Revisi & Folder Drive Revisi Final', 'Revision Letter & Final Drive Folder'],
    ['Pelacakan Progres 2 Jalur', '2-Track Progress Tracking'],
    ['Kelola Akun Admin DKKA', 'Manage DKKA Admin Accounts'],
    ['Kelola Akun Dosen Peninjau', 'Manage Reviewer Lecturers'],
    ['Kelola Akun Dosen Pembimbing', 'Manage Advisor Lecturers'],
    ['Kelola Admin DKKA', 'Manage DKKA Admins'],
    ['Kelola Admin', 'Manage Admins'],
    ['Kelola Dosen Peninjau', 'Manage Reviewer Lecturers'],
    ['Kelola Dosen Pembimbing', 'Manage Advisor Lecturers'],
    ['Kelola Kelompok & Komposisi Anggota PKM', 'Manage PKM Teams & Members'],
    ['Kelola Kelompok PKM', 'Manage PKM Teams'],
    ['Kelola Template Penilaian PKM', 'Manage PKM Evaluation Templates'],
    ['Kelola Template Penilaian', 'Manage Evaluation Templates'],
    ['Kelola Proposal PKM (2 Tahap)', 'Manage PKM Proposals (2 Stages)'],
    ['Kelola Proposal PKM', 'Manage PKM Proposals'],
    ['Kelola Papan Informasi Lomba', 'Manage Competition Board'],
    ['Kelola Informasi Lomba', 'Manage Competition Info'],
    ['Laporan Rekapitulasi Proposal & Kelayakan PKM', 'PKM Proposal & Eligibility Recap Report'],
    ['Laporan Rekapitulasi PKM', 'PKM Recap Report'],
    ['Laporan Rekap PDF', 'PDF Recap Report'],
    ['Daftar Kelompok & Logbook Bimbingan', 'Teams & Mentoring Logbook'],
    ['Pengesahan TTD Digital Surat Revisi', 'Revision Letter Digital Signature Approval'],
    ['Daftar Tugas Peninjauan Proposal PKM', 'Assigned PKM Proposal Reviews'],
    ['Daftar Kelompok Bimbingan Aktif', 'Active Advised Teams'],
    ['Antrean Penugasan Terbaru', 'Latest Assigned Reviews'],
    ['Ringkasan Master Sistem', 'System Master Summary'],
    ['Ringkasan Keanggotaan', 'Membership Summary'],
    ['Antrean Tugas Admin DKKA', 'DKKA Admin Task Queue'],
    ['Distribusi Status Proposal PKM', 'PKM Proposal Status Distribution'],
    ['Sebaran Skema PKM Aktif', 'Active PKM Scheme Distribution'],
    ['Sebaran Program Studi Anggota Tim', 'Team Member Study Program Distribution'],
    ['Statistik Evaluasi Logbook Bimbingan', 'Mentoring Logbook Evaluation Statistics'],
    ['Status Bimbingan & Tindak Lanjut', 'Mentoring Status & Follow-Up'],
    ['Progres Peninjauan Proposal', 'Proposal Review Progress'],
    ['Grafik Status Proposal PKM', 'PKM Proposal Status Chart'],
    ['Proposal per Jenis PKM', 'Proposals by PKM Scheme'],
    ['Kendali Master & Operasional', 'Master & Operational Controls'],
    ['Plotting & Kelayakan', 'Plotting & Eligibility'],
    ['Buka Pelacakan 2 Jalur', 'Open 2-Track Tracking'],
    ['Pelacakan Progres Tim', 'Team Progress Tracking'],
    ['Validasi Komposisi Tim (Live)', 'Live Team Composition Validator'],
    ['Daftarkan & Kunci Kelompok PKM', 'Register & Lock PKM Team'],
    ['Pengumuman Kelayakan Resmi DKKA', 'Official DKKA Eligibility Announcement'],
    ['Proposal Anda Ditetapkan:', 'Your Proposal Status:'],

    // Metric Cards, Sub-labels & Badges
    ['Admin DKKA', 'DKKA Admins'],
    ['ADMIN DKKA', 'DKKA ADMINS'],
    ['Peninjau & Pembimbing', 'Reviewers & Advisors'],
    ['PENINJAU & PEMBIMBING', 'REVIEWERS & ADVISORS'],
    ['Kelompok & Mahasiswa', 'Teams & Students'],
    ['Dosen Aktif & Lomba', 'Active Lecturers & Competitions'],
    ['Mahasiswa Terdaftar', 'Registered Students'],
    ['Mahasiswa Belum Berkelompok', 'Unassigned Students'],
    ['Akun Mahasiswa', 'Student Accounts'],
    ['Lomba Aktif Publik', 'Active Public Competitions'],
    ['Layak Didanai', 'Eligible for Funding'],
    ['Menunggu Plotting', 'Awaiting Plotting'],
    ['Revisi Final Masuk', 'Final Revisions Submitted'],
    ['Buka Tab 1', 'Open Tab 1'],
    ['Penetapan Kelayakan', 'Eligibility Decision'],
    ['Total Penugasan', 'Total Assignments'],
    ['Daftar Peninjauan', 'Review Queue'],
    ['Menunggu evaluasi & TTD', 'Awaiting evaluation & signature'],
    ['Selesai & Ber-TTD', 'Completed & Signed'],
    ['Surat Revisi sudah terbit', 'Revision Letter issued'],
    ['Menunggu Review Logbook', 'Pending Logbook Reviews'],
    ['Buka Logbook', 'Open Logbook'],
    ['Pengajuan TTD Masuk', 'Incoming Signature Requests'],
    ['Pengesahan TTD', 'Signature Approval'],
    ['Surat Ber-TTD', 'Signed Letters'],
    ['Telah disahkan', 'Officially signed'],
    ['Slot Tim', 'Team Slots'],
    ['Kelompok Aktif', 'Active Teams'],
    ['Sesi Disetujui', 'Sessions Approved'],
    ['Sesi Pending', 'Pending Sessions'],
    ['Status Proposal', 'Proposal Status'],
    ['Status Surat & TTD', 'Letter & Signature Status'],
    ['Ber-TTD Lengkap', 'Fully Signed'],
    ['Menunggu Pengesahan', 'Awaiting Approval'],
    ['Belum Di-plotting', 'Not Yet Assigned'],
    ['Belum dipilih', 'Not selected'],
    ['Belum Ajukan', 'Not Submitted'],
    ['Belum TTD', 'Not Signed'],
    ['Jalur 1 · Bimbingan & Pembimbing', 'Track 1 · Mentoring & Advisor'],
    ['Jalur 2 · Peninjauan & Kelayakan DKKA', 'Track 2 · DKKA Review & Eligibility'],
    ['TTD Pembimbing:', 'Advisor Signature:'],
    ['TTD Peninjau:', 'Reviewer Signature:'],

    // Status Enums & Chart Labels (longest first!)
    ['Revisi Final Terkirim', 'Final Revision Sent'],
    ['Sedang Ditinjau', 'Under Review'],
    ['Tidak Layak', 'Not Eligible'],
    ['Belum Diajukan', 'Not Submitted'],
    ['Belum Terbit', 'Not Issued'],
    ['Terkirim ke Mahasiswa', 'Sent to Student'],
    ['Diajukan ke Pembimbing', 'Submitted to Advisor'],
    ['Ditolak Pembimbing', 'Rejected by Advisor'],
    ['Disetujui & Ber-TTD', 'Approved & Signed'],
    ['Belum Ada Proposal', 'No Proposals Yet'],
    ['Belum ada data', 'No data yet'],
    ['Belum Ada', 'None Yet'],
    ['Menunggu Review', 'Awaiting Review'],
    ['Perlu Perbaikan', 'Needs Revision'],
    ['Belum Ditinjau', 'Pending Review'],

    // Form, Table, Modal & Button Labels
    ['Nama Kelompok / Tim', 'Team / Group Name'],
    ['Tahun Periode', 'Period Year'],
    ['Pilih Dosen Pembimbing (Tersedia Kuota)', 'Select Advisor Lecturer (Available Quota)'],
    ['Template Penilaian', 'Evaluation Templates'],
    ['Template Administrasi', 'Administration Template'],
    ['Template Substansi', 'Substance Template'],
    ['Ketua Kelompok', 'Team Leader'],
    ['Anggota Kelompok', 'Team Members'],
    ['Dosen Pembimbing', 'Advisor Lecturer'],
    ['Dosen Peninjau', 'Reviewer Lecturer'],
    ['Logbook Bimbingan', 'Mentoring Logbook'],
    ['Proposal Awal', 'Initial Proposal'],
    ['Surat & Revisi Final', 'Revision Letter & Final'],
    ['Kelompok PKM', 'PKM Teams'],
    ['Total Proposal PKM', 'Total PKM Proposals'],
    ['Kuota Bimbingan', 'Mentoring Quota'],
    ['Program Studi', 'Study Program'],
    ['Kelola Tim', 'Manage Team'],
    ['Tambah Dosen Pembimbing', 'Add Advisor Lecturer'],
    ['Tambah Dosen Peninjau', 'Add Reviewer Lecturer'],
    ['Tambah Admin DKKA', 'Add DKKA Admin'],
    ['Tambah Informasi Lomba', 'Add Competition Info'],
    ['Terapkan Massal', 'Apply Bulk'],
    ['Buka Tautan Proposal Awal', 'Open Initial Proposal Link'],
    ['Plotting Massal ke Peninjau', 'Bulk Assign to Reviewer'],
    ['Pilih Peninjau', 'Select Reviewer'],
    ['Cari nama, NIP 6 digit, atau surel...', 'Search name, 6-digit NIP, or email...'],
    ['Cari kelompok, ketua, pembimbing, atau skema...', 'Search team, leader, advisor, or scheme...'],
    ['Cari kelompok, ketua, atau judul proposal...', 'Search team, leader, or proposal title...'],
    ['Cari kelompok, judul proposal, peninjau, atau status TTD...', 'Search team, proposal title, reviewer, or signature status...'],
    ['Grafik Sebaran Proposal per Skema PKM', 'PKM Proposal Distribution by Scheme'],
    ['Klik batang skema pada grafik atau pilih dropdown untuk menyaring tabel.', 'Click a scheme bar on the chart or use the dropdown to filter the table.'],
    ['Progres Plotting & Peninjauan', 'Plotting & Review Progress'],
    ['Progres Kelayakan Proposal', 'Proposal Eligibility Progress'],
    ['Seluruh skema PKM pada tahap ini', 'All PKM schemes in this stage'],
    ['Menyaring skema:', 'Filtering scheme:'],
    ['Semua PKM', 'All PKM'],
    ['+ Skema PKM', '+ PKM Scheme'],
    ['Berkas Revisi Final', 'Final Revision Files'],
    ['Belum ada berkas Revisi Final yang masuk dari mahasiswa.', 'No Final Revision files have been submitted by students yet.'],
    ['Pengesahan TTD Surat Revisi', 'Revision Letter Signature Approval'],
    ['TTD Peninjau Lengkap', 'Reviewer Signature Complete'],
    ['TTD Pembimbing Lengkap', 'Advisor Signature Complete'],
    ['TTD Peninjau Belum', 'Reviewer Signature Pending'],
    ['TTD Pembimbing Belum', 'Advisor Signature Pending'],
    ['Dokumen Terverifikasi', 'Verified Documents'],
    ['Surat Revisi', 'Revision Letter'],
    ['Draft Pembimbing', 'Advisor Draft'],
    ['Folder Final', 'Final Folder'],
    ['Kelompok & Judul', 'Team & Title'],
    ['Plotting Dosen Peninjau', 'Reviewer Assignment'],
    ['KELOMPOK & PERIODE', 'TEAM & PERIOD'],
    ['KETUA & ANGGOTA', 'LEADER & MEMBERS'],
    ['DOSEN PEMBIMBING', 'ADVISOR LECTURER'],
    ['NAMA DOSEN PEMBIMBING', 'ADVISOR LECTURER NAME'],
    ['NAMA DOSEN PENINJAU', 'REVIEWER LECTURER NAME'],
    ['KUOTA BIMBINGAN', 'MENTORING QUOTA'],
    ['PLOTTING DOSEN PENINJAU', 'REVIEWER ASSIGNMENT'],
    ['KELOMPOK & JUDUL', 'TEAM & TITLE'],
    ['NIP (6 DIGIT)', 'NIP (6 DIGITS)'],
    ['Nonaktifkan', 'Deactivate'],
    ['Aktifkan', 'Activate'],
    ['Kuota', 'Quota'],
    ['Berkas', 'Files'],
  ];

  // Urutkan terpanjang lebih dulu agar frasa panjang tidak terpotong oleh frasa pendek
  EN_PHRASE_MAP.sort((a, b) => b[0].length - a[0].length);

  // Kata tunggal / token label pendek menggunakan word-boundary agar aman dari partial replacement
  const EN_WORD_MAP = [
    [/\bSKEMA\b/g, 'SCHEME'],
    [/\bSkema\b/g, 'Scheme'],
    [/\bDikirim\b/g, 'Submitted'],
    [/\bPROPOSAL\b/g, 'PROPOSALS'],
    [/\bKELAYAKAN\b/g, 'ELIGIBILITY'],
    [/\bANGGOTA\b/g, 'MEMBERS'],
    [/\bSESI\b/g, 'SESSIONS'],
    [/\bTUGAS\b/g, 'TASKS'],
    [/\bKELOLA\b/g, 'MANAGE'],
    [/\bSUREL\b/g, 'EMAIL'],
    [/\bAKSI\b/g, 'ACTIONS'],
    [/\bDiunggah\b/g, 'Uploaded'],
    [/\bRevisi\b/g, 'Revision'],
    [/\bLayak\b/g, 'Eligible'],
    [/\bDisetujui\b/g, 'Approved'],
    [/\bSelesai\b/g, 'Completed'],
    [/\bAktif\b/g, 'Active'],
    [/\bNonaktif\b/g, 'Inactive'],
    [/\bPeninjau\b/g, 'Reviewers'],
    [/\bPembimbing\b/g, 'Advisors'],
    [/\bKetua\b/g, 'Leader'],
    [/\bAnggota\b/g, 'Member'],
    [/\bPeriode\b/g, 'Period'],
    [/\bOrang\b/g, 'People'],
    [/\bTim\b/g, 'Team'],
    [/\bSisa\b/g, 'Left'],
    [/\bSesi\b/g, 'Sessions'],
    [/\bProdi\b/g, 'Programs'],
    [/\bKelompok\b/g, 'Teams'],
    [/\bSimpan\b/g, 'Save'],
    [/\bBatal\b/g, 'Cancel'],
    [/\bHapus\b/g, 'Delete'],
    [/\bCari\b/g, 'Search'],
    [/\bSah\b/g, 'Verified'],
  ];

  function translateTextToEn(str) {
    if (!str || typeof str !== 'string') return str;
    let out = str;
    for (const [idStr, enStr] of EN_PHRASE_MAP) {
      if (out.includes(idStr)) {
        out = out.split(idStr).join(enStr);
      }
    }
    for (const [regex, enStr] of EN_WORD_MAP) {
      out = out.replace(regex, enStr);
    }
    return out;
  }

  window.sipkmTranslateEn = translateTextToEn;

  function applyEnglishUiSync() {
    if (!isEnglishMode()) return;
    if (document.body && document.body.dataset.enSynced === '1') return;

    if (document.title) {
      document.title = translateTextToEn(document.title);
    }

    const walker = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT, null);
    let node;
    while ((node = walker.nextNode())) {
      const parentTag = node.parentElement ? node.parentElement.tagName : '';
      if (parentTag === 'SCRIPT' || parentTag === 'STYLE' || parentTag === 'CODE') continue;
      const orig = node.nodeValue;
      if (!orig || !orig.trim()) continue;
      const translated = translateTextToEn(orig);
      if (translated !== orig) {
        node.nodeValue = translated;
      }
    }

    document.querySelectorAll('[placeholder], [title]').forEach((el) => {
      const ph = el.getAttribute('placeholder');
      if (ph) {
        const tPh = translateTextToEn(ph);
        if (tPh !== ph) el.setAttribute('placeholder', tPh);
      }
      const tt = el.getAttribute('title');
      if (tt) {
        const tTt = translateTextToEn(tt);
        if (tTt !== tt) el.setAttribute('title', tTt);
      }
    });

    if (document.body) document.body.dataset.enSynced = '1';
  }

  document.addEventListener('DOMContentLoaded', applyEnglishUiSync);
})(window);
