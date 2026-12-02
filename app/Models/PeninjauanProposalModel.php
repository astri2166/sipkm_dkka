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
