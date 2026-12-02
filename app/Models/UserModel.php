<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id_user';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_kelompok',
        'username',
        'email',
        'password',
        'nama_lengkap',
        'role',
        'nim',
        'nip',
        'program_studi',
        'jabatan',
        'kuota_bimbingan',
        'status_akun',
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;
    protected $useTimestamps          = false;

    protected $validationRules = [
        'username'        => 'required|min_length[3]|max_length[50]|is_unique[users.username,id_user,{id_user}]',
        'email'           => 'required|valid_email|max_length[100]|is_unique[users.email,id_user,{id_user}]',
        'password'        => 'permit_empty|min_length[6]',
        'nama_lengkap'    => 'required|max_length[100]',
        'role'            => 'required|in_list[SuperAdmin,Admin,Dosen,Pembimbing,Ketua,Member]',
        'nim'             => 'permit_empty|max_length[20]|is_unique[users.nim,id_user,{id_user}]',
        'nip'             => 'permit_empty|max_length[30]|is_unique[users.nip,id_user,{id_user}]',
        'program_studi'   => 'permit_empty|max_length[100]',
        'jabatan'         => 'permit_empty|max_length[50]',
        'kuota_bimbingan' => 'permit_empty|integer',
        'status_akun'     => 'required|in_list[Aktif,Nonaktif]',
    ];

    protected $validationMessages = [
        'username' => ['is_unique' => 'Username ini sudah terdaftar di sistem.'],
        'email'    => ['is_unique' => 'Email ini sudah terdaftar di sistem.'],
        'nim'      => ['is_unique' => 'NIM ini sudah terdaftar di sistem.'],
        'nip'      => ['is_unique' => 'NIP ini sudah terdaftar di sistem.'],
    ];

    /**
     * Cari user berdasarkan username ATAU email (untuk login)
     */
    public function findByLogin(string $login): ?array
    {
        return $this->where('username', $login)
                    ->orWhere('email', $login)
                    ->first();
    }

    /**
     * Cari user berdasarkan username, email, NIM, atau NIP (untuk reset password)
     */
    public function findByLoginOrIdentifier(string $identifier): ?array
    {
        return $this->groupStart()
                    ->where('username', $identifier)
                    ->orWhere('email', $identifier)
                    ->orWhere('nim', $identifier)
                    ->orWhere('nip', $identifier)
                    ->groupEnd()
                    ->first();
    }

    /**
     * Cari user berdasarkan id_user
     */
    public function findByUserId(int $idUser): ?array
    {
        return $this->where('id_user', $idUser)->first();
    }

    /**
     * Cari mahasiswa berdasarkan NIM
     */
    public function findByNim(string $nim): ?array
    {
        return $this->where('nim', $nim)->first();
    }

    /**
     * Ambil daftar user berdasarkan role tertentu (atau daftar role)
     */
    public function getByRole(string|array $role, bool $onlyActive = false): array
    {
        $builder = $this->orderBy('nama_lengkap', 'ASC');

        if (is_array($role)) {
            $builder->whereIn('role', $role);
        } else {
            $builder->where('role', $role);
        }

        if ($onlyActive) {
            $builder->where('status_akun', 'Aktif');
        }

        return $builder->findAll();
    }

    /**
     * Daftar Dosen Peninjau beserta statistik beban penugasan
     */
    public function getDosenWithStats(): array
    {
        return $this->select("users.*,
            (SELECT COUNT(*) FROM peninjauan_proposal
             WHERE peninjauan_proposal.id_user = users.id_user
               AND peninjauan_proposal.status_penugasan = 'Selesai') AS tugas_selesai,
            (SELECT COUNT(*) FROM peninjauan_proposal
             WHERE peninjauan_proposal.id_user = users.id_user
               AND peninjauan_proposal.status_penugasan = 'Belum Ditinjau') AS tugas_pending")
            ->where('users.role', 'Dosen')
            ->orderBy('users.nama_lengkap', 'ASC')
            ->findAll();
    }

    /**
     * Daftar Dosen Pembimbing beserta perhitungan jumlah bimbingan dan sisa kuota
     */
    public function getPembimbingWithSisaKuota(string $tahunPeriode = '', bool $onlyActive = true): array
    {
        $db = \Config\Database::connect();

        $builder = $db->table('users')
            ->select('users.id_user, users.username, users.email, users.nama_lengkap, users.nip, users.kuota_bimbingan, users.status_akun')
            ->where('users.role', 'Pembimbing')
            ->orderBy('users.nama_lengkap', 'ASC');

        if ($onlyActive) {
            $builder->where('users.status_akun', 'Aktif');
        }

        $pembimbings = $builder->get()->getResultArray();

        $countBuilder = $db->table('kelompok_pkm')
            ->select('id_user, COUNT(*) AS terpakai')
            ->groupBy('id_user');

        if ($tahunPeriode !== '') {
            $countBuilder->where('tahun_periode', $tahunPeriode);
        }

        $countRows = $countBuilder->get()->getResultArray();
        $usageMap  = [];
        foreach ($countRows as $row) {
            $usageMap[(int) $row['id_user']] = (int) $row['terpakai'];
        }

        foreach ($pembimbings as &$p) {
            $kuotaMaks          = (int) ($p['kuota_bimbingan'] ?? 2);
            $terpakai           = $usageMap[(int) $p['id_user']] ?? 0;
            $sisa               = max(0, $kuotaMaks - $terpakai);
            $p['kuota_maks']    = $kuotaMaks;
            $p['jumlah_bimbingan'] = $terpakai;
            $p['sisa_kuota']    = $sisa;
            $p['is_penuh']      = $sisa <= 0;
        }

        return $pembimbings;
    }

    /**
     * Hitung sisa kuota satu Dosen Pembimbing pada periode tertentu
     */
    public function getSinglePembimbingQuota(int $idPembimbing, string $tahunPeriode = '', ?int $excludeKelompokId = null): array
    {
        $pembimbing = $this->where('id_user', $idPembimbing)
                           ->where('role', 'Pembimbing')
                           ->first();

        if (! $pembimbing) {
            return [
                'found'            => false,
                'pembimbing'       => null,
                'kuota_maks'       => 0,
                'jumlah_bimbingan' => 0,
                'sisa_kuota'       => 0,
            ];
        }

        $builder = \Config\Database::connect()->table('kelompok_pkm')
            ->where('id_user', $idPembimbing);

        if ($tahunPeriode !== '') {
            $builder->where('tahun_periode', $tahunPeriode);
        }

        if ($excludeKelompokId !== null) {
            $builder->where('id_kelompok !=', $excludeKelompokId);
        }

        $terpakai  = $builder->countAllResults();
        $kuotaMaks = (int) ($pembimbing['kuota_bimbingan'] ?? 2);
        $sisa      = max(0, $kuotaMaks - $terpakai);

        return [
            'found'            => true,
            'pembimbing'       => $pembimbing,
            'kuota_maks'       => $kuotaMaks,
            'jumlah_bimbingan' => $terpakai,
            'sisa_kuota'       => $sisa,
        ];
    }

    /**
     * Daftar mahasiswa yang tersedia untuk dipilih menjadi anggota kelompok (id_kelompok IS NULL)
     */
    public function getAvailableMahasiswa(?int $excludeUserId = null): array
    {
        $builder = $this->whereIn('role', ['Member', 'Ketua'])
                        ->where('id_kelompok IS NULL', null, false)
                        ->where('status_akun', 'Aktif')
                        ->orderBy('nama_lengkap', 'ASC');

        if ($excludeUserId !== null) {
            $builder->where('id_user !=', $excludeUserId);
        }

        return $builder->findAll();
    }

    /**
     * Seluruh mahasiswa aktif beserta informasi status kelompok (untuk tampilan daftar pemilihan tim)
     */
    public function getAllMahasiswaWithKelompok(?int $excludeUserId = null): array
    {
        $builder = $this->select('users.*, kelompok_pkm.nama_kelompok')
                        ->join('kelompok_pkm', 'kelompok_pkm.id_kelompok = users.id_kelompok', 'left')
                        ->whereIn('users.role', ['Member', 'Ketua'])
                        ->where('users.status_akun', 'Aktif')
                        ->orderBy('CASE WHEN users.id_kelompok IS NULL THEN 0 ELSE 1 END', 'ASC', false)
                        ->orderBy('users.nama_lengkap', 'ASC');

        if ($excludeUserId !== null) {
            $builder->where('users.id_user !=', $excludeUserId);
        }

        return $builder->findAll();
    }

    /**
     * Daftar seluruh anggota dalam satu kelompok PKM
     */
    public function getAnggotaByKelompok(int $idKelompok): array
    {
        return $this->where('id_kelompok', $idKelompok)
                    ->orderBy("CASE WHEN role = 'Ketua' THEN 0 ELSE 1 END", 'ASC', false)
                    ->orderBy('nama_lengkap', 'ASC')
                    ->findAll();
    }

    /**
     * Lepaskan seluruh user dari kelompok tertentu (id_kelompok = NULL, role = 'Member')
     */
    public function resetKelompokUsers(int $idKelompok): bool
    {
        return (bool) $this->where('id_kelompok', $idKelompok)
                           ->set([
                               'id_kelompok' => null,
                               'role'        => 'Member',
                           ])
                           ->update();
    }

    /**
     * Reset password user berdasarkan id_user
     */
    public function resetUserPassword(int $idUser, string $newPassword): bool
    {
        return (bool) $this->update($idUser, [
            'password' => password_hash($newPassword, PASSWORD_BCRYPT),
        ]);
    }
}
