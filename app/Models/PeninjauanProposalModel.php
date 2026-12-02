<?php

namespace App\Models;

use CodeIgniter\Model;

class PeninjauanProposalModel extends Model
{
    protected $table            = 'peninjauan_proposal';
    protected $primaryKey       = 'id_peninjauan';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_proposal',
        'id_user',
        'catatan_administrasi',
        'catatan_substansi',
        'status_penugasan',
        'status_surat_revisi',
        'ttd_pembimbing',
        'tgl_penugasan',
        'tgl_selesai_tinjau',
        'tgl_ttd_pembimbing',
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;
    protected $useTimestamps          = false;

    protected $validationRules = [
        'id_proposal'         => 'required|is_natural_no_zero|is_unique[peninjauan_proposal.id_proposal,id_peninjauan,{id_peninjauan}]',
        'id_user'             => 'required|is_natural_no_zero',
        'status_penugasan'    => 'required|in_list[Belum Ditinjau,Selesai]',
        'status_surat_revisi' => 'required|in_list[Belum Ada,Tersedia,Menunggu TTD Pembimbing,Disetujui & Ber-TTD]',
        'tgl_penugasan'       => 'required|valid_date[Y-m-d]',
        'tgl_selesai_tinjau'  => 'permit_empty|valid_date[Y-m-d]',
        'tgl_ttd_pembimbing'  => 'permit_empty|valid_date[Y-m-d]',
    ];

    /**
     * Daftar 29 Aspek Penilaian Administrasi Proposal PKM Universitas Budi Luhur.
     */
    public const ASPEK_ADMINISTRASI = [
        1  => 'Kesalahan Ketidaksesuaian Isi Proposal Dengan Bidang Yang Diusulkan',
        2  => 'Kesalahan Judul (Akronim, Singkatan Tidak Baku, Atau Lebih Dari 20 Kata Pada Proposal)',
        3  => 'Kesalahan Sampul (Terdapat Halaman Sampul/Cover)',
        4  => 'Kesalahan Pengesahan (Terdapat Halaman Pengesahan)',
        5  => 'Kesalahan Ukuran Kertas (Bukan A4)',
        6  => 'Kesalahan Format Paragraph (Tidak Satu Kolom)',
        7  => 'Kesalahan Font (Tidak Times New Roman, Ukuran 12)',
        8  => 'Kesalahan Margin (Kiri Tidak 4 Cm, Atas, Kanan, Bawah Tidak 3 Cm)',
        9  => 'Kesalahan Perataan Teks (Teks Paragraph Tidak Rata Kanan-Kiri)',
        10 => 'Kesalahan Spasi (Spasi Teks Paragraph Tidak Multiple 1,15)',
        11 => 'Kesalahan Abstrak',
        12 => 'Terdapat Ringkasan',
        13 => 'Kesalahan Sistematika Penulisan PKM',
        14 => 'Kesalahan Nomor Halaman',
        15 => 'Kesalahan Letak Nomor Halaman',
        16 => 'Kesalahan Ketidaksesuaian Luaran Wajib (Tidak Harus Urut) Di Profil Atau Di Proposal',
        17 => 'Kesalahan Format Rekapitulasi Rencana Anggaran Biaya',
        18 => 'Kesalahan Nominal Pengajuan Anggaran Ke BELMAWA (Tidak 6-10 Juta)',
        19 => 'Kesalahan Nominal Dana Pendamping Perguruan Tinggi (Tidak Ada Atau Lebih Dari 2 Juta)',
        20 => 'Kesalahan Nominal Dana Pendamping Institusi Lain (Lebih Dari 1 Juta)',
        21 => 'Kesalahan Format Jadwal Kegiatan (Tidak Sesuai Lampiran 1 Buku Panduan)',
        22 => 'Kesalahan Waktu Pelaksanaan (Tidak 3-4 Bulan)',
        23 => 'Kesalahan Jumlah Halaman Inti (Bab 1. Pendahuluan Sd Daftar Pustaka) (Lebih Dari 10 Halaman)',
        24 => 'Kesalahan Daftar Pustaka (Tidak Harvard Style, Urut Abjad, Dan Menguraikan Nama Penulis)',
        25 => 'Kesalahan Ketidaksesuaian Dokumen Dan Lampiran',
        26 => 'Kesalahan Ketidaksesuaian Kriteria Keilmuan Bidang PKM Atau Jumlah Anggota Tidak Sesuai',
        27 => 'Kesalahan Tanggal, Bulan, Tahun (Tidak Di Dalam Tanggal Masa Pengajuan Proposal PKM)',
        28 => 'Kesalahan Tanda Tangan (Pengusul/Pendamping/Mitra) Cropping Lokal',
        29 => 'Kesalahan Surat Pernyataan Ketua Tim Pengusul',
    ];

