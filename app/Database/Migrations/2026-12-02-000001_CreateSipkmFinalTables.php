<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSipkmFinalTables extends Migration
{
    public function up()
    {
        $this->db->disableForeignKeyChecks();

        // 1. Tabel: user (6 Role: SuperAdmin, Admin, Dosen, Pembimbing, Ketua, Member)
        $this->forge->addField([
            'idUser' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'idKelompok' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'email' => [
                'type'       => 'VARCHAR',
                'constraint' => 60,
                'unique'     => true,
            ],
            'password' => [
                'type'       => 'VARCHAR',
                'constraint' => 60,
            ],
            'namaLengkap' => [
                'type'       => 'VARCHAR',
                'constraint' => 60,
            ],
            'role' => [
                'type'       => 'ENUM',
                'constraint' => ['SuperAdmin', 'Admin', 'Dosen', 'Pembimbing', 'Ketua', 'Member'],
                'default'    => 'Member',
            ],
            'nim' => [
                'type'       => 'CHAR',
                'constraint' => 10,
                'null'       => true,
                'unique'     => true,
            ],
            'nip' => [
                'type'       => 'CHAR',
                'constraint' => 6,
                'null'       => true,
                'unique'     => true,
            ],
            'programStudi' => [
                'type'       => 'VARCHAR',
                'constraint' => 40,
                'null'       => true,
            ],
            'kuotaBimbingan' => [
                'type'       => 'TINYINT',
                'constraint' => 4,
                'unsigned'   => true,
                'null'       => true,
            ],
            'statusAkun' => [
                'type'       => 'ENUM',
                'constraint' => ['Aktif', 'Nonaktif'],
                'default'    => 'Aktif',
            ],
        ]);
        $this->forge->addKey('idUser', true);
        $this->forge->addKey('idKelompok');
        $this->forge->addKey('role');
        $this->forge->createTable('user', true);

        // 2. Tabel: kelompok_pkm
        $this->forge->addField([
            'idKelompok' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'idPembimbing' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'namaKelompok' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
            ],
            'tahunPeriode' => [
                'type'       => 'CHAR',
                'constraint' => 4,
            ],
        ]);
        $this->forge->addKey('idKelompok', true);
        $this->forge->addKey('idPembimbing');
        $this->forge->createTable('kelompok_pkm', true);

        // 3. Tabel: bimbingan
        $this->forge->addField([
            'idBimbingan' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'idKelompok' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'tglBimbingan' => [
                'type' => 'DATE',
            ],
            'topikBimbingan' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'tautanDraftDocs' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
            ],
            'progresMahasiswa' => [
                'type' => 'TEXT',
            ],
            'catatanPembimbing' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'statusBimbingan' => [
                'type'       => 'ENUM',
                'constraint' => ['Menunggu Review', 'Perlu Perbaikan', 'Disetujui'],
                'default'    => 'Menunggu Review',
            ],
        ]);
        $this->forge->addKey('idBimbingan', true);
        $this->forge->addKey('idKelompok');
        $this->forge->createTable('bimbingan', true);

        // 4. Tabel: proposal_pkm
        $this->forge->addField([
            'idProposal' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'idKelompok' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'unique'     => true,
            ],
            'judulProposal' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
            ],
            'jenisPKM' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
            ],
            'tautanGoogleDocs' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
            ],
            'tautanRevisiFinal' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
                'null'       => true,
            ],
            'statusProposal' => [
                'type'       => 'ENUM',
                'constraint' => ['Diunggah', 'Sedang Ditinjau', 'Revisi', 'Revisi Final Terkirim', 'Layak', 'Tidak Layak'],
                'default'    => 'Diunggah',
            ],
            'tglUnggah' => [
                'type' => 'DATE',
            ],
            'tglUnggahRevisi' => [
                'type' => 'DATE',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('idProposal', true);
        $this->forge->createTable('proposal_pkm', true);

        // 5. Tabel: peninjauan_proposal
        $this->forge->addField([
            'idPeninjauan' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'idProposal' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'unique'     => true,
            ],
            'idPeninjau' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'catatanAdministrasi' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'catatanSubstansi' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'statusSuratRevisi' => [
                'type'       => 'ENUM',
                'constraint' => ['Belum Terbit', 'Terkirim ke Mahasiswa', 'Diajukan ke Pembimbing', 'Ditolak Pembimbing', 'Disetujui & Ber-TTD'],
                'default'    => 'Belum Terbit',
            ],
            'catatanPenolakanPembimbing' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'ttdPeninjau' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ],
            'ttdPembimbing' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ],
            'tglTtdPembimbing' => [
                'type' => 'DATE',
                'null' => true,
            ],
            'statusPenugasan' => [
                'type'       => 'ENUM',
                'constraint' => ['Belum Ditinjau', 'Selesai'],
                'default'    => 'Belum Ditinjau',
            ],
            'tglPenugasan' => [
                'type' => 'DATE',
            ],
            'tglSelesaiTinjau' => [
                'type' => 'DATE',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('idPeninjauan', true);
        $this->forge->addKey('idPeninjau');
        $this->forge->createTable('peninjauan_proposal', true);

        // 6. Tabel: informasi_lomba
        $this->forge->addField([
            'idLomba' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'idAdmin' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'judulLomba' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'kategoriLomba' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
            ],
            'deskripsiLomba' => [
                'type' => 'TEXT',
            ],
            'tautanPendaftaran' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
                'null'       => true,
            ],
            'timelineMulai' => [
                'type' => 'DATE',
            ],
            'timelineSelesai' => [
                'type' => 'DATE',
            ],
            'posterBanner' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ],
        ]);
        $this->forge->addKey('idLomba', true);
        $this->forge->addKey('idAdmin');
        $this->forge->createTable('informasi_lomba', true);

        // 7. Tabel: template_penilaian
        $this->forge->addField([
            'idTemplate' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'idAdmin' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'jenisTemplate' => [
                'type'       => 'ENUM',
                'constraint' => ['Administrasi', 'Substansi'],
            ],
            'jenisPKM' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'null'       => true,
            ],
            'isiTemplate' => [
                'type' => 'TEXT',
            ],
            'tahunBerlaku' => [
                'type'       => 'CHAR',
                'constraint' => 4,
            ],
        ]);
        $this->forge->addKey('idTemplate', true);
        $this->forge->addKey('idAdmin');
        $this->forge->createTable('template_penilaian', true);

        // Relasi Foreign Key 3NF
        $this->db->query('ALTER TABLE `user` ADD CONSTRAINT `fk_user_kelompok` FOREIGN KEY (`idKelompok`) REFERENCES `kelompok_pkm`(`idKelompok`) ON DELETE SET NULL ON UPDATE CASCADE');
        $this->db->query('ALTER TABLE `kelompok_pkm` ADD CONSTRAINT `fk_kelompok_pembimbing` FOREIGN KEY (`idPembimbing`) REFERENCES `user`(`idUser`) ON UPDATE CASCADE');
        $this->db->query('ALTER TABLE `bimbingan` ADD CONSTRAINT `fk_bimbingan_kelompok` FOREIGN KEY (`idKelompok`) REFERENCES `kelompok_pkm`(`idKelompok`) ON DELETE CASCADE ON UPDATE CASCADE');
        $this->db->query('ALTER TABLE `proposal_pkm` ADD CONSTRAINT `fk_proposal_kelompok` FOREIGN KEY (`idKelompok`) REFERENCES `kelompok_pkm`(`idKelompok`) ON DELETE CASCADE ON UPDATE CASCADE');
        $this->db->query('ALTER TABLE `peninjauan_proposal` ADD CONSTRAINT `fk_peninjauan_proposal` FOREIGN KEY (`idProposal`) REFERENCES `proposal_pkm`(`idProposal`) ON DELETE CASCADE ON UPDATE CASCADE');
        $this->db->query('ALTER TABLE `peninjauan_proposal` ADD CONSTRAINT `fk_peninjauan_peninjau` FOREIGN KEY (`idPeninjau`) REFERENCES `user`(`idUser`) ON UPDATE CASCADE');
        $this->db->query('ALTER TABLE `informasi_lomba` ADD CONSTRAINT `fk_lomba_admin` FOREIGN KEY (`idAdmin`) REFERENCES `user`(`idUser`) ON UPDATE CASCADE');
        $this->db->query('ALTER TABLE `template_penilaian` ADD CONSTRAINT `fk_template_admin` FOREIGN KEY (`idAdmin`) REFERENCES `user`(`idUser`) ON UPDATE CASCADE');

        $this->db->enableForeignKeyChecks();
    }

    public function down()
    {
        $this->db->disableForeignKeyChecks();
        $this->forge->dropTable('template_penilaian', true);
        $this->forge->dropTable('informasi_lomba', true);
        $this->forge->dropTable('peninjauan_proposal', true);
        $this->forge->dropTable('proposal_pkm', true);
        $this->forge->dropTable('bimbingan', true);
        $this->forge->dropTable('kelompok_pkm', true);
        $this->forge->dropTable('user', true);
        $this->db->enableForeignKeyChecks();
    }
}
