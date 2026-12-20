<?php

namespace App\Models;

use CodeIgniter\Model;

class ProposalPkmModel extends Model
{
    protected $table            = 'proposal_pkm';
    protected $primaryKey       = 'idProposal';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'idKelompok',
        'judulProposal',
        'jenisPKM',
        'tautanGoogleDocs',
        'tautanRevisiFinal',
        'statusProposal',
        'tglUnggah',
        'tglUnggahRevisi',
        'rincianRevisiKetua',
        'tautanDriveLampiran',
        'statusPengajuanTtd',
        'catatanPenolakanPembimbing',
        'ttdPembimbing',
        'tglTtdPembimbing',
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;
    protected $useTimestamps          = false;

    protected $validationRules = [
        'idKelompok'                 => 'required|is_natural_no_zero|is_unique[proposal_pkm.idKelompok,idProposal,{idProposal}]',
        'judulProposal'              => 'required|max_length[150]',
        'jenisPKM'                   => 'required|max_length[20]',
        'tautanGoogleDocs'           => 'required|valid_url|max_length[150]',
        'tautanRevisiFinal'          => 'permit_empty|valid_url|max_length[150]',
        'statusProposal'             => 'required|in_list[Diunggah,Sedang Ditinjau,Revisi,Revisi Final Terkirim,Layak,Tidak Layak]',
        'tglUnggah'                  => 'required|valid_date[Y-m-d]',
        'tglUnggahRevisi'            => 'permit_empty|valid_date[Y-m-d]',
        'rincianRevisiKetua'         => 'permit_empty',
        'tautanDriveLampiran'        => 'permit_empty|valid_url|max_length[255]',
        'statusPengajuanTtd'         => 'permit_empty|in_list[Belum Diajukan,Diajukan ke Pembimbing,Ditolak Pembimbing,Disetujui & Ber-TTD]',
        'catatanPenolakanPembimbing' => 'permit_empty',
        'tglTtdPembimbing'           => 'permit_empty|valid_date[Y-m-d]',
    ];

    public const JENIS_PKM_LIST = [
        'PKM-RE', 'PKM-RSH', 'PKM-K', 'PKM-PM', 'PKM-PI',
        'PKM-KC', 'PKM-KI', 'PKM-VGK', 'PKM-GFT', 'PKM-AI',
    ];

    public function findByKelompokId(int $idKelompok): ?array
    {
        return $this->where('idKelompok', $idKelompok)->first();
    }

