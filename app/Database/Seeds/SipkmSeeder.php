<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SipkmSeeder extends Seeder
{
    public function run()
    {
        $this->db->disableForeignKeyChecks();

        // Bersihkan tabel dalam urutan yang aman sebelum mengisi ulang data awal
        $this->db->table('informasi_lomba')->truncate();
        $this->db->table('peninjauan_proposal')->truncate();
        $this->db->table('proposal_pkm')->truncate();
        $this->db->table('kelompok_pkm')->truncate();
        $this->db->table('users')->truncate();

        $passwordHash = password_hash('password123', PASSWORD_BCRYPT);

        // 1. Data Pengguna Lengkap (Semua 6 Role)
        $users = [
            // 1 SuperAdmin
            [
                'id_user'         => 1,
                'id_kelompok'     => null,
                'username'        => 'superadmin',
                'email'           => 'superadmin.dkka@budiluhur.ac.id',
                'password'        => $passwordHash,
                'nama_lengkap'    => 'Budi Santoso, M.Kom.',
                'role'            => 'SuperAdmin',
                'nim'             => null,
                'nip'             => '198801012015011001',
                'program_studi'   => null,
                'jabatan'         => 'Super Admin DKKA',
                'kuota_bimbingan' => null,
                'status_akun'     => 'Aktif',
            ],
            // 1 Admin DKKA
            [
                'id_user'         => 2,
                'id_kelompok'     => null,
                'username'        => 'admindkka',
                'email'           => 'admin.dkka@budiluhur.ac.id',
                'password'        => $passwordHash,
                'nama_lengkap'    => 'Rina Kartika, S.E.',
                'role'            => 'Admin',
                'nim'             => null,
                'nip'             => '199205142018032002',
                'program_studi'   => null,
                'jabatan'         => 'Admin DKKA',
                'kuota_bimbingan' => null,
                'status_akun'     => 'Aktif',
            ],
            // 2 Dosen Peninjau (role = Dosen)
            [
                'id_user'         => 3,
                'id_kelompok'     => null,
                'username'        => 'dosen1',
                'email'           => 'ahmad.fauzi@budiluhur.ac.id',
                'password'        => $passwordHash,
                'nama_lengkap'    => 'Dr. Ahmad Fauzi, M.T.',
                'role'            => 'Dosen',
                'nim'             => null,
                'nip'             => '0315088501',
                'program_studi'   => null,
                'jabatan'         => null,
                'kuota_bimbingan' => null,
                'status_akun'     => 'Aktif',
            ],
            [
                'id_user'         => 4,
                'id_kelompok'     => null,
                'username'        => 'dosen2',
                'email'           => 'siti.rahmawati@budiluhur.ac.id',
                'password'        => $passwordHash,
                'nama_lengkap'    => 'Siti Rahmawati, S.Kom., M.Cs.',
                'role'            => 'Dosen',
                'nim'             => null,
                'nip'             => '0322118902',
                'program_studi'   => null,
                'jabatan'         => null,
                'kuota_bimbingan' => null,
                'status_akun'     => 'Aktif',
            ],
            // 2 Dosen Pembimbing (role = Pembimbing, kuota_bimbingan = 2)
            [
                'id_user'         => 5,
                'id_kelompok'     => null,
                'username'        => 'pembimbing1',
                'email'           => 'hendra.wijaya@budiluhur.ac.id',
                'password'        => $passwordHash,
                'nama_lengkap'    => 'Dr. Hendra Wijaya, S.Kom., M.T.I.',
                'role'            => 'Pembimbing',
                'nim'             => null,
                'nip'             => '0310048201',
                'program_studi'   => null,
                'jabatan'         => null,
                'kuota_bimbingan' => 2,
                'status_akun'     => 'Aktif',
            ],
            [
                'id_user'         => 6,
                'id_kelompok'     => null,
                'username'        => 'pembimbing2',
                'email'           => 'lestari.handayani@budiluhur.ac.id',
                'password'        => $passwordHash,
                'nama_lengkap'    => 'Dr. Lestari Handayani, M.M.',
                'role'            => 'Pembimbing',
                'nim'             => null,
                'nip'             => '0318078603',
                'program_studi'   => null,
                'jabatan'         => null,
                'kuota_bimbingan' => 2,
                'status_akun'     => 'Aktif',
            ],
            // 1 Mahasiswa Ketua Kelompok Contoh (Kelompok 1)
            [
                'id_user'         => 7,
                'id_kelompok'     => null,
                'username'        => 'ketua1',
                'email'           => '2412501001@student.budiluhur.ac.id',
                'password'        => $passwordHash,
                'nama_lengkap'    => 'Rizky Pratama',
                'role'            => 'Ketua',
                'nim'             => '2412501001',
                'nip'             => null,
                'program_studi'   => 'Sistem Informasi',
                'jabatan'         => null,
                'kuota_bimbingan' => null,
                'status_akun'     => 'Aktif',
            ],
            // 4 Mahasiswa Member Siap Bentuk Kelompok (id_kelompok = NULL)
            [
                'id_user'         => 8,
                'id_kelompok'     => null,
                'username'        => 'mhs1',
                'email'           => '2412501002@student.budiluhur.ac.id',
                'password'        => $passwordHash,
                'nama_lengkap'    => 'Nadia Putri',
                'role'            => 'Member',
                'nim'             => '2412501002',
                'nip'             => null,
                'program_studi'   => 'Teknik Informatika',
                'jabatan'         => null,
                'kuota_bimbingan' => null,
                'status_akun'     => 'Aktif',
            ],
            [
                'id_user'         => 9,
                'id_kelompok'     => null,
                'username'        => 'mhs2',
                'email'           => '2412501003@student.budiluhur.ac.id',
                'password'        => $passwordHash,
                'nama_lengkap'    => 'Dimas Aditya Saputra',
                'role'            => 'Member',
                'nim'             => '2412501003',
                'nip'             => null,
                'program_studi'   => 'Sistem Komputer',
                'jabatan'         => null,
                'kuota_bimbingan' => null,
                'status_akun'     => 'Aktif',
            ],
            [
                'id_user'         => 10,
                'id_kelompok'     => null,
                'username'        => 'mhs3',
                'email'           => '2412501004@student.budiluhur.ac.id',
                'password'        => $passwordHash,
                'nama_lengkap'    => 'Aulia Rahma',
                'role'            => 'Member',
                'nim'             => '2412501004',
                'nip'             => null,
                'program_studi'   => 'Manajemen',
                'jabatan'         => null,
                'kuota_bimbingan' => null,
                'status_akun'     => 'Aktif',
            ],
            [
                'id_user'         => 11,
                'id_kelompok'     => null,
                'username'        => 'mhs4',
                'email'           => '2412501005@student.budiluhur.ac.id',
                'password'        => $passwordHash,
                'nama_lengkap'    => 'Fajar Nugroho',
                'role'            => 'Member',
                'nim'             => '2412501005',
                'nip'             => null,
                'program_studi'   => 'Ilmu Komunikasi',
                'jabatan'         => null,
                'kuota_bimbingan' => null,
                'status_akun'     => 'Aktif',
            ],
        ];

        $this->db->table('users')->insertBatch($users);

        // 2. 1 Contoh Kelompok Awal (dibimbing pembimbing1 / id_user = 5)
        $this->db->table('kelompok_pkm')->insert([
            'id_kelompok'    => 1,
            'id_user'        => 5,
            'nama_kelompok'  => 'Tim Inovasi Smart Campus UBL',
            'tahun_periode'  => '2026',
            'nim_ketua'      => '2412501001',
            'jumlah_anggota' => 1,
        ]);

        // Tautkan Ketua (id_user = 7) ke Kelompok 1
        $this->db->table('users')
            ->where('id_user', 7)
            ->update(['id_kelompok' => 1]);

        // 3. 3 Contoh Informasi Lomba (diunggah Admin DKKA / id_user = 2)
        $lomba = [
            [
                'id_lomba'         => 1,
                'id_user'          => 2,
                'judul_lomba'      => 'Program Kreativitas Mahasiswa (PKM) Internal UBL 2026',
                'kategori_lomba'   => 'PKM & Karya Ilmiah',
                'deskripsi_lomba'  => 'Seleksi pendanaan dan pembinaan proposal PKM 10 bidang tingkat Universitas Budi Luhur menuju PIMNAS 2026. Wajib membentuk kelompok 3-5 mahasiswa dengan 1 Dosen Pembimbing.',
                'timeline_mulai'   => '2026-11-01',
                'timeline_selesai' => '2026-12-30',
                'poster_banner'    => null,
            ],
            [
                'id_lomba'         => 2,
                'id_user'          => 2,
                'judul_lomba'      => 'GEMASTIK XIX — Divisi Pengembangan Perangkat Lunak',
                'kategori_lomba'   => 'Teknologi & IT',
                'deskripsi_lomba'  => 'Pagelaran Mahasiswa Nasional Bidang Teknologi Informasi dan Komunikasi. Daftarkan tim terbaikmu melalui DKKA Universitas Budi Luhur.',
                'timeline_mulai'   => '2026-11-15',
                'timeline_selesai' => '2027-01-15',
                'poster_banner'    => null,
            ],
            [
                'id_lomba'         => 3,
                'id_user'          => 2,
                'judul_lomba'      => 'Kompetisi Bisnis Mahasiswa Indonesia (KBMI) 2026',
                'kategori_lomba'   => 'Kewirausahaan',
                'deskripsi_lomba'  => 'Ajang hibah modal usaha dan pendampingan bisnis bagi mahasiswa aktif Universitas Budi Luhur yang memiliki rintisan usaha inovatif.',
                'timeline_mulai'   => '2026-11-20',
                'timeline_selesai' => '2027-01-25',
                'poster_banner'    => null,
            ],
        ];

        $this->db->table('informasi_lomba')->insertBatch($lomba);

        $this->db->enableForeignKeyChecks();
    }
}
