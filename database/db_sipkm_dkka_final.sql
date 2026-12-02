-- ============================================================================
-- SISTEM INFORMASI PENGELOLAAN PKM & PAPAN INFORMASI LOMBA (SIPKM-DKKA)
-- DKKA UNIVERSITAS BUDI LUHUR
-- Skema Database Final: 5 Tabel Inti, 6 Role (Single Table users)
-- Database: db_sipkm_dkka
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `db_sipkm_dkka`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE `db_sipkm_dkka`;

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- Bersihkan tabel lama / existing agar import phpMyAdmin berjalan mulus
DROP TABLE IF EXISTS `informasi_lomba`;
DROP TABLE IF EXISTS `peninjauan_proposal`;
DROP TABLE IF EXISTS `proposal_pkm`;
DROP TABLE IF EXISTS `kelompok_pkm`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `migrations`;
DROP TABLE IF EXISTS `admin`;
DROP TABLE IF EXISTS `dosen_peninjau`;
DROP TABLE IF EXISTS `dosen_pembimbing`;
DROP TABLE IF EXISTS `mahasiswa`;
DROP TABLE IF EXISTS `user`;

-- ----------------------------------------------------------------------------
-- 1. Tabel: users (Single Table untuk 6 Role)
--    Dibuat lebih dulu tanpa FK melingkar ke kelompok_pkm
-- ----------------------------------------------------------------------------
CREATE TABLE `users` (
  `id_user` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_kelompok` INT(11) UNSIGNED DEFAULT NULL COMMENT 'FK ke kelompok_pkm.id_kelompok (khusus Ketua & Member)',
  `username` VARCHAR(50) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `nama_lengkap` VARCHAR(100) NOT NULL,
  `role` ENUM('SuperAdmin','Admin','Dosen','Pembimbing','Ketua','Member') NOT NULL DEFAULT 'Member',
  `nim` VARCHAR(20) DEFAULT NULL COMMENT 'Khusus Ketua & Member',
  `nip` VARCHAR(30) DEFAULT NULL COMMENT 'Khusus SuperAdmin, Admin, Dosen, & Pembimbing',
  `program_studi` VARCHAR(100) DEFAULT NULL COMMENT 'Khusus Ketua & Member',
  `jabatan` VARCHAR(50) DEFAULT NULL COMMENT 'Khusus SuperAdmin & Admin',
  `kuota_bimbingan` INT(11) DEFAULT 2 COMMENT 'Khusus Pembimbing; batas maks. 2 kelompok per periode',
  `status_akun` ENUM('Aktif','Nonaktif') NOT NULL DEFAULT 'Aktif',
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `uk_users_username` (`username`),
  UNIQUE KEY `uk_users_email` (`email`),
  UNIQUE KEY `uk_users_nim` (`nim`),
  UNIQUE KEY `uk_users_nip` (`nip`),
  KEY `idx_users_kelompok` (`id_kelompok`),
  KEY `idx_users_role` (`role`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ----------------------------------------------------------------------------
-- 2. Tabel: kelompok_pkm
--    Dibuat tanpa FK melingkar ke users terlebih dahulu
-- ----------------------------------------------------------------------------
CREATE TABLE `kelompok_pkm` (
  `id_kelompok` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_user` INT(11) UNSIGNED NOT NULL COMMENT 'FK ke users.id_user (Dosen Pembimbing)',
  `nama_kelompok` VARCHAR(100) NOT NULL,
  `tahun_periode` VARCHAR(10) NOT NULL,
  `nim_ketua` VARCHAR(20) NOT NULL,
  `jumlah_anggota` INT(11) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id_kelompok`),
  KEY `idx_kelompok_pembimbing` (`id_user`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ----------------------------------------------------------------------------
-- Penambahan Constraint Foreign Key Sirkular (users <-> kelompok_pkm)
-- ----------------------------------------------------------------------------
ALTER TABLE `users`
  ADD CONSTRAINT `fk_users_kelompok`
  FOREIGN KEY (`id_kelompok`) REFERENCES `kelompok_pkm` (`id_kelompok`)
  ON DELETE SET NULL ON UPDATE CASCADE;

ALTER TABLE `kelompok_pkm`
  ADD CONSTRAINT `fk_kelompok_pembimbing`
  FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`)
  ON DELETE RESTRICT ON UPDATE CASCADE;

