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
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;
    protected $useTimestamps          = false;

    protected $validationRules = [
        'idKelompok'        => 'required|is_natural_no_zero|is_unique[proposal_pkm.idKelompok,idProposal,{idProposal}]',
        'judulProposal'     => 'required|max_length[150]',
        'jenisPKM'          => 'required|max_length[20]',
        'tautanGoogleDocs'  => 'required|valid_url|max_length[150]',
        'tautanRevisiFinal' => 'permit_empty|valid_url|max_length[150]',
        'statusProposal'    => 'required|in_list[Diunggah,Sedang Ditinjau,Revisi,Revisi Final Terkirim,Layak,Tidak Layak]',
        'tglUnggah'         => 'required|valid_date[Y-m-d]',
        'tglUnggahRevisi'   => 'permit_empty|valid_date[Y-m-d]',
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
     * Base query lengkap (Kelompok, Ketua, Pembimbing, Peninjauan, Peninjau, jumlah Anggota & Prodi).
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
                              peninjauan_proposal.idPeninjauan,
                              peninjauan_proposal.idPeninjau,
                              peninjauan_proposal.catatanAdministrasi,
                              peninjauan_proposal.catatanSubstansi,
                              peninjauan_proposal.statusSuratRevisi,
                              peninjauan_proposal.catatanPenolakanPembimbing,
                              peninjauan_proposal.ttdPeninjau,
                              peninjauan_proposal.ttdPembimbing,
                              peninjauan_proposal.tglTtdPembimbing,
                              peninjauan_proposal.statusPenugasan,
                              peninjauan_proposal.tglPenugasan,
                              peninjauan_proposal.tglSelesaiTinjau,
                              peninjau.namaLengkap AS namaPeninjau,
                              peninjau.nip AS nipPeninjau,
                              (SELECT COUNT(*) FROM user u WHERE u.idKelompok = proposal_pkm.idKelompok AND u.role IN ('Ketua','Member')) AS jumlahAnggota")
                    ->join('kelompok_pkm', 'kelompok_pkm.idKelompok = proposal_pkm.idKelompok')
                    ->join('user AS ketua', "ketua.idKelompok = proposal_pkm.idKelompok AND ketua.role = 'Ketua'", 'left')
                    ->join('user AS pembimbing', 'pembimbing.idUser = kelompok_pkm.idPembimbing', 'left')
                    ->join('peninjauan_proposal', 'peninjauan_proposal.idProposal = proposal_pkm.idProposal', 'left')
                    ->join('user AS peninjau', 'peninjau.idUser = peninjauan_proposal.idPeninjau', 'left');
    }

    /**
     * Tab 1 Admin DKKA: Proposal Awal & Plotting Dosen Peninjau.
     */
    public function getTab1ProposalAwal(?string $jenisPKM = null): array
    {
        $builder = $this->baseProposalBuilder()
                        ->whereIn('proposal_pkm.statusProposal', ['Diunggah', 'Sedang Ditinjau', 'Revisi']);

        if ($jenisPKM !== null && $jenisPKM !== '') {
            $builder->where('proposal_pkm.jenisPKM', $jenisPKM);
        }

        return $builder->orderBy("CASE WHEN proposal_pkm.statusProposal = 'Diunggah' THEN 0 WHEN proposal_pkm.statusProposal = 'Sedang Ditinjau' THEN 1 ELSE 2 END", 'ASC', false)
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