    /**
     * Base query lengkap (Kelompok, Ketua, Pembimbing, Peninjauan Administrasi & Substansi, jumlah Anggota).
     */
    private function baseProposalBuilder()
    {
        return $this->select("proposal_pkm.*,
                              kelompok_pkm.namaKelompok,
                              kelompok_pkm.tahunPeriode,
                              kelompok_pkm.idPembimbing,
                              ketua.idUser AS idKetua,
                              ketua.namaLengkap AS namaKetua,
                              ketua.nim AS nimKetua,
                              ketua.programStudi AS prodiKetua,
                              pembimbing.namaLengkap AS namaPembimbing,
                              pembimbing.nip AS nipPembimbing,
                              pen_adm.idPeninjauan AS idPeninjauanAdm,
                              pen_adm.idPeninjau AS idPeninjauAdm,
                              pen_adm.catatanAdministrasi,
                              pen_adm.ttdPeninjau AS ttdPeninjauAdm,
                              pen_adm.statusPenugasan AS statusPenugasanAdm,
                              pen_adm.tglPenugasan AS tglPenugasanAdm,
                              pen_adm.tglSelesaiTinjau AS tglSelesaiTinjauAdm,
                              peninjau_adm.namaLengkap AS namaPeninjauAdm,
                              peninjau_adm.nip AS nipPeninjauAdm,
                              pen_sub.idPeninjauan AS idPeninjauanSub,
                              pen_sub.idPeninjau AS idPeninjauSub,
                              pen_sub.catatanSubstansi,
                              pen_sub.ttdPeninjau AS ttdPeninjauSub,
                              pen_sub.statusPenugasan AS statusPenugasanSub,
                              pen_sub.tglPenugasan AS tglPenugasanSub,
                              pen_sub.tglSelesaiTinjau AS tglSelesaiTinjauSub,
                              peninjau_sub.namaLengkap AS namaPeninjauSub,
                              peninjau_sub.nip AS nipPeninjauSub,
                              (SELECT COUNT(*) FROM user u WHERE u.idKelompok = proposal_pkm.idKelompok AND u.role IN ('Ketua','Member')) AS jumlahAnggota")
                    ->join('kelompok_pkm', 'kelompok_pkm.idKelompok = proposal_pkm.idKelompok')
                    ->join('user AS ketua', "ketua.idKelompok = proposal_pkm.idKelompok AND ketua.role = 'Ketua'", 'left')
                    ->join('user AS pembimbing', 'pembimbing.idUser = kelompok_pkm.idPembimbing', 'left')
                    ->join('peninjauan_proposal AS pen_adm', "pen_adm.idProposal = proposal_pkm.idProposal AND pen_adm.jenisTinjauan = 'Administrasi'", 'left')
                    ->join('user AS peninjau_adm', 'peninjau_adm.idUser = pen_adm.idPeninjau', 'left')
                    ->join('peninjauan_proposal AS pen_sub', "pen_sub.idProposal = proposal_pkm.idProposal AND pen_sub.jenisTinjauan = 'Substansi'", 'left')
                    ->join('user AS peninjau_sub', 'peninjau_sub.idUser = pen_sub.idPeninjau', 'left');
    }

    /**
     * Ambil 1 proposal lengkap dengan relasi Administrasi, Substansi, Kelompok, dan Pembimbing.
     */
    public function findFullById(int $idProposal): ?array
    {
        return $this->baseProposalBuilder()
                    ->where('proposal_pkm.idProposal', $idProposal)
                    ->first();
    }

    /**
     * Daftar pengajuan TTD Surat Pengajuan Pembimbing untuk seorang Dosen Pembimbing (1 baris per proposal).
     */
    public function getPengesahanByPembimbing(int $idPembimbing, ?string $jenisPKM = null): array
    {
        $builder = $this->baseProposalBuilder()
                        ->where('kelompok_pkm.idPembimbing', $idPembimbing);

        if ($jenisPKM !== null && $jenisPKM !== '') {
            $builder->where('proposal_pkm.jenisPKM', $jenisPKM);
        }

        return $builder->orderBy("CASE
                                    WHEN proposal_pkm.statusPengajuanTtd = 'Diajukan ke Pembimbing' THEN 0
                                    WHEN proposal_pkm.statusPengajuanTtd = 'Ditolak Pembimbing' THEN 1
                                    WHEN proposal_pkm.statusPengajuanTtd = 'Belum Diajukan' THEN 2
                                    ELSE 3
                                  END", 'ASC', false)
                       ->orderBy('proposal_pkm.idProposal', 'DESC')
                       ->findAll();
    }

    /**
     * Tab 1 Admin DKKA: Proposal Awal & Plotting Dosen Peninjau.
     */
    public function getTab1ProposalAwal(?string $jenisPKM = null): array
    {
        $builder = $this->baseProposalBuilder();

        if ($jenisPKM !== null && $jenisPKM !== '') {
            $builder->where('proposal_pkm.jenisPKM', $jenisPKM);
        }

        return $builder->orderBy("CASE WHEN proposal_pkm.statusProposal = 'Diunggah' THEN 0 WHEN proposal_pkm.statusProposal = 'Sedang Ditinjau' THEN 1 WHEN proposal_pkm.statusProposal = 'Revisi' THEN 2 ELSE 3 END", 'ASC', false)
                       ->orderBy('proposal_pkm.idProposal', 'DESC')
                       ->findAll();
    }

    /**
     * Tab 2 Admin DKKA: Revisi Final (Folder Drive) & Penetapan Kelayakan (Layak / Tidak Layak).
     */
    public function getTab2RevisiFinal(?string $jenisPKM = null): array
    {
        $builder = $this->baseProposalBuilder()
                        ->whereIn('proposal_pkm.statusProposal', ['Revisi Final Terkirim', 'Layak', 'Tidak Layak']);

        if ($jenisPKM !== null && $jenisPKM !== '') {
            $builder->where('proposal_pkm.jenisPKM', $jenisPKM);
        }

        return $builder->orderBy("CASE WHEN proposal_pkm.statusProposal = 'Revisi Final Terkirim' THEN 0 WHEN proposal_pkm.statusProposal = 'Layak' THEN 1 ELSE 2 END", 'ASC', false)
                       ->orderBy('proposal_pkm.tglUnggahRevisi', 'DESC')
                       ->orderBy('proposal_pkm.idProposal', 'DESC')
                       ->findAll();
    }

    /**
     * Seluruh proposal lengkap untuk rekapitulasi laporan DKKA.
     */
    public function getAllWithRelations(string $tahunPeriode = '', string $status = '', string $jenisPKM = ''): array
    {
        $builder = $this->baseProposalBuilder();

        if ($tahunPeriode !== '') {
            $builder->where('kelompok_pkm.tahunPeriode', $tahunPeriode);
        }
        if ($status !== '') {
            $builder->where('proposal_pkm.statusProposal', $status);
        }
        if ($jenisPKM !== '') {
            $builder->where('proposal_pkm.jenisPKM', $jenisPKM);
        }

        return $builder->orderBy('proposal_pkm.idProposal', 'DESC')->findAll();
    }

    /**
     * Statistik status proposal untuk Chart.js Doughnut dashboard.
     */
    public function getStatistikByStatus(): array
    {
        $rows = $this->select('statusProposal, COUNT(*) AS total')
                     ->groupBy('statusProposal')
                     ->findAll();

        $res = [
            'Diunggah'              => 0,
            'Sedang Ditinjau'       => 0,
            'Revisi'                => 0,
            'Revisi Final Terkirim' => 0,
            'Layak'                 => 0,
            'Tidak Layak'           => 0,
        ];

        foreach ($rows as $row) {
            $st = $row['statusProposal'];
            if (isset($res[$st])) {
                $res[$st] = (int) $row['total'];
            }
        }

        return $res;
    }

    /**
     * Hitung proposal per jenis PKM untuk kartu kategori dinamis.
     */
    public function getCountsByJenisPkm(array $statusFilter = []): array
    {
        $builder = $this->select('jenisPKM, COUNT(*) AS total')->groupBy('jenisPKM');
        if (! empty($statusFilter)) {
            $builder->whereIn('statusProposal', $statusFilter);
        }
        $rows = $builder->findAll();
        $out  = [];
        foreach ($rows as $r) {
            $out[$r['jenisPKM']] = (int) $r['total'];
        }
        return $out;
    }
}