-- ----------------------------------------------------------------------------
-- 3. Tabel: proposal_pkm
-- ----------------------------------------------------------------------------
CREATE TABLE `proposal_pkm` (
  `id_proposal` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_kelompok` INT(11) UNSIGNED NOT NULL,
  `judul_proposal` VARCHAR(255) NOT NULL,
  `jenis_pkm` VARCHAR(50) NOT NULL,
  `tautan_google_docs` TEXT NOT NULL,
  `tautan_proposal_revisi` TEXT DEFAULT NULL COMMENT 'Link Google Drive Proposal Hasil Revisi sebelum pengesahan TTD Pembimbing',
  `tautan_revisi_final` TEXT DEFAULT NULL COMMENT 'Link Folder Drive Revisi Final (Proposal Revisi + PDF Surat Revisi ber-TTD)',
  `status_proposal` ENUM('Diunggah','Sedang Ditinjau','Perlu Revisi','Revisi Final Diunggah','Layak','Tidak Layak') NOT NULL DEFAULT 'Diunggah',
  `tgl_unggah` DATE NOT NULL,
  `tgl_unggah_revisi` DATE DEFAULT NULL,
  PRIMARY KEY (`id_proposal`),
  UNIQUE KEY `uk_proposal_kelompok` (`id_kelompok`),
  CONSTRAINT `fk_proposal_kelompok`
    FOREIGN KEY (`id_kelompok`) REFERENCES `kelompok_pkm` (`id_kelompok`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ----------------------------------------------------------------------------
-- 4. Tabel: peninjauan_proposal
-- ----------------------------------------------------------------------------
CREATE TABLE `peninjauan_proposal` (
  `id_peninjauan` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_proposal` INT(11) UNSIGNED NOT NULL,
  `id_user` INT(11) UNSIGNED NOT NULL COMMENT 'FK ke users.id_user (Dosen Peninjau / role=Dosen)',
  `catatan_administrasi` TEXT DEFAULT NULL COMMENT 'Card 1: Catatan administrasi dari Dosen Peninjau',
  `catatan_substansi` TEXT DEFAULT NULL COMMENT 'Card 2: Catatan substansi dari Dosen Peninjau',
  `status_penugasan` ENUM('Belum Ditinjau','Selesai') NOT NULL DEFAULT 'Belum Ditinjau',
  `status_surat_revisi` ENUM('Belum Ada','Tersedia','Menunggu TTD Pembimbing','Disetujui & Ber-TTD') NOT NULL DEFAULT 'Belum Ada',
  `ttd_pembimbing` LONGTEXT DEFAULT NULL COMMENT 'Data Base64 PNG atau path file TTD Digital Canvas Dosen Pembimbing',
  `tgl_penugasan` DATE NOT NULL,
  `tgl_selesai_tinjau` DATE DEFAULT NULL,
  `tgl_ttd_pembimbing` DATE DEFAULT NULL,
  PRIMARY KEY (`id_peninjauan`),
  UNIQUE KEY `uk_peninjauan_proposal` (`id_proposal`),
  KEY `idx_peninjauan_peninjau` (`id_user`),
  CONSTRAINT `fk_peninjauan_proposal`
    FOREIGN KEY (`id_proposal`) REFERENCES `proposal_pkm` (`id_proposal`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_peninjauan_peninjau`
    FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ----------------------------------------------------------------------------
-- 5. Tabel: informasi_lomba
-- ----------------------------------------------------------------------------
CREATE TABLE `informasi_lomba` (
  `id_lomba` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_user` INT(11) UNSIGNED NOT NULL COMMENT 'FK ke users.id_user (Admin pengunggah)',
  `judul_lomba` VARCHAR(200) NOT NULL,
  `kategori_lomba` VARCHAR(100) NOT NULL,
  `deskripsi_lomba` TEXT NOT NULL,
  `timeline_mulai` DATE NOT NULL,
  `timeline_selesai` DATE NOT NULL,
  `poster_banner` VARCHAR(255) DEFAULT NULL,
  PRIMARY KEY (`id_lomba`),
  KEY `idx_lomba_admin` (`id_user`),
  CONSTRAINT `fk_lomba_admin`
    FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================================================
-- DATA AWAL (SEED DATA) — SEMUA 6 ROLE + 3 INFORMASI LOMBA
-- Password default semua akun dummy: password123
-- Hash bcrypt: $2y$10$iV5LAfU8XP3Rw3feZN50O.TI5HjEqaM1gdnYKNJl7kLKiZK9jeo5a
-- ============================================================================

-- 1. Insert users (SuperAdmin, Admin, Dosen, Pembimbing, Ketua, Member)
INSERT INTO `users` (`id_user`, `id_kelompok`, `username`, `email`, `password`, `nama_lengkap`, `role`, `nim`, `nip`, `program_studi`, `jabatan`, `kuota_bimbingan`, `status_akun`) VALUES
-- SuperAdmin (1)
(1, NULL, 'superadmin', 'superadmin.dkka@budiluhur.ac.id', '$2y$10$iV5LAfU8XP3Rw3feZN50O.TI5HjEqaM1gdnYKNJl7kLKiZK9jeo5a', 'Budi Santoso, M.Kom.', 'SuperAdmin', NULL, '198801012015011001', NULL, 'Super Admin DKKA', NULL, 'Aktif'),
-- Admin (1)
(2, NULL, 'admindkka', 'admin.dkka@budiluhur.ac.id', '$2y$10$iV5LAfU8XP3Rw3feZN50O.TI5HjEqaM1gdnYKNJl7kLKiZK9jeo5a', 'Rina Kartika, S.E.', 'Admin', NULL, '199205142018032002', NULL, 'Admin DKKA', NULL, 'Aktif'),
-- Dosen Peninjau (2)
(3, NULL, 'dosen1', 'ahmad.fauzi@budiluhur.ac.id', '$2y$10$iV5LAfU8XP3Rw3feZN50O.TI5HjEqaM1gdnYKNJl7kLKiZK9jeo5a', 'Dr. Ahmad Fauzi, M.T.', 'Dosen', NULL, '0315088501', NULL, NULL, NULL, 'Aktif'),
(4, NULL, 'dosen2', 'siti.rahmawati@budiluhur.ac.id', '$2y$10$iV5LAfU8XP3Rw3feZN50O.TI5HjEqaM1gdnYKNJl7kLKiZK9jeo5a', 'Siti Rahmawati, S.Kom., M.Cs.', 'Dosen', NULL, '0322118902', NULL, NULL, NULL, 'Aktif'),
-- Dosen Pembimbing (2) dengan kuota_bimbingan = 2
(5, NULL, 'pembimbing1', 'hendra.wijaya@budiluhur.ac.id', '$2y$10$iV5LAfU8XP3Rw3feZN50O.TI5HjEqaM1gdnYKNJl7kLKiZK9jeo5a', 'Dr. Hendra Wijaya, S.Kom., M.T.I.', 'Pembimbing', NULL, '0310048201', NULL, NULL, 2, 'Aktif'),
(6, NULL, 'pembimbing2', 'lestari.handayani@budiluhur.ac.id', '$2y$10$iV5LAfU8XP3Rw3feZN50O.TI5HjEqaM1gdnYKNJl7kLKiZK9jeo5a', 'Dr. Lestari Handayani, M.M.', 'Pembimbing', NULL, '0318078603', NULL, NULL, 2, 'Aktif'),
-- Mahasiswa Ketua Contoh (1) -> Kelompok 1
(7, NULL, 'ketua1', '2412501001@student.budiluhur.ac.id', '$2y$10$iV5LAfU8XP3Rw3feZN50O.TI5HjEqaM1gdnYKNJl7kLKiZK9jeo5a', 'Rizky Pratama', 'Ketua', '2412501001', NULL, 'Sistem Informasi', NULL, NULL, 'Aktif'),
-- 4 Mahasiswa Member Siap Bentuk Kelompok (id_kelompok = NULL)
(8, NULL, 'mhs1', '2412501002@student.budiluhur.ac.id', '$2y$10$iV5LAfU8XP3Rw3feZN50O.TI5HjEqaM1gdnYKNJl7kLKiZK9jeo5a', 'Nadia Putri', 'Member', '2412501002', NULL, 'Teknik Informatika', NULL, NULL, 'Aktif'),
(9, NULL, 'mhs2', '2412501003@student.budiluhur.ac.id', '$2y$10$iV5LAfU8XP3Rw3feZN50O.TI5HjEqaM1gdnYKNJl7kLKiZK9jeo5a', 'Dimas Aditya Saputra', 'Member', '2412501003', NULL, 'Sistem Komputer', NULL, NULL, 'Aktif'),
(10, NULL, 'mhs3', '2412501004@student.budiluhur.ac.id', '$2y$10$iV5LAfU8XP3Rw3feZN50O.TI5HjEqaM1gdnYKNJl7kLKiZK9jeo5a', 'Aulia Rahma', 'Member', '2412501004', NULL, 'Manajemen', NULL, NULL, 'Aktif'),
(11, NULL, 'mhs4', '2412501005@student.budiluhur.ac.id', '$2y$10$iV5LAfU8XP3Rw3feZN50O.TI5HjEqaM1gdnYKNJl7kLKiZK9jeo5a', 'Fajar Nugroho', 'Member', '2412501005', NULL, 'Ilmu Komunikasi', NULL, NULL, 'Aktif');

-- 2. Insert 1 contoh kelompok_pkm agar role Ketua terwakili & menguji sisa kuota pembimbing1 (1/2)
INSERT INTO `kelompok_pkm` (`id_kelompok`, `id_user`, `nama_kelompok`, `tahun_periode`, `nim_ketua`, `jumlah_anggota`) VALUES
(1, 5, 'Tim Inovasi Smart Campus UBL', '2026', '2412501001', 1);

UPDATE `users` SET `id_kelompok` = 1 WHERE `id_user` = 7;

-- 3. Insert 3 contoh informasi_lomba (id_user = 2 / Admin DKKA)
INSERT INTO `informasi_lomba` (`id_lomba`, `id_user`, `judul_lomba`, `kategori_lomba`, `deskripsi_lomba`, `timeline_mulai`, `timeline_selesai`, `poster_banner`) VALUES
(1, 2, 'Program Kreativitas Mahasiswa (PKM) Internal UBL 2026', 'PKM & Karya Ilmiah', 'Seleksi pendanaan dan pembinaan proposal PKM 10 bidang tingkat Universitas Budi Luhur menuju PIMNAS 2026. Wajib membentuk kelompok 3-5 mahasiswa dengan 1 Dosen Pembimbing.', '2026-11-01', '2026-12-30', NULL),
(2, 2, 'GEMASTIK XIX — Divisi Pengembangan Perangkat Lunak', 'Teknologi & IT', 'Pagelaran Mahasiswa Nasional Bidang Teknologi Informasi dan Komunikasi. Daftarkan tim terbaikmu melalui DKKA Universitas Budi Luhur.', '2026-11-15', '2027-01-15', NULL),
(3, 2, 'Kompetisi Bisnis Mahasiswa Indonesia (KBMI) 2026', 'Kewirausahaan', 'Ajang hibah modal usaha dan pendampingan bisnis bagi mahasiswa aktif Universitas Budi Luhur yang memiliki rintisan usaha inovatif.', '2026-11-20', '2027-01-25', NULL);

SET FOREIGN_KEY_CHECKS = 1;
