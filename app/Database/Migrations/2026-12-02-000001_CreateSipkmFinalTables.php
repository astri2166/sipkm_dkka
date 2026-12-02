<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSipkmFinalTables extends Migration
{
    public function up()
    {
        $this->db->disableForeignKeyChecks();

        // 1. Tabel: users (Single Table untuk 6 Role) — dibuat tanpa FK melingkar terlebih dahulu
        $this->forge->addField([
            'id_user' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'id_kelompok' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'username' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'unique'     => true,
            ],
            'email' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'unique'     => true,
            ],
            'password' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'nama_lengkap' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'role' => [
                'type'       => 'ENUM',
                'constraint' => ['SuperAdmin', 'Admin', 'Dosen', 'Pembimbing', 'Ketua', 'Member'],
                'default'    => 'Member',
            ],
            'nim' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'null'       => true,
                'unique'     => true,
            ],
            'nip' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
                'null'       => true,
                'unique'     => true,
            ],
            'program_studi' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ],
            'jabatan' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => true,
            ],
            'kuota_bimbingan' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => true,
                'default'    => 2,
            ],
            'status_akun' => [
                'type'       => 'ENUM',
                'constraint' => ['Aktif', 'Nonaktif'],
                'default'    => 'Aktif',
            ],
        ]);
        $this->forge->addKey('id_user', true);
        $this->forge->addKey('id_kelompok');
        $this->forge->addKey('role');
        $this->forge->createTable('users', true);

        // 2. Tabel: kelompok_pkm — dibuat tanpa FK melingkar terlebih dahulu
        $this->forge->addField([
            'id_kelompok' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'id_user' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'nama_kelompok' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'tahun_periode' => [
                'type'       => 'VARCHAR',
                'constraint' => 10,
            ],
            'nim_ketua' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
            ],
            'jumlah_anggota' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 1,
            ],
        ]);
        $this->forge->addKey('id_kelompok', true);
        $this->forge->addKey('id_user');
        $this->forge->createTable('kelompok_pkm', true);

        // Tambahkan Constraint Foreign Key Sirkular (users <-> kelompok_pkm) via ALTER TABLE
        $usersTable    = $this->db->prefixTable('users');
        $kelompokTable = $this->db->prefixTable('kelompok_pkm');

        $this->db->query(
            "ALTER TABLE `{$usersTable}`
             ADD CONSTRAINT `fk_users_kelompok`
             FOREIGN KEY (`id_kelompok`) REFERENCES `{$kelompokTable}` (`id_kelompok`)
             ON DELETE SET NULL ON UPDATE CASCADE"
        );

        $this->db->query(
            "ALTER TABLE `{$kelompokTable}`
             ADD CONSTRAINT `fk_kelompok_pembimbing`
             FOREIGN KEY (`id_user`) REFERENCES `{$usersTable}` (`id_user`)
             ON DELETE RESTRICT ON UPDATE CASCADE"
        );

        // 3. Tabel: proposal_pkm
        $this->forge->addField([
            'id_proposal' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'id_kelompok' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'unique'     => true,
            ],
            'judul_proposal' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'jenis_pkm' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
            ],
            'tautan_google_docs' => [
                'type' => 'TEXT',
            ],
            'tautan_proposal_revisi' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'tautan_revisi_final' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'status_proposal' => [
                'type'       => 'ENUM',
                'constraint' => ['Diunggah', 'Sedang Ditinjau', 'Perlu Revisi', 'Revisi Final Diunggah', 'Layak', 'Tidak Layak'],
                'default'    => 'Diunggah',
            ],
            'tgl_unggah' => [
                'type' => 'DATE',
            ],
            'tgl_unggah_revisi' => [
                'type' => 'DATE',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id_proposal', true);
        $this->forge->addForeignKey('id_kelompok', 'kelompok_pkm', 'id_kelompok', 'CASCADE', 'CASCADE', 'fk_proposal_kelompok');
        $this->forge->createTable('proposal_pkm', true);

        // 4. Tabel: peninjauan_proposal
        $this->forge->addField([
            'id_peninjauan' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'id_proposal' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'unique'     => true,
            ],
            'id_user' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'catatan_administrasi' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'catatan_substansi' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'status_penugasan' => [
                'type'       => 'ENUM',
                'constraint' => ['Belum Ditinjau', 'Selesai'],
                'default'    => 'Belum Ditinjau',
            ],
            'status_surat_revisi' => [
                'type'       => 'ENUM',
                'constraint' => ['Belum Ada', 'Tersedia', 'Menunggu TTD Pembimbing', 'Disetujui & Ber-TTD'],
                'default'    => 'Belum Ada',
            ],
            'ttd_pembimbing' => [
                'type' => 'LONGTEXT',
                'null' => true,
            ],
            'tgl_penugasan' => [
                'type' => 'DATE',
            ],
            'tgl_selesai_tinjau' => [
                'type' => 'DATE',
                'null' => true,
            ],
            'tgl_ttd_pembimbing' => [
                'type' => 'DATE',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id_peninjauan', true);
        $this->forge->addForeignKey('id_proposal', 'proposal_pkm', 'id_proposal', 'CASCADE', 'CASCADE', 'fk_peninjauan_proposal');
        $this->forge->addForeignKey('id_user', 'users', 'id_user', 'CASCADE', 'RESTRICT', 'fk_peninjauan_peninjau');
        $this->forge->createTable('peninjauan_proposal', true);

        // 5. Tabel: informasi_lomba
        $this->forge->addField([
            'id_lomba' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'id_user' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'judul_lomba' => [
                'type'       => 'VARCHAR',
                'constraint' => 200,
            ],
            'kategori_lomba' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'deskripsi_lomba' => [
                'type' => 'TEXT',
            ],
            'timeline_mulai' => [
                'type' => 'DATE',
            ],
            'timeline_selesai' => [
                'type' => 'DATE',
            ],
            'poster_banner' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
        ]);
        $this->forge->addKey('id_lomba', true);
        $this->forge->addForeignKey('id_user', 'users', 'id_user', 'CASCADE', 'RESTRICT', 'fk_lomba_admin');
        $this->forge->createTable('informasi_lomba', true);

        $this->db->enableForeignKeyChecks();
    }

    public function down()
    {
        $this->db->disableForeignKeyChecks();

        $this->forge->dropTable('informasi_lomba', true);
        $this->forge->dropTable('peninjauan_proposal', true);
        $this->forge->dropTable('proposal_pkm', true);
        $this->forge->dropTable('kelompok_pkm', true);
        $this->forge->dropTable('users', true);

        $this->db->enableForeignKeyChecks();
    }
}
