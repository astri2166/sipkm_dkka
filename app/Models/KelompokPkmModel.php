<?php

namespace App\Models;

use CodeIgniter\Model;

class KelompokPkmModel extends Model
{
    protected $table            = 'kelompok_pkm';
    protected $primaryKey       = 'id_kelompok';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_user',
        'nama_kelompok',
        'tahun_periode',
        'nim_ketua',
        'jumlah_anggota',
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;
    protected $useTimestamps          = false;

    protected $validationRules = [
        'id_user'        => 'required|is_natural_no_zero',
        'nama_kelompok'  => 'required|max_length[100]',
        'tahun_periode'  => 'required|max_length[10]',
        'nim_ketua'      => 'required|max_length[20]',
        'jumlah_anggota' => 'required|is_natural_no_zero',
    ];

    /**
     * Daftar kelompok beserta detail Ketua, Dosen Pembimbing, dan Proposal PKM
     */
    public function getKelompokWithDetails(string $tahunPeriode = '', string $jenisPkm = ''): array
    {
        $builder = $this->select('kelompok_pkm.*,
                                pembimbing.nama_lengkap AS nama_pembimbing,
                                pembimbing.nip AS nip_pembimbing,
                                pembimbing.email AS email_pembimbing,
                                ketua.id_user AS id_ketua,
                                ketua.nama_lengkap AS nama_ketua,
                                ketua.program_studi AS prodi_ketua,
                                proposal_pkm.id_proposal,
                                proposal_pkm.judul_proposal,
                                proposal_pkm.jenis_pkm,
                                proposal_pkm.status_proposal,
                                proposal_pkm.tautan_google_docs,
                                proposal_pkm.tautan_revisi_final')
                        ->join('users AS pembimbing', 'pembimbing.id_user = kelompok_pkm.id_user', 'left')
                        ->join('users AS ketua', 'ketua.nim = kelompok_pkm.nim_ketua', 'left')
                        ->join('proposal_pkm', 'proposal_pkm.id_kelompok = kelompok_pkm.id_kelompok', 'left')
                        ->orderBy('kelompok_pkm.id_kelompok', 'DESC');

        if ($tahunPeriode !== '') {
            $builder->where('kelompok_pkm.tahun_periode', $tahunPeriode);
        }

        if ($jenisPkm !== '') {
            $builder->where('proposal_pkm.jenis_pkm', $jenisPkm);
        }

        return $builder->findAll();
    }

    /**
     * Detail 1 kelompok beserta data Dosen Pembimbing dan Ketua
     */
    public function findDetailById(int $idKelompok): ?array
    {
        return $this->select('kelompok_pkm.*,
                              pembimbing.nama_lengkap AS nama_pembimbing,
                              pembimbing.nip AS nip_pembimbing,
                              pembimbing.email AS email_pembimbing,
                              pembimbing.kuota_bimbingan,
                              ketua.id_user AS id_ketua,
                              ketua.nama_lengkap AS nama_ketua,
                              ketua.program_studi AS prodi_ketua')
                    ->join('users AS pembimbing', 'pembimbing.id_user = kelompok_pkm.id_user', 'left')
                    ->join('users AS ketua', 'ketua.nim = kelompok_pkm.nim_ketua', 'left')
                    ->where('kelompok_pkm.id_kelompok', $idKelompok)
                    ->first();
    }
}
