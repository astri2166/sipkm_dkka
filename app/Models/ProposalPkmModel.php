<?php

namespace App\Models;

use CodeIgniter\Model;

class ProposalPkmModel extends Model
{
    protected $table            = 'proposal_pkm';
    protected $primaryKey       = 'id_proposal';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_kelompok',
        'judul_proposal',
        'jenis_pkm',
        'tautan_google_docs',
        'tautan_proposal_revisi',
        'tautan_revisi_final',
        'status_proposal',
        'tgl_unggah',
        'tgl_unggah_revisi',
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;
    protected $useTimestamps          = false;

    protected $validationRules = [
        'id_kelompok'            => 'required|is_natural_no_zero|is_unique[proposal_pkm.id_kelompok,id_proposal,{id_proposal}]',
        'judul_proposal'         => 'required|max_length[255]',
        'jenis_pkm'              => 'required|max_length[50]',
        'tautan_google_docs'     => 'required|valid_url',
        'tautan_proposal_revisi' => 'permit_empty|valid_url',
        'tautan_revisi_final'    => 'permit_empty|valid_url',
        'status_proposal'     => 'required|in_list[Diunggah,Sedang Ditinjau,Perlu Revisi,Revisi Final Diunggah,Layak,Tidak Layak]',
        'tgl_unggah'          => 'required|valid_date[Y-m-d]',
        'tgl_unggah_revisi'   => 'permit_empty|valid_date[Y-m-d]',
    ];

    /**
     * Cari proposal berdasarkan id_kelompok
     */
    public function findByKelompokId(int $idKelompok): ?array
    {
        return $this->where('id_kelompok', $idKelompok)->first();
    }

    /**
     * Base query proposal lengkap dengan kelompok, ketua, pembimbing, peninjauan, dan dosen peninjau
     */
    private function baseProposalBuilder()
    {
        return $this->select('proposal_pkm.*,
                              kelompok_pkm.nama_kelompok,
                              kelompok_pkm.tahun_periode,
                              kelompok_pkm.nim_ketua,
                              kelompok_pkm.id_user AS id_pembimbing,
                              ketua.nama_lengkap AS nama_ketua,
                              pembimbing.nama_lengkap AS nama_pembimbing,
                              pembimbing.nip AS nip_pembimbing,
                              peninjauan_proposal.id_peninjauan,
                              peninjauan_proposal.id_user AS id_peninjau,
                              peninjauan_proposal.catatan_administrasi,
                              peninjauan_proposal.catatan_substansi,
                              peninjauan_proposal.status_penugasan,
                              peninjauan_proposal.status_surat_revisi,
                              peninjauan_proposal.ttd_pembimbing,
                              peninjauan_proposal.tgl_penugasan,
                              peninjauan_proposal.tgl_selesai_tinjau,
                              peninjauan_proposal.tgl_ttd_pembimbing,
                              peninjau.nama_lengkap AS nama_peninjau,
                              peninjau.nip AS nip_peninjau')
                    ->join('kelompok_pkm', 'kelompok_pkm.id_kelompok = proposal_pkm.id_kelompok')
                    ->join('users AS ketua', 'ketua.nim = kelompok_pkm.nim_ketua', 'left')
                    ->join('users AS pembimbing', 'pembimbing.id_user = kelompok_pkm.id_user', 'left')
                    ->join('peninjauan_proposal', 'peninjauan_proposal.id_proposal = proposal_pkm.id_proposal', 'left')
                    ->join('users AS peninjau', "peninjau.id_user = peninjauan_proposal.id_user AND peninjau.role = 'Dosen'", 'left');
    }

    /**
     * Tab 1 Admin DKKA: Proposal Awal & Plotting ke Dosen Peninjau
     */
    public function getTab1ProposalAwal(): array
    {
        return $this->baseProposalBuilder()
                    ->whereIn('proposal_pkm.status_proposal', ['Diunggah', 'Sedang Ditinjau', 'Perlu Revisi'])
                    ->orderBy("CASE WHEN proposal_pkm.status_proposal = 'Diunggah' THEN 0 WHEN proposal_pkm.status_proposal = 'Sedang Ditinjau' THEN 1 ELSE 2 END", 'ASC', false)
                    ->orderBy('proposal_pkm.id_proposal', 'DESC')
                    ->findAll();
    }

    /**
     * Tab 2 Admin DKKA: Pengumpulan Link Folder Drive Revisi Final dari Mahasiswa
     */
    public function getTab2RevisiFinal(): array
    {
        return $this->baseProposalBuilder()
                    ->whereIn('proposal_pkm.status_proposal', ['Perlu Revisi', 'Revisi Final Diunggah'])
                    ->groupStart()
                        ->where('proposal_pkm.status_proposal', 'Revisi Final Diunggah')
                        ->orWhere('peninjauan_proposal.status_surat_revisi', 'Disetujui & Ber-TTD')
                    ->groupEnd()
                    ->orderBy("CASE WHEN proposal_pkm.status_proposal = 'Revisi Final Diunggah' THEN 0 ELSE 1 END", 'ASC', false)
                    ->orderBy('proposal_pkm.tgl_unggah_revisi', 'DESC')
                    ->findAll();
    }

    /**
     * Tab 3 Admin DKKA: Penetapan Kelayakan Akhir (Layak / Tidak Layak)
     */
    public function getTab3PenetapanKelayakan(): array
    {
        return $this->baseProposalBuilder()
                    ->whereIn('proposal_pkm.status_proposal', ['Revisi Final Diunggah', 'Layak', 'Tidak Layak'])
                    ->orderBy("CASE WHEN proposal_pkm.status_proposal = 'Revisi Final Diunggah' THEN 0 ELSE 1 END", 'ASC', false)
                    ->orderBy('proposal_pkm.id_proposal', 'DESC')
                    ->findAll();
    }

    /**
     * Daftar ringkas proposal untuk Dashboard Admin (diutamakan yang perlu plotting)
     */
    public function getProposalDashboard(int $limit = 10): array
    {
        return $this->baseProposalBuilder()
                    ->orderBy("CASE WHEN proposal_pkm.status_proposal = 'Diunggah' THEN 0 WHEN proposal_pkm.status_proposal = 'Revisi Final Diunggah' THEN 1 ELSE 2 END", 'ASC', false)
                    ->orderBy('proposal_pkm.id_proposal', 'DESC')
                    ->findAll($limit);
    }

    /**
     * Query Dual Tracking lengkap untuk Mahasiswa (Jalur 1 Status Proposal + Jalur 2 Surat Revisi & TTD Pembimbing)
     */
    public function getDualTrackingByKelompok(int $idKelompok): ?array
    {
        return $this->baseProposalBuilder()
                    ->where('proposal_pkm.id_kelompok', $idKelompok)
                    ->first();
    }
}
