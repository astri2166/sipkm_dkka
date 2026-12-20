<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class SplitPeninjauanAndPengajuanTtd extends Migration
{
    public function up()
    {
        // 1. Tambah 6 kolom Surat Pengajuan TTD Pembimbing pada proposal_pkm
        $this->db->query("
            ALTER TABLE proposal_pkm
              ADD COLUMN rincianRevisiKetua TEXT NULL AFTER tglUnggahRevisi,
              ADD COLUMN tautanDriveLampiran VARCHAR(255) NULL AFTER rincianRevisiKetua,
              ADD COLUMN statusPengajuanTtd ENUM('Belum Diajukan','Diajukan ke Pembimbing','Ditolak Pembimbing','Disetujui & Ber-TTD') NOT NULL DEFAULT 'Belum Diajukan' AFTER tautanDriveLampiran,
              ADD COLUMN catatanPenolakanPembimbing TEXT NULL AFTER statusPengajuanTtd,
              ADD COLUMN ttdPembimbing TEXT NULL AFTER catatanPenolakanPembimbing,
              ADD COLUMN tglTtdPembimbing DATE NULL AFTER ttdPembimbing
        ");

        // 2. Migrasi data TTD Pembimbing dari peninjauan_proposal ke proposal_pkm
        $this->db->query("
            UPDATE proposal_pkm p
            INNER JOIN peninjauan_proposal pp ON pp.idProposal = p.idProposal
            SET
              p.statusPengajuanTtd = CASE
                WHEN pp.statusSuratRevisi IN ('Diajukan ke Pembimbing','Ditolak Pembimbing','Disetujui & Ber-TTD') THEN pp.statusSuratRevisi
                ELSE 'Belum Diajukan'
              END,
              p.catatanPenolakanPembimbing = pp.catatanPenolakanPembimbing,
              p.ttdPembimbing = pp.ttdPembimbing,
              p.tglTtdPembimbing = pp.tglTtdPembimbing
        ");

        // 3. Ubah peninjauan_proposal menjadi relasi 1:N (Administrasi & Substansi)
        $this->db->query("
            ALTER TABLE peninjauan_proposal
              ADD COLUMN jenisTinjauan ENUM('Administrasi','Substansi') NOT NULL DEFAULT 'Administrasi' AFTER idPeninjau,
              ADD UNIQUE KEY uq_proposal_jenis (idProposal, jenisTinjauan),
              DROP INDEX idProposal,
              DROP COLUMN statusSuratRevisi,
              DROP COLUMN catatanPenolakanPembimbing,
              DROP COLUMN ttdPembimbing,
              DROP COLUMN tglTtdPembimbing
        ");
    }

    public function down()
    {
        $this->db->query("
            ALTER TABLE peninjauan_proposal
              ADD COLUMN statusSuratRevisi ENUM('Belum Terbit','Terkirim ke Mahasiswa','Diajukan ke Pembimbing','Ditolak Pembimbing','Disetujui & Ber-TTD') NOT NULL DEFAULT 'Belum Terbit' AFTER catatanSubstansi,
              ADD COLUMN catatanPenolakanPembimbing TEXT NULL AFTER statusSuratRevisi,
              ADD COLUMN ttdPembimbing VARCHAR(100) NULL AFTER ttdPeninjau,
              ADD COLUMN tglTtdPembimbing DATE NULL AFTER ttdPembimbing,
              ADD UNIQUE KEY idProposal (idProposal),
              DROP INDEX uq_proposal_jenis,
              DROP COLUMN jenisTinjauan
        ");

        $this->db->query("
            ALTER TABLE proposal_pkm
              DROP COLUMN rincianRevisiKetua,
              DROP COLUMN tautanDriveLampiran,
              DROP COLUMN statusPengajuanTtd,
              DROP COLUMN catatanPenolakanPembimbing,
              DROP COLUMN ttdPembimbing,
              DROP COLUMN tglTtdPembimbing
        ");
    }
}
