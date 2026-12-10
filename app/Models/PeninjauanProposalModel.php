<?php

namespace App\Models;

use CodeIgniter\Model;

class PeninjauanProposalModel extends Model
{
    protected $table            = 'peninjauan_proposal';
    protected $primaryKey       = 'idPeninjauan';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'idProposal',
        'idPeninjau',
        'catatanAdministrasi',
        'catatanSubstansi',
        'statusSuratRevisi',
        'catatanPenolakanPembimbing',
        'ttdPeninjau',
        'ttdPembimbing',
        'tglTtdPembimbing',
        'statusPenugasan',
        'tglPenugasan',
        'tglSelesaiTinjau',
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;
    protected $useTimestamps          = false;

    protected $validationRules = [
        'idProposal'        => 'required|is_natural_no_zero|is_unique[peninjauan_proposal.idProposal,idPeninjauan,{idPeninjauan}]',
        'idPeninjau'        => 'required|is_natural_no_zero',
        'statusSuratRevisi' => 'required|in_list[Belum Terbit,Terkirim ke Mahasiswa,Diajukan ke Pembimbing,Ditolak Pembimbing,Disetujui & Ber-TTD]',
        'statusPenugasan'   => 'required|in_list[Belum Ditinjau,Selesai]',
        'tglPenugasan'      => 'required|valid_date[Y-m-d]',
        'tglSelesaiTinjau'  => 'permit_empty|valid_date[Y-m-d]',
        'tglTtdPembimbing'  => 'permit_empty|valid_date[Y-m-d]',
    ];

    public const SKOR_SUBSTANSI = [
        1 => 'Buruk',
        2 => 'Sangat Kurang',
        3 => 'Kurang',
        5 => 'Cukup',
        6 => 'Baik',
        7 => 'Sangat Baik',
    ];

