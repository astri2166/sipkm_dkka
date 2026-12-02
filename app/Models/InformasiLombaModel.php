<?php

namespace App\Models;

use CodeIgniter\Model;

class InformasiLombaModel extends Model
{
    protected $table            = 'informasi_lomba';
    protected $primaryKey       = 'id_lomba';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_user',
        'judul_lomba',
        'kategori_lomba',
        'deskripsi_lomba',
        'timeline_mulai',
        'timeline_selesai',
        'poster_banner',
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;
    protected $useTimestamps          = false;

    protected $validationRules = [
        'id_user'          => 'required|is_natural_no_zero',
        'judul_lomba'      => 'required|max_length[200]',
        'kategori_lomba'   => 'required|max_length[100]',
        'deskripsi_lomba'  => 'required',
        'timeline_mulai'   => 'required|valid_date[Y-m-d]',
        'timeline_selesai' => 'required|valid_date[Y-m-d]',
        'poster_banner'    => 'permit_empty|max_length[255]',
    ];

    /**
     * Daftar informasi lomba aktif dengan dukungan pencarian kata kunci & filter kategori
     */
    public function getActiveLomba(string $keyword = '', string $kategori = ''): array
    {
        $builder = $this->select('informasi_lomba.*, users.nama_lengkap AS nama_admin')
                        ->join('users', 'users.id_user = informasi_lomba.id_user', 'left');

        if ($keyword !== '') {
            $builder->groupStart()
                    ->like('informasi_lomba.judul_lomba', $keyword)
                    ->orLike('informasi_lomba.deskripsi_lomba', $keyword)
                    ->orLike('informasi_lomba.kategori_lomba', $keyword)
                    ->groupEnd();
        }

        if ($kategori !== '') {
            $builder->where('informasi_lomba.kategori_lomba', $kategori);
        }

        return $builder->orderBy('informasi_lomba.timeline_mulai', 'DESC')
                       ->orderBy('informasi_lomba.id_lomba', 'DESC')
                       ->findAll();
    }

    /**
     * Daftar kategori lomba unik untuk filter landing page
     */
    public function getKategoriList(): array
    {
        $rows = $this->select('kategori_lomba')
                     ->distinct()
                     ->orderBy('kategori_lomba', 'ASC')
                     ->findAll();

        return array_column($rows, 'kategori_lomba');
    }
}
