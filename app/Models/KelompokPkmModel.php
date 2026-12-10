<?php

namespace App\Models;

use CodeIgniter\Model;

class KelompokPkmModel extends Model
{
    protected $table            = 'kelompok_pkm';
    protected $primaryKey       = 'idKelompok';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'idPembimbing',
        'namaKelompok',
        'tahunPeriode',
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;
    protected $useTimestamps          = false;

    protected $validationRules = [
        'idPembimbing' => 'required|is_natural_no_zero',
        'namaKelompok' => 'required|max_length[50]',
        'tahunPeriode' => 'required|exact_length[4]',
    ];

    /**
     * Daftar kelompok beserta detail Ketua, Pembimbing, jumlah anggota (COUNT), dan Proposal PKM.
     */
    public function getKelompokWithDetails(string $tahunPeriode = '', string $jenisPKM = ''): array
    {
        $builder = $this->select("kelompok_pkm.*,
                                pembimbing.namaLengkap AS namaPembimbing,
                                pembimbing.nip AS nipPembimbing,
                                pembimbing.email AS emailPembimbing,
                                ketua.idUser AS idKetua,
                                ketua.namaLengkap AS namaKetua,
                                ketua.nim AS nimKetua,
                                ketua.programStudi AS prodiKetua,
                                proposal_pkm.idProposal,
                                proposal_pkm.judulProposal,
                                proposal_pkm.jenisPKM,
                                proposal_pkm.statusProposal,
                                proposal_pkm.tautanGoogleDocs,
                                proposal_pkm.tautanRevisiFinal,
                                (SELECT COUNT(*) FROM user u WHERE u.idKelompok = kelompok_pkm.idKelompok AND u.role IN ('Ketua','Member')) AS jumlahAnggota,
                                (SELECT COUNT(DISTINCT u.programStudi) FROM user u WHERE u.idKelompok = kelompok_pkm.idKelompok AND u.role IN ('Ketua','Member')) AS jumlahProdi")
                        ->join('user AS pembimbing', 'pembimbing.idUser = kelompok_pkm.idPembimbing', 'left')
                        ->join('user AS ketua', "ketua.idKelompok = kelompok_pkm.idKelompok AND ketua.role = 'Ketua'", 'left')
                        ->join('proposal_pkm', 'proposal_pkm.idKelompok = kelompok_pkm.idKelompok', 'left')
                        ->orderBy('kelompok_pkm.idKelompok', 'DESC');

        if ($tahunPeriode !== '') {
            $builder->where('kelompok_pkm.tahunPeriode', $tahunPeriode);
        }

        if ($jenisPKM !== '') {
            $builder->where('proposal_pkm.jenisPKM', $jenisPKM);
        }

        $rows = $builder->findAll();

        foreach ($rows as &$row) {
            $row['jumlahAnggota'] = (int) ($row['jumlahAnggota'] ?? 0);
            $row['jumlahProdi']   = (int) ($row['jumlahProdi'] ?? 0);
        }

        return $rows;
    }

    /**
     * Detail 1 kelompok beserta data Dosen Pembimbing dan Ketua (real-time tanpa kolom turunan).
     */
    public function findDetailById(int $idKelompok): ?array
    {
        $row = $this->select("kelompok_pkm.*,
                              pembimbing.namaLengkap AS namaPembimbing,
                              pembimbing.nip AS nipPembimbing,
                              pembimbing.email AS emailPembimbing,
                              pembimbing.kuotaBimbingan,
                              ketua.idUser AS idKetua,
                              ketua.namaLengkap AS namaKetua,
                              ketua.nim AS nimKetua,
                              ketua.programStudi AS prodiKetua,
                              (SELECT COUNT(*) FROM user u WHERE u.idKelompok = kelompok_pkm.idKelompok AND u.role IN ('Ketua','Member')) AS jumlahAnggota")
                    ->join('user AS pembimbing', 'pembimbing.idUser = kelompok_pkm.idPembimbing', 'left')
                    ->join('user AS ketua', "ketua.idKelompok = kelompok_pkm.idKelompok AND ketua.role = 'Ketua'", 'left')
                    ->where('kelompok_pkm.idKelompok', $idKelompok)
                    ->first();

        if ($row) {
            $row['jumlahAnggota'] = (int) ($row['jumlahAnggota'] ?? 0);
        }

        return $row;
    }

    /**
     * Kelompok yang dibimbing oleh seorang Dosen Pembimbing tertentu.
     */
    public function getByPembimbing(int $idPembimbing): array
    {
        return $this->select("kelompok_pkm.*,
                              ketua.idUser AS idKetua,
                              ketua.namaLengkap AS namaKetua,
                              ketua.nim AS nimKetua,
                              ketua.programStudi AS prodiKetua,
                              proposal_pkm.idProposal,
                              proposal_pkm.judulProposal,
                              proposal_pkm.jenisPKM,
                              proposal_pkm.statusProposal,
                              proposal_pkm.tautanGoogleDocs,
                              proposal_pkm.tautanRevisiFinal,
                              peninjauan_proposal.idPeninjauan,
                              peninjauan_proposal.statusSuratRevisi,
                              peninjauan_proposal.statusPenugasan,
                              peninjauan_proposal.ttdPeninjau,
                              peninjauan_proposal.ttdPembimbing,
                              (SELECT COUNT(*) FROM user u WHERE u.idKelompok = kelompok_pkm.idKelompok AND u.role IN ('Ketua','Member')) AS jumlahAnggota,
                              (SELECT COUNT(*) FROM bimbingan b WHERE b.idKelompok = kelompok_pkm.idKelompok) AS totalBimbingan,
                              (SELECT COUNT(*) FROM bimbingan b WHERE b.idKelompok = kelompok_pkm.idKelompok AND b.statusBimbingan = 'Menunggu Review') AS bimbinganPending,
                              (SELECT COUNT(*) FROM bimbingan b WHERE b.idKelompok = kelompok_pkm.idKelompok AND b.statusBimbingan = 'Disetujui') AS bimbinganDisetujui")
                    ->join('user AS ketua', "ketua.idKelompok = kelompok_pkm.idKelompok AND ketua.role = 'Ketua'", 'left')
                    ->join('proposal_pkm', 'proposal_pkm.idKelompok = kelompok_pkm.idKelompok', 'left')
                    ->join('peninjauan_proposal', 'peninjauan_proposal.idProposal = proposal_pkm.idProposal', 'left')
                    ->where('kelompok_pkm.idPembimbing', $idPembimbing)
                    ->orderBy('kelompok_pkm.idKelompok', 'DESC')
                    ->findAll();
    }
}