    /**
     * Daftar 29 Aspek Penilaian Administrasi Proposal PKM Universitas Budi Luhur (Fallback Default).
     */
    public const ASPEK_ADMINISTRASI_DEFAULT = [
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
     * Format hasil checklist Administrasi menjadi JSON/teks terstruktur yang mudah diparse & dicetak.
     *
     * @param array<int, array{no: int, aspek: string}> $aspekList
     */
    public static function formatCatatanAdministrasi(
        array $meta,
        array $checks,
        array $notes,
        string $catatanTambahan,
        bool $semuaSesuai = false,
        ?array $aspekList = null
    ): string {
        $bidangIlmu = trim((string) ($meta['bidang_ilmu'] ?? '-'));
        $reviewer   = trim((string) ($meta['reviewer'] ?? '-'));
        $tanggal    = trim((string) ($meta['tanggal'] ?? date('d M Y')));

        $aspekMap = [];
        if ($aspekList !== null && ! empty($aspekList)) {
            foreach ($aspekList as $row) {
                $no = (int) ($row['no'] ?? 0);
                if ($no > 0) {
                    $aspekMap[$no] = (string) ($row['aspek'] ?? '');
                }
            }
        }
        if (empty($aspekMap)) {
            $aspekMap = self::ASPEK_ADMINISTRASI_DEFAULT;
        }

        $lines = [
            'FORMULIR PENILAIAN ADMINISTRASI PROPOSAL PKM — UNIVERSITAS BUDI LUHUR',
            'Bidang Ilmu: ' . ($bidangIlmu !== '' ? $bidangIlmu : '-') . ' | Reviewer: ' . $reviewer . ' | Tanggal: ' . $tanggal,
            '',
        ];

        $checkedItems = [];
        foreach ($aspekMap as $no => $label) {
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
            $lines[] = 'Temuan Kesalahan Administrasi: Tidak ada kesalahan administrasi (' . count($aspekMap) . ' aspek sesuai).';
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
     * Parse teks catatanAdministrasi kembali menjadi state terstruktur.
     */
    public static function parseCatatanAdministrasi(?string $raw): array
    {
        $result = [
            'bidang_ilmu'      => '',
            'reviewer'         => '',
            'tanggal'          => '',
            'semua_sesuai'     => false,
            'checked'          => [],
            'items'            => [],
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

        if (preg_match('/^Bidang Ilmu:\s*(.*?)\s*\|\s*Reviewer:\s*(.*?)\s*\|\s*Tanggal:\s*(.*)$/mu', $text, $m)) {
            $bi = trim($m[1]);
            $result['bidang_ilmu'] = ($bi === '-') ? '' : $bi;
            $result['reviewer']    = trim($m[2]);
            $result['tanggal']     = trim($m[3]);
        }

        if (str_contains($text, 'Tidak ada kesalahan administrasi')) {
            $result['semua_sesuai'] = true;
        }

        if (preg_match_all('/^\[✓\]\s*(\d+)\.\s*([^\r\n|]+?)(?:\s*\|\s*Catatan:\s*(.*))?$/mu', $text, $matches, PREG_SET_ORDER)) {
            foreach ($matches as $m) {
                $no    = (int) $m[1];
                $label = trim($m[2]);
                $note  = isset($m[3]) ? trim($m[3]) : '';
                $result['checked'][$no] = true;
                $result['notes'][$no]   = $note;
                $result['items'][]      = [
                    'no'    => $no,
                    'aspek' => $label,
                    'note'  => $note,
                ];
            }
        }

        if (preg_match('/Catatan Tambahan:\R([\s\S]+)$/u', $text, $tm)) {
            $result['catatan_tambahan'] = trim($tm[1]);
        }

        return $result;
    }

    /**
     * Format hasil penilaian Substansi berdasarkan rubrik dinamis dari TemplatePenilaianModel.
     *
     * @param array<int, array{key: string, no: string, group?: ?string, kriteria: string, bobot: int}> $rubrik
     */
    public static function formatCatatanSubstansi(
        string $jenisPKM,
        array $meta,
        array $scores,
        array $notes,
        string $komentar,
        array $rubrik
    ): string {
        $skema    = strtoupper(trim($jenisPKM));
        $reviewer = trim((string) ($meta['reviewer'] ?? '-'));
        $tanggal  = trim((string) ($meta['tanggal'] ?? date('d M Y')));

        $totalNilai  = 0;
        $detailLines = [];

        foreach ($rubrik as $item) {
            $key     = (string) ($item['key'] ?? '');
            $bobot   = (int) ($item['bobot'] ?? 0);
            $skorRaw = $scores[$key] ?? ($scores[(string) ($item['no'] ?? $key)] ?? null);
            $skor    = is_numeric($skorRaw) ? (int) $skorRaw : 0;

            if (! array_key_exists($skor, self::SKOR_SUBSTANSI)) {
                $skor = 0;
            }

            $nilai      = $bobot * $skor;
            $totalNilai += $nilai;
            $skorLabel  = $skor > 0 ? "{$skor} (" . self::SKOR_SUBSTANSI[$skor] . ')' : '-';
            $catatanRow = trim((string) ($notes[$key] ?? ''));

            $line = "[{$key}] {$item['kriteria']} | Bobot: {$bobot} | Skor: {$skorLabel} | Nilai: {$nilai}";
            if ($catatanRow !== '') {
                $line .= " | Catatan: {$catatanRow}";
            }
            $detailLines[] = $line;
        }

        $lines = [
            "FORMULIR PENILAIAN SUBSTANSI PROPOSAL {$skema} — UNIVERSITAS BUDI LUHUR",
            "Reviewer: {$reviewer} | Tanggal: {$tanggal} | Total Nilai: {$totalNilai} / 700",
            '',
            'Aspek Penilaian Substansi (Nilai = Bobot x Skor):',
        ];

        foreach ($detailLines as $dl) {
            $lines[] = $dl;
        }

        $extra = trim($komentar);
        if ($extra !== '') {
            $lines[] = '';
            $lines[] = 'Komentar & Masukan Substansi:';
            $lines[] = $extra;
        }

        return implode("\n", $lines);
    }

    /**
     * Parse teks catatanSubstansi menjadi state terstruktur (mendukung rubrik dinamis).
     */
    public static function parseCatatanSubstansi(?string $raw): array
    {
        $result = [
            'skema'         => '',
            'reviewer'      => '',
            'tanggal'       => '',
            'total_nilai'   => 0,
            'scores'        => [],
            'notes'         => [],
            'rows'          => [],
            'komentar'      => '',
            'is_structured' => false,
        ];

        $text = trim((string) $raw);
        if ($text === '') {
            return $result;
        }

        if (! str_contains($text, 'FORMULIR PENILAIAN SUBSTANSI PROPOSAL')) {
            $result['komentar'] = $text;
            return $result;
        }

        $result['is_structured'] = true;

        if (preg_match('/^FORMULIR PENILAIAN SUBSTANSI PROPOSAL\s+([A-Z0-9-]+)\s+/mu', $text, $hm)) {
            $result['skema'] = trim($hm[1]);
        }

        if (preg_match('/^Reviewer:\s*(.*?)\s*\|\s*Tanggal:\s*(.*?)\s*\|\s*Total Nilai:\s*(\d+)/mu', $text, $mm)) {
            $result['reviewer']    = trim($mm[1]);
            $result['tanggal']     = trim($mm[2]);
            $result['total_nilai'] = (int) $mm[3];
        }

        if (preg_match_all('/^\[([^\]]+)\]\s*(.*?)\s*\|\s*Bobot:\s*(\d+)\s*\|\s*Skor:\s*(\d+|-)(?:\s*\([^)]+\))?\s*\|\s*Nilai:\s*(\d+)(?:\s*\|\s*Catatan:\s*(.*))?$/mu', $text, $matches, PREG_SET_ORDER)) {
            foreach ($matches as $m) {
                $key   = trim($m[1]);
                $skor  = is_numeric($m[4]) ? (int) $m[4] : 0;
                $note  = isset($m[6]) ? trim($m[6]) : '';
                if ($skor > 0) {
                    $result['scores'][$key] = $skor;
                }
                $result['notes'][$key] = $note;
                $result['rows'][] = [
                    'key'      => $key,
                    'kriteria' => trim($m[2]),
                    'bobot'    => (int) $m[3],
                    'skor'     => $skor,
                    'nilai'    => (int) $m[5],
                    'note'     => $note,
                ];
            }
        }

        if (preg_match('/Komentar & Masukan Substansi:\R([\s\S]+)$/u', $text, $km)) {
            $result['komentar'] = trim($km[1]);
        }

        return $result;
    }

    public function findByProposalId(int $idProposal): ?array
    {
        return $this->where('idProposal', $idProposal)->first();
    }

    /**
     * Daftar proposal yang di-plotting ke seorang Dosen Peninjau.
     */
    public function getTugasByPeninjau(int $idPeninjau, ?string $jenisPKM = null): array
    {
        $builder = $this->select("peninjauan_proposal.*,
                                  proposal_pkm.judulProposal,
                                  proposal_pkm.jenisPKM,
                                  proposal_pkm.tautanGoogleDocs,
                                  proposal_pkm.tautanRevisiFinal,
                                  proposal_pkm.statusProposal,
                                  proposal_pkm.tglUnggah,
                                  proposal_pkm.idKelompok,
                                  kelompok_pkm.namaKelompok,
                                  kelompok_pkm.tahunPeriode,
                                  ketua.namaLengkap AS namaKetua,
                                  ketua.nim AS nimKetua,
                                  pembimbing.namaLengkap AS namaPembimbing,
                                  (SELECT COUNT(*) FROM user u WHERE u.idKelompok = proposal_pkm.idKelompok AND u.role IN ('Ketua','Member')) AS jumlahAnggota")
                        ->join('proposal_pkm', 'proposal_pkm.idProposal = peninjauan_proposal.idProposal')
                        ->join('kelompok_pkm', 'kelompok_pkm.idKelompok = proposal_pkm.idKelompok')
                        ->join('user AS ketua', "ketua.idKelompok = kelompok_pkm.idKelompok AND ketua.role = 'Ketua'", 'left')
                        ->join('user AS pembimbing', 'pembimbing.idUser = kelompok_pkm.idPembimbing', 'left')
                        ->where('peninjauan_proposal.idPeninjau', $idPeninjau);

        if ($jenisPKM !== null && $jenisPKM !== '') {
            $builder->where('proposal_pkm.jenisPKM', $jenisPKM);
        }

        return $builder->orderBy("CASE WHEN peninjauan_proposal.statusPenugasan = 'Belum Ditinjau' THEN 0 ELSE 1 END", 'ASC', false)
                       ->orderBy('peninjauan_proposal.idPeninjauan', 'DESC')
                       ->findAll();
    }

    /**
     * Detail 1 peninjauan lengkap untuk Split-Screen Peninjau / Cetak Surat Revisi PDF.
     */
    public function findDetailForReview(int $idPeninjauan): ?array
    {
        return $this->select("peninjauan_proposal.*,
                              proposal_pkm.idKelompok,
                              proposal_pkm.judulProposal,
                              proposal_pkm.jenisPKM,
                              proposal_pkm.tautanGoogleDocs,
                              proposal_pkm.tautanRevisiFinal,
                              proposal_pkm.statusProposal,
                              proposal_pkm.tglUnggah,
                              proposal_pkm.tglUnggahRevisi,
                              kelompok_pkm.namaKelompok,
                              kelompok_pkm.tahunPeriode,
                              kelompok_pkm.idPembimbing,
                              ketua.namaLengkap AS namaKetua,
                              ketua.nim AS nimKetua,
                              ketua.programStudi AS prodiKetua,
                              pembimbing.namaLengkap AS namaPembimbing,
                              pembimbing.nip AS nipPembimbing,
                              peninjau.namaLengkap AS namaPeninjau,
                              peninjau.nip AS nipPeninjau")
                    ->join('proposal_pkm', 'proposal_pkm.idProposal = peninjauan_proposal.idProposal')
                    ->join('kelompok_pkm', 'kelompok_pkm.idKelompok = proposal_pkm.idKelompok')
                    ->join('user AS ketua', "ketua.idKelompok = kelompok_pkm.idKelompok AND ketua.role = 'Ketua'", 'left')
                    ->join('user AS pembimbing', 'pembimbing.idUser = kelompok_pkm.idPembimbing', 'left')
                    ->join('user AS peninjau', 'peninjau.idUser = peninjauan_proposal.idPeninjau', 'left')
                    ->where('peninjauan_proposal.idPeninjauan', $idPeninjauan)
                    ->first();
    }

    /**
     * Pengesahan TTD Surat Revisi oleh Dosen Pembimbing (filter idPembimbing).
     */
    public function getPengesahanByPembimbing(int $idPembimbing, ?string $jenisPKM = null): array
    {
        $builder = $this->select("peninjauan_proposal.*,
                                  proposal_pkm.idKelompok,
                                  proposal_pkm.judulProposal,
                                  proposal_pkm.jenisPKM,
                                  proposal_pkm.tautanGoogleDocs,
                                  proposal_pkm.tautanRevisiFinal,
                                  proposal_pkm.statusProposal,
                                  kelompok_pkm.namaKelompok,
                                  kelompok_pkm.tahunPeriode,
                                  ketua.namaLengkap AS namaKetua,
                                  ketua.nim AS nimKetua,
                                  peninjau.namaLengkap AS namaPeninjau")
                        ->join('proposal_pkm', 'proposal_pkm.idProposal = peninjauan_proposal.idProposal')
                        ->join('kelompok_pkm', 'kelompok_pkm.idKelompok = proposal_pkm.idKelompok')
                        ->join('user AS ketua', "ketua.idKelompok = kelompok_pkm.idKelompok AND ketua.role = 'Ketua'", 'left')
                        ->join('user AS peninjau', 'peninjau.idUser = peninjauan_proposal.idPeninjau', 'left')
                        ->where('kelompok_pkm.idPembimbing', $idPembimbing)
                        ->where('peninjauan_proposal.ttdPeninjau IS NOT NULL', null, false);

        if ($jenisPKM !== null && $jenisPKM !== '') {
            $builder->where('proposal_pkm.jenisPKM', $jenisPKM);
        }

        return $builder->orderBy("CASE
                                    WHEN peninjauan_proposal.statusSuratRevisi = 'Diajukan ke Pembimbing' THEN 0
                                    WHEN peninjauan_proposal.statusSuratRevisi = 'Terkirim ke Mahasiswa' THEN 1
                                    WHEN peninjauan_proposal.statusSuratRevisi = 'Ditolak Pembimbing' THEN 2
                                    ELSE 3
                                  END", 'ASC', false)
                       ->orderBy('peninjauan_proposal.idPeninjauan', 'DESC')
                       ->findAll();
    }
}
