<?php

namespace App\Database\Seeds;

use App\Models\PeninjauanProposalModel;
use CodeIgniter\Database\Seeder;

class SipkmSeeder extends Seeder
{
    public function run()
    {
        $this->db->disableForeignKeyChecks();

        foreach ([
            'template_penilaian',
            'informasi_lomba',
            'peninjauan_proposal',
            'proposal_pkm',
            'bimbingan',
            'kelompok_pkm',
            'user',
        ] as $tbl) {
            $this->db->table($tbl)->truncate();
        }

        $passwordHash = password_hash('Password123!', PASSWORD_BCRYPT);

        // 1. Data User (Semua 6 Role: NIP 6 digit untuk Pimpinan/Staf/Dosen, NIM 10 digit untuk Mahasiswa)
        $users = [
            [
                'idUser'         => 1,
                'idKelompok'     => null,
                'email'          => 'superadmin.dkka@budiluhur.ac.id',
                'password'       => $passwordHash,
                'namaLengkap'    => 'Dr. Hendra Wijaya',
                'role'           => 'SuperAdmin',
                'nim'            => null,
                'nip'            => '100001',
                'programStudi'   => 'DKKA',
                'kuotaBimbingan' => null,
                'statusAkun'     => 'Aktif',
            ],
            [
                'idUser'         => 2,
                'idKelompok'     => null,
                'email'          => 'admin.dkka@budiluhur.ac.id',
                'password'       => $passwordHash,
                'namaLengkap'    => 'Astri Rahmawati, S.Kom.',
                'role'           => 'Admin',
                'nim'            => null,
                'nip'            => '100002',
                'programStudi'   => 'DKKA',
                'kuotaBimbingan' => null,
                'statusAkun'     => 'Aktif',
            ],
            [
                'idUser'         => 3,
                'idKelompok'     => null,
                'email'          => 'devit.peninjau@budiluhur.ac.id',
                'password'       => $passwordHash,
                'namaLengkap'    => 'Devit Setiono, M.Kom.',
                'role'           => 'Dosen',
                'nim'            => null,
                'nip'            => '200101',
                'programStudi'   => null,
                'kuotaBimbingan' => null,
                'statusAkun'     => 'Aktif',
            ],
            [
                'idUser'         => 4,
                'idKelompok'     => null,
                'email'          => 'sari.peninjau@budiluhur.ac.id',
                'password'       => $passwordHash,
                'namaLengkap'    => 'Dr. Sari Wulandari, M.T.',
                'role'           => 'Dosen',
                'nim'            => null,
                'nip'            => '200102',
                'programStudi'   => null,
                'kuotaBimbingan' => null,
                'statusAkun'     => 'Aktif',
            ],
            [
                'idUser'         => 5,
                'idKelompok'     => null,
                'email'          => 'budi.pembimbing@budiluhur.ac.id',
                'password'       => $passwordHash,
                'namaLengkap'    => 'Budi Santoso, M.Kom.',
                'role'           => 'Pembimbing',
                'nim'            => null,
                'nip'            => '300201',
                'programStudi'   => null,
                'kuotaBimbingan' => 3,
                'statusAkun'     => 'Aktif',
            ],
            [
                'idUser'         => 6,
                'idKelompok'     => null,
                'email'          => 'rina.pembimbing@budiluhur.ac.id',
                'password'       => $passwordHash,
                'namaLengkap'    => 'Rina Kusuma, M.T.I.',
                'role'           => 'Pembimbing',
                'nim'            => null,
                'nip'            => '300202',
                'programStudi'   => null,
                'kuotaBimbingan' => 3,
                'statusAkun'     => 'Aktif',
            ],
            // Kelompok 1: Tim Innovate UBL (Sistem Informasi 23 + Teknik Informatika 24 + Ilmu Komunikasi 24)
            [
                'idUser'         => 7,
                'idKelompok'     => 1,
                'email'          => 'nabila.putri@student.budiluhur.ac.id',
                'password'       => $passwordHash,
                'namaLengkap'    => 'Nabila Putri Azzahra',
                'role'           => 'Ketua',
                'nim'            => '2312500101',
                'nip'            => null,
                'programStudi'   => 'Sistem Informasi',
                'kuotaBimbingan' => null,
                'statusAkun'     => 'Aktif',
            ],
            [
                'idUser'         => 8,
                'idKelompok'     => 1,
                'email'          => 'dimas.pratama@student.budiluhur.ac.id',
                'password'       => $passwordHash,
                'namaLengkap'    => 'Dimas Pratama',
                'role'           => 'Member',
                'nim'            => '2411500202',
                'nip'            => null,
                'programStudi'   => 'Teknik Informatika',
                'kuotaBimbingan' => null,
                'statusAkun'     => 'Aktif',
            ],
            [
                'idUser'         => 9,
                'idKelompok'     => 1,
                'email'          => 'citra.lestari@student.budiluhur.ac.id',
                'password'       => $passwordHash,
                'namaLengkap'    => 'Citra Lestari',
                'role'           => 'Member',
                'nim'            => '2471500303',
                'nip'            => null,
                'programStudi'   => 'S1 Ilmu Komunikasi',
                'kuotaBimbingan' => null,
                'statusAkun'     => 'Aktif',
            ],
            // 5 Mahasiswa Bebas Belum Berkelompok (idKelompok = NULL, role = Member -> UI label "Mahasiswa")
            [
                'idUser'         => 10,
                'idKelompok'     => null,
                'email'          => 'ahmad.fauzan@student.budiluhur.ac.id',
                'password'       => $passwordHash,
                'namaLengkap'    => 'Ahmad Fauzan',
                'role'           => 'Member',
                'nim'            => '2412500401',
                'nip'            => null,
                'programStudi'   => 'Sistem Informasi',
                'kuotaBimbingan' => null,
                'statusAkun'     => 'Aktif',
            ],
            [
                'idUser'         => 11,
                'idKelompok'     => null,
                'email'          => 'maya.anggraini@student.budiluhur.ac.id',
                'password'       => $passwordHash,
                'namaLengkap'    => 'Maya Anggraini',
                'role'           => 'Member',
                'nim'            => '2411500402',
                'nip'            => null,
                'programStudi'   => 'Teknik Informatika',
                'kuotaBimbingan' => null,
                'statusAkun'     => 'Aktif',
            ],
            [
                'idUser'         => 12,
                'idKelompok'     => null,
                'email'          => 'rafi.akbar@student.budiluhur.ac.id',
                'password'       => $passwordHash,
                'namaLengkap'    => 'Rafi Akbar',
                'role'           => 'Member',
                'nim'            => '2531500403',
                'nip'            => null,
                'programStudi'   => 'S1 Manajemen',
                'kuotaBimbingan' => null,
                'statusAkun'     => 'Aktif',
            ],
            [
                'idUser'         => 13,
                'idKelompok'     => null,
                'email'          => 'salsa.bella@student.budiluhur.ac.id',
                'password'       => $passwordHash,
                'namaLengkap'    => 'Salsa Bella Kartika',
                'role'           => 'Member',
                'nim'            => '2372500404',
                'nip'            => null,
                'programStudi'   => 'S1 Desain Komunikasi Visual',
                'kuotaBimbingan' => null,
                'statusAkun'     => 'Aktif',
            ],
            [
                'idUser'         => 14,
                'idKelompok'     => null,
                'email'          => 'kevin.darmawan@student.budiluhur.ac.id',
                'password'       => $passwordHash,
                'namaLengkap'    => 'Kevin Darmawan',
                'role'           => 'Member',
                'nim'            => '2412500405',
                'nip'            => null,
                'programStudi'   => 'Sistem Informasi',
                'kuotaBimbingan' => null,
                'statusAkun'     => 'Aktif',
            ],
        ];
        $this->db->table('user')->insertBatch($users);

        // 2. Kelompok PKM
        $this->db->table('kelompok_pkm')->insert([
            'idKelompok'   => 1,
            'idPembimbing' => 5,
            'namaKelompok' => 'Tim Innovate UBL',
            'tahunPeriode' => '2026',
        ]);

        // 3. Logbook Bimbingan
        $this->db->table('bimbingan')->insertBatch([
            [
                'idBimbingan'       => 1,
                'idKelompok'        => 1,
                'tglBimbingan'      => '2026-11-18',
                'topikBimbingan'    => 'Konsultasi Judul & Latar Belakang Bab 1 PKM-KC',
                'tautanDraftDocs'   => 'https://docs.google.com/document/d/1BxiMVs0XRA5nFMdKvBdBZjgmUUqptlbs74OgvE2upms/edit',
                'progresMahasiswa'  => 'Menyusun latar belakang masalah deteksi dini kualitas udara ruang kelas berbasis IoT dan merumuskan luaran prototipe.',
                'catatanPembimbing' => 'Latar belakang sudah tajam. Pertahankan sitasi jurnal 5 tahun terakhir dan rapikan skema blok sistem.',
                'statusBimbingan'   => 'Disetujui',
            ],
            [
                'idBimbingan'       => 2,
                'idKelompok'        => 1,
                'tglBimbingan'      => '2026-11-28',
                'topikBimbingan'    => 'Review Rancangan Anggaran Biaya (RAB) & Jadwal Kegiatan',
                'tautanDraftDocs'   => 'https://docs.google.com/document/d/1BxiMVs0XRA5nFMdKvBdBZjgmUUqptlbs74OgvE2upms/edit',
                'progresMahasiswa'  => 'Melengkapi tabel rekapitulasi RAB Belmawa Rp 8.500.000 serta dana pendamping perguruan tinggi Rp 1.500.000.',
                'catatanPembimbing' => null,
                'statusBimbingan'   => 'Menunggu Review',
            ],
        ]);

        // 4. Proposal PKM
        $this->db->table('proposal_pkm')->insert([
            'idProposal'       => 1,
            'idKelompok'       => 1,
            'judulProposal'    => 'Sistem Pemantauan Kualitas Udara Cerdas Berbasis IoT dan Edge Analytics untuk Ruang Kelas Sehat',
            'jenisPKM'         => 'PKM-KC',
            'tautanGoogleDocs' => 'https://docs.google.com/document/d/1BxiMVs0XRA5nFMdKvBdBZjgmUUqptlbs74OgvE2upms/edit',
            'tautanRevisiFinal'=> null,
            'statusProposal'   => 'Diunggah',
            'tglUnggah'        => '2026-12-01',
            'tglUnggahRevisi'  => null,
        ]);

        // 5. Informasi Lomba
        $this->db->table('informasi_lomba')->insertBatch([
            [
                'idLomba'           => 1,
                'idAdmin'           => 2,
                'judulLomba'        => 'Pekan Kreativitas Mahasiswa (PKM) Internal UBL 2027',
                'kategoriLomba'     => 'PKM & Karya Tulis',
                'deskripsiLomba'    => "Program seleksi internal Universitas Budi Luhur menuju PKM Nasional Belmawa Kemdiktisaintek.\n\nSyarat:\n- Mahasiswa aktif S1/D3 Universitas Budi Luhur (kelompok 3-5 orang minimal 2 prodi berbeda)\n- Maksimal 2 anggota berasal dari angkatan yang sama\n- Wajib memiliki akun SIPKM-DKKA & Dosen Pembimbing",
                'tautanPendaftaran' => null,
                'timelineMulai'     => '2026-12-01',
                'timelineSelesai'   => '2027-02-28',
                'posterBanner'      => 'assets/uploads/poster/poster-pkm-2026.jpg',
            ],
            [
                'idLomba'           => 2,
                'idAdmin'           => 2,
                'judulLomba'        => 'GEMASTIK XIX — Pagelaran Mahasiswa Nasional Bidang TIK',
                'kategoriLomba'     => 'Teknologi & IT',
                'deskripsiLomba'    => "Kompetisi nasional bidang Teknologi Informasi dan Komunikasi meliputi UI/UX, Cyber Security, Data Mining, dan Pengembangan Aplikasi.\n\nSyarat:\n- Tim terdiri dari 3 mahasiswa aktif perguruan tinggi terdaftar PDDIKTI\n- Mengunggah proposal & video demo inovasi",
                'tautanPendaftaran' => 'https://gemastik.kemdikbud.go.id/',
                'timelineMulai'     => '2026-12-05',
                'timelineSelesai'   => '2027-03-15',
                'posterBanner'      => 'assets/uploads/poster/poster-gemastik-2026.jpg',
            ],
            [
                'idLomba'           => 3,
                'idAdmin'           => 2,
                'judulLomba'        => 'KBMI — Kompetisi Bisnis Mahasiswa Indonesia 2027',
                'kategoriLomba'     => 'Kewirausahaan',
                'deskripsiLomba'    => "Ajang pendanaan wirausaha mahasiswa berorientasi inovasi produk digital, kreatif, dan pemberdayaan ekonomi.\n\nSyarat:\n- Usaha telah berjalan minimal 6 bulan\n- Terdiri atas 3-5 mahasiswa aktif lintas program studi",
                'tautanPendaftaran' => 'https://kesejahteraan.kemdikbud.go.id/kbmi',
                'timelineMulai'     => '2026-12-10',
                'timelineSelesai'   => '2027-04-01',
                'posterBanner'      => 'assets/uploads/poster/poster-kbmi-2026.jpg',
            ],
            [
                'idLomba'           => 4,
                'idAdmin'           => 2,
                'judulLomba'        => 'Lomba Poster & Desain UI Inovasi Berkelanjutan Nasional',
                'kategoriLomba'     => 'Desain & Multimedia',
                'deskripsiLomba'    => "Kompetisi desain komunikasi visual dan antarmuka aplikasi hijau bagi mahasiswa lintas fakultas.\n\nSyarat:\n- Karya orisinal belum pernah menjuarai lomba serupa\n- Format PDF/PNG resolusi tinggi & tautan prototipe Figma",
                'tautanPendaftaran' => 'https://dkka.budiluhur.ac.id/lomba-desain-2027',
                'timelineMulai'     => '2026-12-08',
                'timelineSelesai'   => '2027-02-10',
                'posterBanner'      => null,
            ],
        ]);

        // 6. Template Penilaian (1 Administrasi 29 Aspek + 10 Substansi PKM)
        $adminItems = [];
        foreach (PeninjauanProposalModel::ASPEK_ADMINISTRASI_DEFAULT as $no => $aspek) {
            $adminItems[] = ['no' => $no, 'aspek' => $aspek];
        }

        $templates = [
            [
                'idTemplate'    => 1,
                'idAdmin'       => 2,
                'jenisTemplate' => 'Administrasi',
                'jenisPKM'      => null,
                'isiTemplate'   => json_encode($adminItems, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'tahunBerlaku'  => '2026',
            ],
        ];

        $substansiMap = self::defaultSubstansiTemplates();
        $idTpl = 2;
        foreach ($substansiMap as $pkm => $items) {
            $templates[] = [
                'idTemplate'    => $idTpl++,
                'idAdmin'       => 2,
                'jenisTemplate' => 'Substansi',
                'jenisPKM'      => $pkm,
                'isiTemplate'   => json_encode($items, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'tahunBerlaku'  => '2026',
            ];
        }

        $this->db->table('template_penilaian')->insertBatch($templates);
        $this->db->enableForeignKeyChecks();
    }

    /**
     * Rubrik default 10 skema PKM (Total bobot = 100%).
     */
    public static function defaultSubstansiTemplates(): array
    {
        return [
            'PKM-PM' => [
                ['kriteria' => 'Perumusan Masalah', 'bobot' => 10],
                ['kriteria' => 'Ketepatan Solusi (fokus dan atraktif)', 'bobot' => 20],
                ['kriteria' => 'Ketepatan Masyarakat Mitra dan Kondisi Existing Mitra', 'bobot' => 15],
                ['kriteria' => 'Potensi Nilai Tambah untuk Mitra Program', 'bobot' => 25],
                ['kriteria' => 'Potensi Keberlanjutan Program', 'bobot' => 20],
                ['kriteria' => 'Penjadwalan Kegiatan dan Personalia (lengkap, jelas, waktu, dan personalianya sesuai)', 'bobot' => 5],
                ['kriteria' => 'Penyusunan Anggaran Biaya (lengkap, rinci, wajar, dan jelas peruntukannya)', 'bobot' => 5],
            ],
            'PKM-KC' => [
                ['kriteria' => 'Gagasan (orisinalitas, unik dan manfaat masa depan)', 'bobot' => 20],
                ['kriteria' => 'Kemutakhiran ipteks yang diadopsi', 'bobot' => 20],
                ['kriteria' => 'Kesesuaian Tahap Pelaksanaan', 'bobot' => 15],
                ['kriteria' => 'Kontribusi Produk Luaran Terhadap Perkembangan IPTEKS', 'bobot' => 25],
                ['kriteria' => 'Potensi Publikasi Artikel Ilmiah/KI', 'bobot' => 10],
                ['kriteria' => 'Penjadwalan Kegiatan dan Personalia (lengkap, jelas, waktu, dan personalianya sesuai)', 'bobot' => 5],
                ['kriteria' => 'Penyusunan Anggaran Biaya (lengkap, rinci, wajar, dan jelas peruntukannya)', 'bobot' => 5],
            ],
            'PKM-K' => [
                ['kriteria' => 'Gagasan Usaha (analisis peluang pasar, dukungan sumber data yang berkualitas)', 'bobot' => 15],
                ['kriteria' => 'Keunggulan Produk (berbasis iptek, unik, dan bermanfaat)', 'bobot' => 20],
                ['kriteria' => 'Rancangan Usaha', 'bobot' => 20],
                ['kriteria' => 'Potensi Pelaksanaan dan Perolehan Profit', 'bobot' => 20],
                ['kriteria' => 'Potensi Keberlanjutan Usaha', 'bobot' => 15],
                ['kriteria' => 'Penjadwalan Kegiatan dan Personalia (lengkap, jelas, waktu, dan personalianya sesuai)', 'bobot' => 5],
                ['kriteria' => 'Penyusunan Anggaran Biaya (lengkap, rinci, wajar, dan jelas peruntukannya)', 'bobot' => 5],
            ],
            'PKM-RE' => [
                ['kriteria' => 'Gagasan (orisinalitas, unik dan bermanfaat)', 'bobot' => 15],
                ['kriteria' => 'Perumusan Masalah (fokus dan atraktif)', 'bobot' => 10],
                ['kriteria' => 'Tinjauan Pustaka (state of the art)', 'bobot' => 10],
                ['kriteria' => 'Kesesuaian dan Kemutakhiran Metode Riset', 'bobot' => 15],
                ['kriteria' => 'Kontribusi Perkembangan Ilmu dan Teknologi', 'bobot' => 10],
                ['kriteria' => 'Sintesis Telaah Literatur, Potensi dan Prediksi Hasil Riset', 'bobot' => 20],
                ['kriteria' => 'Kemanfaatan', 'bobot' => 10],
                ['kriteria' => 'Penjadwalan Kegiatan dan Personalia (lengkap, jelas, waktu, dan personalianya sesuai)', 'bobot' => 5],
                ['kriteria' => 'Penyusunan Anggaran Biaya (lengkap, rinci, wajar, dan jelas peruntukannya)', 'bobot' => 5],
            ],
            'PKM-RSH' => [
                ['kriteria' => 'Gagasan (orisinalitas, unik dan bermanfaat)', 'bobot' => 15],
                ['kriteria' => 'Perumusan Masalah (fokus dan atraktif)', 'bobot' => 10],
                ['kriteria' => 'Tinjauan Pustaka (state of the art)', 'bobot' => 10],
                ['kriteria' => 'Kesesuaian dan Kemutakhiran Metode Riset', 'bobot' => 15],
                ['kriteria' => 'Kontribusi Perkembangan Ilmu dan Teknologi', 'bobot' => 10],
                ['kriteria' => 'Sintesis Telaah Literatur, Potensi dan Prediksi Hasil Riset', 'bobot' => 20],
                ['kriteria' => 'Kemanfaatan', 'bobot' => 10],
                ['kriteria' => 'Penjadwalan Kegiatan dan Personalia (lengkap, jelas, waktu, dan personalianya sesuai)', 'bobot' => 5],
                ['kriteria' => 'Penyusunan Anggaran Biaya (lengkap, rinci, wajar, dan jelas peruntukannya)', 'bobot' => 5],
            ],
            'PKM-PI' => [
                ['kriteria' => 'Identifikasi Permasalahan atau Kebutuhan Mitra', 'bobot' => 10],
                ['kriteria' => 'Ketepatan Solusi yang Ditawarkan', 'bobot' => 20],
                ['kriteria' => 'Ketepatan Mitra Program', 'bobot' => 15],
                ['kriteria' => 'Potensi Nilai Tambah untuk Mitra Program', 'bobot' => 25],
                ['kriteria' => 'Potensi Keberlanjutan Program', 'bobot' => 20],
                ['kriteria' => 'Penjadwalan Kegiatan dan Personalia (lengkap, jelas, waktu, dan personalianya sesuai)', 'bobot' => 5],
                ['kriteria' => 'Penyusunan Anggaran Biaya (lengkap, rinci, wajar, dan jelas peruntukannya)', 'bobot' => 5],
            ],
            'PKM-KI' => [
                ['kriteria' => 'Urgensi Permasalahan, Cakupan Pengguna', 'bobot' => 15],
                ['kriteria' => 'Kreativitas Gagasan Solusi (orisinalitas, problem based, specific, measurable)', 'bobot' => 25],
                ['kriteria' => 'Kesesuaian Tahap Pelaksanaan', 'bobot' => 15],
                ['kriteria' => 'Potensi Produk (dampak ekonomi nasional)', 'bobot' => 10],
                ['kriteria' => 'Ketepatan Iptek, Standar, Regulasi dan Metode yang Digunakan', 'bobot' => 25],
                ['kriteria' => 'Penjadwalan Kegiatan dan Personalia (lengkap, jelas, dan personalianya sesuai)', 'bobot' => 5],
                ['kriteria' => 'Penyusunan Anggaran Biaya (lengkap, rinci, wajar, dan jelas peruntukannya)', 'bobot' => 5],
            ],
            'PKM-VGK' => [
                ['kriteria' => 'Kreativitas Gagasan (ketepatan solusi, komprehensif, unik, originalitas, dan konstruktif)', 'bobot' => 20],
                ['kriteria' => 'Kreativitas Komunikasi pada Skenario Konten Video (informatif, kejelasan alur, unik, objektif, & originalitas)', 'bobot' => 20],
                ['kriteria' => 'Kesesuaian Tahap Pelaksanaan', 'bobot' => 15],
                ['kriteria' => 'Kontribusi Gagasan Terhadap Keprihatinan Bangsa/SDGs', 'bobot' => 15],
                ['kriteria' => 'Potensi Efektivitas Informasi Pada Skenario Video', 'bobot' => 15],
                ['kriteria' => 'Sumber Informasi', 'bobot' => 5],
                ['kriteria' => 'Penjadwalan Kegiatan dan Personalia (lengkap, jelas, waktu, dan personalianya sesuai)', 'bobot' => 5],
                ['kriteria' => 'Penyusunan Anggaran Biaya (lengkap, rinci, wajar, dan jelas peruntukannya)', 'bobot' => 5],
            ],
            'PKM-GFT' => [
                ['kriteria' => 'Format Makalah: Tata tulis, Bahasa Indonesia yang baik dan benar, serta kesesuaian format Panduan', 'bobot' => 10],
                ['kriteria' => 'Gagasan: Kreativitas gagasan (visioner/futuristik, unik, manfaat dan dampak sistemik), kelayakan realisasi', 'bobot' => 35],
                ['kriteria' => 'Tahapan solusi yang ditawarkan dan prediksi keberhasilan, pemanfaatan iptek, pihak terkait', 'bobot' => 30],
                ['kriteria' => 'Sumber informasi: Kesesuaian sumber informasi, akurasi, dan kemutakhiran sumber', 'bobot' => 15],
                ['kriteria' => 'Kesimpulan: Prediksi dampak terealisasikannya gagasan dan perbandingan hasil sebelumnya', 'bobot' => 10],
            ],
            'PKM-AI' => [
                ['kriteria' => 'JUDUL: Kesesuaian isi dan judul artikel', 'bobot' => 5],
                ['kriteria' => 'ABSTRAK/ABSTRACT: Latar belakang, Tujuan, Metode, Hasil, Kesimpulan, Kata Kunci', 'bobot' => 10],
                ['kriteria' => 'PENDAHULUAN: Persoalan yang mendasari pelaksanaan dan uraian dasar keilmuan mutakhir', 'bobot' => 15],
                ['kriteria' => 'METODE: Kesesuaian dengan persoalan yang diselesaikan serta pengembangan/penggunaan metode', 'bobot' => 25],
                ['kriteria' => 'HASIL DAN PEMBAHASAN: Kejelasan penampilan data, teknik pengolahan, ketajaman analisis/sintesis', 'bobot' => 30],
                ['kriteria' => 'KESIMPULAN: Tingkat ketercapaian hasil dengan tujuan', 'bobot' => 10],
                ['kriteria' => 'DAFTAR PUSTAKA: Sistem Harvard (nama, tahun), sesuai sitasi, kemutakhiran pustaka', 'bobot' => 5],
            ],
        ];
    }
}
