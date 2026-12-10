<?php

namespace App\Models;

use CodeIgniter\Model;

class BimbinganModel extends Model
{
    protected $table            = 'bimbingan';
    protected $primaryKey       = 'idBimbingan';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'idKelompok',
        'tglBimbingan',
        'topikBimbingan',
        'tautanDraftDocs',
        'progresMahasiswa',
        'catatanPembimbing',
        'statusBimbingan',
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;
    protected $useTimestamps          = false;

    protected $validationRules = [
        'idKelompok'       => 'required|is_natural_no_zero',
        'tglBimbingan'     => 'required|valid_date[Y-m-d]',
        'topikBimbingan'   => 'required|max_length[100]',
        'tautanDraftDocs'  => 'required|valid_url|max_length[150]',
        'progresMahasiswa' => 'required',
        'statusBimbingan'  => 'required|in_list[Menunggu Review,Perlu Perbaikan,Disetujui]',
    ];

    /**
     * Daftar sesi logbook bimbingan untuk 1 kelompok PKM (terbaru di atas).
     */
    public function getByKelompok(int $idKelompok): array
    {
        return $this->where('idKelompok', $idKelompok)
                    ->orderBy('tglBimbingan', 'DESC')
                    ->orderBy('idBimbingan', 'DESC')
                    ->findAll();
    }

    /**
     * Detail sesi bimbingan lengkap dengan data kelompok & pembimbing untuk otorisasi dan split-screen.
     */
    public function findDetailWithKelompok(int $idBimbingan): ?array
    {
        return $this->select("bimbingan.*,
                              kelompok_pkm.idPembimbing,
                              kelompok_pkm.namaKelompok,
                              kelompok_pkm.tahunPeriode,
                              ketua.namaLengkap AS namaKetua,
                              ketua.nim AS nimKetua,
                              pembimbing.namaLengkap AS namaPembimbing,
                              proposal_pkm.jenisPKM,
                              proposal_pkm.judulProposal")
                    ->join('kelompok_pkm', 'kelompok_pkm.idKelompok = bimbingan.idKelompok')
                    ->join('user AS ketua', "ketua.idKelompok = kelompok_pkm.idKelompok AND ketua.role = 'Ketua'", 'left')
                    ->join('user AS pembimbing', 'pembimbing.idUser = kelompok_pkm.idPembimbing', 'left')
                    ->join('proposal_pkm', 'proposal_pkm.idKelompok = kelompok_pkm.idKelompok', 'left')
                    ->where('bimbingan.idBimbingan', $idBimbingan)
                    ->first();
    }

    /**
     * Statistik sesi bimbingan per status untuk 1 kelompok atau 1 pembimbing.
     */
    public function getStatistikKelompok(int $idKelompok): array
    {
        $rows = $this->select('statusBimbingan, COUNT(*) AS total')
                     ->where('idKelompok', $idKelompok)
                     ->groupBy('statusBimbingan')
                     ->findAll();

        $res = [
            'Menunggu Review' => 0,
            'Perlu Perbaikan' => 0,
            'Disetujui'       => 0,
            'total'           => 0,
        ];

        foreach ($rows as $row) {
            $st  = $row['statusBimbingan'];
            $cnt = (int) $row['total'];
            if (isset($res[$st])) {
                $res[$st] = $cnt;
            }
            $res['total'] += $cnt;
        }

        return $res;
    }

    /**
     * Daftar sesi bimbingan lintas seluruh kelompok bimbingan milik 1 Dosen Pembimbing.
     */
    public function getByPembimbing(int $idPembimbing, ?int $idKelompokFilter = null): array
    {
        $builder = $this->select("bimbingan.*,
                                  kelompok_pkm.namaKelompok,
                                  kelompok_pkm.tahunPeriode,
                                  ketua.namaLengkap AS namaKetua,
                                  proposal_pkm.jenisPKM")
                        ->join('kelompok_pkm', 'kelompok_pkm.idKelompok = bimbingan.idKelompok')
                        ->join('user AS ketua', "ketua.idKelompok = kelompok_pkm.idKelompok AND ketua.role = 'Ketua'", 'left')
                        ->join('proposal_pkm', 'proposal_pkm.idKelompok = kelompok_pkm.idKelompok', 'left')
                        ->where('kelompok_pkm.idPembimbing', $idPembimbing);

        if ($idKelompokFilter !== null && $idKelompokFilter > 0) {
            $builder->where('bimbingan.idKelompok', $idKelompokFilter);
        }

        return $builder->orderBy("CASE WHEN bimbingan.statusBimbingan = 'Menunggu Review' THEN 0 WHEN bimbingan.statusBimbingan = 'Perlu Perbaikan' THEN 1 ELSE 2 END", 'ASC', false)
                       ->orderBy('bimbingan.tglBimbingan', 'DESC')
                       ->orderBy('bimbingan.idBimbingan', 'DESC')
                       ->findAll();
    }
}