    /**
     * Format hasil checklist 29 aspek administrasi menjadi teks terstruktur untuk disimpan & dicetak.
     */
    public static function formatCatatanAdministrasi(
        array $meta,
        array $checks,
        array $notes,
        string $catatanTambahan,
        bool $semuaSesuai = false
    ): string {
        $bidangIlmu = trim((string) ($meta['bidang_ilmu'] ?? '-'));
        $reviewer   = trim((string) ($meta['reviewer'] ?? '-'));
        $tanggal    = trim((string) ($meta['tanggal'] ?? date('d M Y')));

        $lines = [
            'FORMULIR PENILAIAN ADMINISTRASI PROPOSAL PKM — UNIVERSITAS BUDI LUHUR',
            'Bidang Ilmu: ' . ($bidangIlmu !== '' ? $bidangIlmu : '-') . ' | Reviewer: ' . $reviewer . ' | Tanggal: ' . $tanggal,
            '',
        ];

        $checkedItems = [];
        foreach (self::ASPEK_ADMINISTRASI as $no => $label) {
            if (! empty($checks[$no])) {
                $noteText = trim((string) ($notes[$no] ?? ''));
                $line     = "[✓] {$no}. {$label}";
                if ($noteText !== '') {
                    $line .= " | Catatan: {$noteText}";
                }
                $checkedItems[] = $line;
            }
        }

        if (! empty($checkedItems) && ! $semuaSesuai) {
            $lines[] = 'Temuan Kesalahan Administrasi (' . count($checkedItems) . ' aspek):';
            foreach ($checkedItems as $ci) {
                $lines[] = $ci;
            }
        } else {
            $lines[] = 'Temuan Kesalahan Administrasi: Tidak ada kesalahan administrasi (29 aspek sesuai).';
        }

        $extra = trim($catatanTambahan);
        if ($extra !== '') {
            $lines[] = '';
            $lines[] = 'Catatan Tambahan:';
            $lines[] = $extra;
        }

        return implode("\n", $lines);
    }

    /**
     * Parse teks catatan_administrasi terstruktur kembali menjadi state checklist 29 aspek.
     *
     * @return array{bidang_ilmu: string, semua_sesuai: bool, checked: array<int, bool>, notes: array<int, string>, catatan_tambahan: string, is_structured: bool}
     */
    public static function parseCatatanAdministrasi(?string $raw): array
    {
        $result = [
            'bidang_ilmu'      => '',
            'semua_sesuai'     => false,
            'checked'          => [],
            'notes'            => [],
            'catatan_tambahan' => '',
            'is_structured'    => false,
        ];

        $text = trim((string) $raw);
        if ($text === '') {
            return $result;
        }

        if (! str_contains($text, 'FORMULIR PENILAIAN ADMINISTRASI PROPOSAL PKM')) {
            $result['catatan_tambahan'] = $text;
            return $result;
        }

        $result['is_structured'] = true;

        if (preg_match('/^Bidang Ilmu:\s*(.*?)\s*\|\s*Reviewer:/m', $text, $m)) {
            $bi = trim($m[1]);
            $result['bidang_ilmu'] = ($bi === '-') ? '' : $bi;
        }

        if (str_contains($text, 'Tidak ada kesalahan administrasi (29 aspek sesuai).')) {
            $result['semua_sesuai'] = true;
        }

        if (preg_match_all('/^\[✓\]\s*(\d+)\.\s*[^\r\n|]+(?:\s*\|\s*Catatan:\s*(.*))?$/mu', $text, $matches, PREG_SET_ORDER)) {
            foreach ($matches as $m) {
                $no = (int) $m[1];
                $result['checked'][$no] = true;
                $result['notes'][$no]   = isset($m[2]) ? trim($m[2]) : '';
            }
        }

        if (preg_match('/Catatan Tambahan:\R([\s\S]+)$/u', $text, $tm)) {
            $result['catatan_tambahan'] = trim($tm[1]);
        }

        return $result;
    }

