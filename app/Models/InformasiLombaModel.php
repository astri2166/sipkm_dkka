<?php

namespace App\Models;

use CodeIgniter\Model;

class InformasiLombaModel extends Model
{
    protected $table            = 'informasi_lomba';
    protected $primaryKey       = 'idLomba';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'idAdmin',
        'judulLomba',
        'kategoriLomba',
        'deskripsiLomba',
        'tautanPendaftaran',
        'timelineMulai',
        'timelineSelesai',
        'posterBanner',
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;
    protected $useTimestamps          = false;

    protected $validationRules = [
        'idAdmin'           => 'required|is_natural_no_zero',
        'judulLomba'        => 'required|max_length[100]',
        'kategoriLomba'     => 'required|max_length[30]',
        'deskripsiLomba'    => 'required',
        'tautanPendaftaran' => 'permit_empty|valid_url|max_length[150]',
        'timelineMulai'     => 'required|valid_date[Y-m-d]',
        'timelineSelesai'   => 'required|valid_date[Y-m-d]',
        'posterBanner'      => 'permit_empty|max_length[100]',
    ];

    /**
     * Papan Informasi Lomba Publik: otomatis menyembunyikan lomba yang telah kedaluwarsa (timelineSelesai < hari ini).
     */
    public function getActiveLomba(string $keyword = '', string $kategori = ''): array
    {
        $today   = date('Y-m-d');
        $builder = $this->select('informasi_lomba.*, user.namaLengkap AS namaAdmin')
                        ->join('user', 'user.idUser = informasi_lomba.idAdmin', 'left')
                        ->where('informasi_lomba.timelineSelesai >=', $today);

        if ($keyword !== '') {
            $builder->groupStart()
                    ->like('informasi_lomba.judulLomba', $keyword)
                    ->orLike('informasi_lomba.deskripsiLomba', $keyword)
                    ->orLike('informasi_lomba.kategoriLomba', $keyword)
                    ->groupEnd();
        }

        if ($kategori !== '') {
            $builder->where('informasi_lomba.kategoriLomba', $kategori);
        }

        return $builder->orderBy('informasi_lomba.timelineSelesai', 'ASC')
                       ->orderBy('informasi_lomba.idLomba', 'DESC')
                       ->findAll();
    }

    /**
     * Seluruh informasi lomba untuk Admin DKKA (termasuk yang telah berakhir).
     */
    public function getAllForAdmin(string $keyword = ''): array
    {
        $builder = $this->select('informasi_lomba.*, user.namaLengkap AS namaAdmin')
                        ->join('user', 'user.idUser = informasi_lomba.idAdmin', 'left');

        if ($keyword !== '') {
            $builder->groupStart()
                    ->like('informasi_lomba.judulLomba', $keyword)
                    ->orLike('informasi_lomba.kategoriLomba', $keyword)
                    ->groupEnd();
        }

        return $builder->orderBy('informasi_lomba.timelineSelesai', 'DESC')
                       ->orderBy('informasi_lomba.idLomba', 'DESC')
                       ->findAll();
    }

    /**
     * Daftar kategori lomba aktif untuk strip filter Landing Page.
     */
    public function getKategoriList(bool $onlyActive = true): array
    {
        $builder = $this->select('kategoriLomba')->distinct();
        if ($onlyActive) {
            $builder->where('timelineSelesai >=', date('Y-m-d'));
        }
        $rows = $builder->orderBy('kategoriLomba', 'ASC')->findAll();

        return array_column($rows, 'kategoriLomba');
    }

    /**
     * Memisahkan deskripsi utama dengan daftar Syarat (baris "Syarat:").
     *
     * @return array{ringkasan: string, syarat: string[]}
     */
    public static function parseDeskripsiDanSyarat(string $raw): array
    {
        $parts     = preg_split('/\r?\n\s*Syarat\s*:\s*/iu', trim($raw), 2);
        $ringkasan = trim($parts[0] ?? '');
        $syarat    = [];

        if (! empty($parts[1])) {
            $lines = preg_split('/\r?\n/', trim($parts[1]));
            foreach ($lines as $line) {
                $clean = trim(preg_replace('/^\s*(?:[-*•]|\d+[.)])\s*/', '', $line));
                if ($clean !== '') {
                    $syarat[] = $clean;
                }
            }
        }

        return [
            'ringkasan' => $ringkasan,
            'syarat'    => $syarat,
        ];
    }
}
