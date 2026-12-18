<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'user';
    protected $primaryKey       = 'idUser';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'idKelompok',
        'email',
        'password',
        'namaLengkap',
        'role',
        'nim',
        'nip',
        'programStudi',
        'kuotaBimbingan',
        'statusAkun',
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;
    protected $useTimestamps          = false;

    protected $validationRules = [
        'email'          => 'required|valid_email|max_length[60]|is_unique[user.email,idUser,{idUser}]',
        'password'       => 'permit_empty|max_length[60]',
        'namaLengkap'    => 'required|max_length[60]',
        'role'           => 'required|in_list[SuperAdmin,Admin,Dosen,Pembimbing,Ketua,Member]',
        'nim'            => 'permit_empty|max_length[10]|is_unique[user.nim,idUser,{idUser}]',
        'nip'            => 'permit_empty|max_length[6]|is_unique[user.nip,idUser,{idUser}]',
        'programStudi'   => 'permit_empty|max_length[40]',
        'kuotaBimbingan' => 'permit_empty|integer',
        'statusAkun'     => 'required|in_list[Aktif,Nonaktif]',
    ];

    protected $validationMessages = [
        'email' => ['is_unique' => 'Surel (Email) ini sudah terdaftar di sistem.'],
        'nim'   => ['is_unique' => 'NIM ini sudah terdaftar di sistem.'],
        'nip'   => ['is_unique' => 'NIP ini sudah terdaftar di sistem.'],
    ];

    /**
     * Login Pintu Tunggal strictly menggunakan NIM (10 digit) atau NIP (6 digit)
     * dengan Native Prepared Statement (placeholder `?`, data dikirim terpisah dari SQL).
     */
    public function findByLoginIdentity(string $identity): ?array
    {
        $clean = preg_replace('/\D/', '', trim($identity));
        if ($clean === '') {
            return null;
        }

        if (strlen($clean) === 10) {
            $column = 'nim';
        } elseif (strlen($clean) === 6) {
            $column = 'nip';
        } else {
            return null;
        }

        $pQuery = $this->db->prepare(static function ($db) use ($column) {
            $sql = "SELECT * FROM `user` WHERE `{$column}` = ? LIMIT 1";
            return (new \CodeIgniter\Database\Query($db))->setQuery($sql);
        });

        try {
            $result = $pQuery->execute($clean);
            $row    = $result ? $result->getRowArray() : null;
        } finally {
            $pQuery->close();
        }

        return is_array($row) ? $row : null;
    }

    /**
     * Pencarian akun untuk Lupa Kata Sandi berdasarkan Email, NIM, atau NIP
     * menggunakan Native Prepared Statement (placeholder `?`).
     */
    public function findByResetIdentifier(string $identifier): ?array
    {
        $val = trim($identifier);
        if ($val === '') {
            return null;
        }

        $pQuery = $this->db->prepare(static function ($db) {
            $sql = 'SELECT * FROM `user` WHERE `email` = ? OR `nim` = ? OR `nip` = ? LIMIT 1';
            return (new \CodeIgniter\Database\Query($db))->setQuery($sql);
        });

        try {
            $result = $pQuery->execute($val, $val, $val);
            $row    = $result ? $result->getRowArray() : null;
        } finally {
            $pQuery->close();
        }

        return is_array($row) ? $row : null;
    }

    public function findByUserId(int $idUser): ?array
    {
        return $this->where('idUser', $idUser)->first();
    }

    public function findByNim(string $nim): ?array
    {
        return $this->where('nim', trim($nim))->first();
    }

    public function findByNip(string $nip): ?array
    {
        return $this->where('nip', trim($nip))->first();
    }

    /**
     * Daftar user berdasarkan 1 atau beberapa role.
     */
    public function getByRole(string|array $role, bool $onlyActive = false): array
    {
        $builder = $this->orderBy('namaLengkap', 'ASC');

        if (is_array($role)) {
            $builder->whereIn('role', $role);
        } else {
            $builder->where('role', $role);
        }

        if ($onlyActive) {
            $builder->where('statusAkun', 'Aktif');
        }

        return $builder->findAll();
    }

    /**
     * Mahasiswa terdaftar (Aktif) yang belum tergabung ke kelompok manapun (idKelompok IS NULL).
     */
    public function getFreeStudents(string $keyword = ''): array
    {
        $builder = $this->whereIn('role', ['Member', 'Ketua'])
                        ->where('idKelompok', null)
                        ->where('statusAkun', 'Aktif');

        if ($keyword !== '') {
            $builder->groupStart()
                    ->like('namaLengkap', $keyword)
                    ->orLike('nim', $keyword)
                    ->orLike('programStudi', $keyword)
                    ->groupEnd();
        }

        return $builder->orderBy('namaLengkap', 'ASC')->findAll();
    }

    /**
     * Seluruh mahasiswa terdaftar (Aktif) beserta status & nama kelompoknya (yang belum berkelompok di atas).
     */
    public function getAllStudentsWithTeamStatus(): array
    {
        return $this->select('user.idUser, user.idKelompok, user.namaLengkap, user.nim, user.programStudi, user.role, kelompok_pkm.namaKelompok')
                    ->join('kelompok_pkm', 'kelompok_pkm.idKelompok = user.idKelompok', 'left')
                    ->whereIn('user.role', ['Member', 'Ketua'])
                    ->where('user.statusAkun', 'Aktif')
                    ->orderBy('user.idKelompok IS NOT NULL', 'ASC', false)
                    ->orderBy('user.namaLengkap', 'ASC')
                    ->findAll();
    }

    /**
     * Anggota suatu kelompok PKM, diurutkan Ketua paling atas.
     */
    public function getAnggotaByKelompok(int $idKelompok): array
    {
        return $this->where('idKelompok', $idKelompok)
                    ->whereIn('role', ['Ketua', 'Member'])
                    ->orderBy("CASE WHEN role = 'Ketua' THEN 0 ELSE 1 END", 'ASC', false)
                    ->orderBy('namaLengkap', 'ASC')
                    ->findAll();
    }

    /**
     * Hitung jumlah kelompok yang dibimbing oleh 1 Dosen Pembimbing (real-time 3NF).
     */
    public function countBimbinganByPembimbing(int $idPembimbing): int
    {
        return $this->db->table('kelompok_pkm')
                        ->where('idPembimbing', $idPembimbing)
                        ->countAllResults();
    }

    /**
     * Daftar Dosen Pembimbing beserta jumlah kelompok aktif dan sisa kuota secara real-time.
     */
    public function getPembimbingWithKuota(bool $onlyActive = false): array
    {
        $builder = $this->where('role', 'Pembimbing');
        if ($onlyActive) {
            $builder->where('statusAkun', 'Aktif');
        }

        $list = $builder->orderBy('namaLengkap', 'ASC')->findAll();

        $counts = [];
        $rows   = $this->db->table('kelompok_pkm')
                           ->select('idPembimbing, COUNT(*) AS jumlah_dibimbing')
                           ->groupBy('idPembimbing')
                           ->get()
                           ->getResultArray();

        foreach ($rows as $row) {
            $counts[(int) $row['idPembimbing']] = (int) $row['jumlah_dibimbing'];
        }

        foreach ($list as &$pembimbing) {
            $idUser     = (int) $pembimbing['idUser'];
            $kuotaMaks  = max(0, (int) ($pembimbing['kuotaBimbingan'] ?? 2));
            $terpakai   = $counts[$idUser] ?? 0;

            $pembimbing['kuotaBimbingan']   = $kuotaMaks;
            $pembimbing['jumlah_dibimbing'] = $terpakai;
            $pembimbing['sisa_kuota']       = max(0, $kuotaMaks - $terpakai);
        }

        return $list;
    }

    /**
     * Daftar Dosen Peninjau beserta statistik penugasan review.
     */
    public function getPeninjauWithStatistik(bool $onlyActive = false): array
    {
        $builder = $this->where('role', 'Dosen');
        if ($onlyActive) {
            $builder->where('statusAkun', 'Aktif');
        }

        $list = $builder->orderBy('namaLengkap', 'ASC')->findAll();

        $stats = [];
        $rows  = $this->db->table('peninjauan_proposal')
                          ->select("idPeninjau,
                                    COUNT(*) AS total_tugas,
                                    SUM(CASE WHEN statusPenugasan = 'Selesai' THEN 1 ELSE 0 END) AS total_selesai,
                                    SUM(CASE WHEN statusPenugasan = 'Belum Ditinjau' THEN 1 ELSE 0 END) AS total_pending")
                          ->groupBy('idPeninjau')
                          ->get()
                          ->getResultArray();

        foreach ($rows as $row) {
            $stats[(int) $row['idPeninjau']] = $row;
        }

        foreach ($list as &$dosen) {
            $st = $stats[(int) $dosen['idUser']] ?? null;
            $dosen['total_tugas']   = $st ? (int) $st['total_tugas'] : 0;
            $dosen['total_selesai'] = $st ? (int) $st['total_selesai'] : 0;
            $dosen['total_pending'] = $st ? (int) $st['total_pending'] : 0;
        }

        return $list;
    }
}