    /**
     * Cari data peninjauan berdasarkan id_proposal
     */
    public function findByProposalId(int $idProposal): ?array
    {
        return $this->where('id_proposal', $idProposal)->first();
    }

    /**
     * Daftar penugasan proposal yang di-plotting ke Dosen Peninjau tertentu (peninjauan_proposal.id_user)
     */
    public function getTugasByDosenPeninjau(int $idDosen): array
    {
        return $this->select('peninjauan_proposal.*,
                              proposal_pkm.judul_proposal,
                              proposal_pkm.jenis_pkm,
                              proposal_pkm.tautan_google_docs,
                              proposal_pkm.status_proposal,
                              proposal_pkm.tgl_unggah,
                              kelompok_pkm.nama_kelompok,
                              kelompok_pkm.nim_ketua,
                              kelompok_pkm.tahun_periode,
                              ketua.nama_lengkap AS nama_ketua')
                    ->join('proposal_pkm', 'proposal_pkm.id_proposal = peninjauan_proposal.id_proposal')
                    ->join('kelompok_pkm', 'kelompok_pkm.id_kelompok = proposal_pkm.id_kelompok')
                    ->join('users AS ketua', 'ketua.nim = kelompok_pkm.nim_ketua', 'left')
                    ->where('peninjauan_proposal.id_user', $idDosen)
                    ->orderBy("CASE WHEN peninjauan_proposal.status_penugasan = 'Belum Ditinjau' THEN 0 ELSE 1 END", 'ASC', false)
                    ->orderBy('peninjauan_proposal.id_peninjauan', 'DESC')
                    ->findAll();
    }

    /**
     * Detail 1 peninjauan lengkap (untuk Dosen Peninjau maupun cetak/detail Surat Revisi)
     */
    public function getDetailPeninjauan(int $idPeninjauan): ?array
    {
        return $this->select('peninjauan_proposal.*,
                              proposal_pkm.id_kelompok,
                              proposal_pkm.judul_proposal,
                              proposal_pkm.jenis_pkm,
                              proposal_pkm.tautan_google_docs,
                              proposal_pkm.tautan_revisi_final,
                              proposal_pkm.status_proposal,
                              proposal_pkm.tgl_unggah,
                              kelompok_pkm.nama_kelompok,
                              kelompok_pkm.nim_ketua,
                              kelompok_pkm.tahun_periode,
                              kelompok_pkm.id_user AS id_pembimbing,
                              ketua.nama_lengkap AS nama_ketua,
                              ketua.program_studi AS prodi_ketua,
                              peninjau.nama_lengkap AS nama_peninjau,
                              peninjau.nip AS nip_peninjau,
                              pembimbing.nama_lengkap AS nama_pembimbing,
                              pembimbing.nip AS nip_pembimbing')
                    ->join('proposal_pkm', 'proposal_pkm.id_proposal = peninjauan_proposal.id_proposal')
                    ->join('kelompok_pkm', 'kelompok_pkm.id_kelompok = proposal_pkm.id_kelompok')
                    ->join('users AS ketua', 'ketua.nim = kelompok_pkm.nim_ketua', 'left')
                    ->join('users AS peninjau', "peninjau.id_user = peninjauan_proposal.id_user AND peninjau.role = 'Dosen'", 'left')
                    ->join('users AS pembimbing', 'pembimbing.id_user = kelompok_pkm.id_user', 'left')
                    ->where('peninjauan_proposal.id_peninjauan', $idPeninjauan)
                    ->first();
    }

    /**
     * Daftar kelompok bimbingan & status pengesahan surat revisi milik Dosen Pembimbing (kelompok_pkm.id_user)
     */
    public function getDaftarBimbinganByPembimbing(int $idPembimbing): array
    {
        return \Config\Database::connect()->table('kelompok_pkm')
            ->select('kelompok_pkm.*,
                      ketua.nama_lengkap AS nama_ketua,
                      ketua.program_studi AS prodi_ketua,
                      proposal_pkm.id_proposal,
                      proposal_pkm.judul_proposal,
                      proposal_pkm.jenis_pkm,
                      proposal_pkm.tautan_google_docs,
                      proposal_pkm.tautan_revisi_final,
                      proposal_pkm.status_proposal,
                      proposal_pkm.tgl_unggah,
                      peninjauan_proposal.id_peninjauan,
                      peninjauan_proposal.catatan_administrasi,
                      peninjauan_proposal.catatan_substansi,
                      peninjauan_proposal.status_penugasan,
                      peninjauan_proposal.status_surat_revisi,
                      peninjauan_proposal.ttd_pembimbing,
                      peninjauan_proposal.tgl_selesai_tinjau,
                      peninjauan_proposal.tgl_ttd_pembimbing,
                      peninjau.nama_lengkap AS nama_peninjau,
                      peninjau.nip AS nip_peninjau')
            ->join('users AS ketua', 'ketua.nim = kelompok_pkm.nim_ketua', 'left')
            ->join('proposal_pkm', 'proposal_pkm.id_kelompok = kelompok_pkm.id_kelompok', 'left')
            ->join('peninjauan_proposal', 'peninjauan_proposal.id_proposal = proposal_pkm.id_proposal', 'left')
            ->join('users AS peninjau', "peninjau.id_user = peninjauan_proposal.id_user AND peninjau.role = 'Dosen'", 'left')
            ->where('kelompok_pkm.id_user', $idPembimbing)
            ->orderBy("CASE WHEN peninjauan_proposal.status_surat_revisi = 'Menunggu TTD Pembimbing' THEN 0 WHEN peninjauan_proposal.status_surat_revisi = 'Tersedia' THEN 1 ELSE 2 END", 'ASC', false)
            ->orderBy('kelompok_pkm.id_kelompok', 'DESC')
            ->get()
            ->getResultArray();
    }

    /**
     * Detail Surat Revisi untuk Dosen Pembimbing dengan verifikasi kepemilikan bimbingan (kelompok_pkm.id_user)
     */
    public function getDetailSuratRevisiForPembimbing(int $idPeninjauan, int $idPembimbing): ?array
    {
        return $this->select('peninjauan_proposal.*,
                              proposal_pkm.id_kelompok,
                              proposal_pkm.judul_proposal,
                              proposal_pkm.jenis_pkm,
                              proposal_pkm.tautan_google_docs,
                              proposal_pkm.tautan_revisi_final,
                              proposal_pkm.status_proposal,
                              kelompok_pkm.nama_kelompok,
                              kelompok_pkm.nim_ketua,
                              kelompok_pkm.tahun_periode,
                              kelompok_pkm.id_user AS id_pembimbing,
                              ketua.nama_lengkap AS nama_ketua,
                              ketua.program_studi AS prodi_ketua,
                              peninjau.nama_lengkap AS nama_peninjau,
                              peninjau.nip AS nip_peninjau,
                              pembimbing.nama_lengkap AS nama_pembimbing,
                              pembimbing.nip AS nip_pembimbing')
                    ->join('proposal_pkm', 'proposal_pkm.id_proposal = peninjauan_proposal.id_proposal')
                    ->join('kelompok_pkm', 'kelompok_pkm.id_kelompok = proposal_pkm.id_kelompok')
                    ->join('users AS ketua', 'ketua.nim = kelompok_pkm.nim_ketua', 'left')
                    ->join('users AS peninjau', "peninjau.id_user = peninjauan_proposal.id_user AND peninjau.role = 'Dosen'", 'left')
                    ->join('users AS pembimbing', 'pembimbing.id_user = kelompok_pkm.id_user', 'left')
                    ->where('peninjauan_proposal.id_peninjauan', $idPeninjauan)
                    ->where('kelompok_pkm.id_user', $idPembimbing)
                    ->first();
    }
}
