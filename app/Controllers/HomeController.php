<?php

namespace App\Controllers;

use App\Models\InformasiLombaModel;

class HomeController extends BaseController
{
    protected InformasiLombaModel $lombaModel;

    public function __construct()
    {
        $this->lombaModel = new InformasiLombaModel();
    }

    /**
     * Halaman Utama Papan Informasi Lomba Publik (Landing Page)
     */
    public function index()
    {
        $keyword  = trim((string) ($this->request->getGet('search') ?? ''));
        $kategori = trim((string) ($this->request->getGet('kategori') ?? ''));

        $data = [
            'title'           => 'Papan Informasi Lomba & PKM | SIPKM-DKKA Universitas Budi Luhur',
            'daftar_lomba'    => $this->lombaModel->getActiveLomba($keyword, $kategori),
            'daftar_kategori' => $this->lombaModel->getKategoriList(),
            'keyword'         => $keyword,
            'kategori_aktif'  => $kategori,
        ];

        return view('home/landing', $data);
    }

    /**
     * Rincian Informasi Lomba (mendukung halaman maupun AJAX modal)
     */
    public function detailLomba(int $idLomba)
    {
        $lomba = $this->lombaModel->select('informasi_lomba.*, users.nama_lengkap AS nama_admin')
                                  ->join('users', 'users.id_user = informasi_lomba.id_user', 'left')
                                  ->where('informasi_lomba.id_lomba', $idLomba)
                                  ->first();

        if (! $lomba) {
            if ($this->request->isAJAX()) {
                return $this->response->setStatusCode(404)->setJSON(['error' => 'Informasi lomba tidak ditemukan.']);
            }
            return redirect()->to(base_url('/'))->with('error', 'Informasi lomba tidak ditemukan.');
        }

        if ($this->request->isAJAX()) {
            return $this->response->setJSON(['lomba' => $lomba]);
        }

        return view('home/detail_lomba', [
            'title' => $lomba['judul_lomba'] . ' | SIPKM-DKKA',
            'lomba' => $lomba,
        ]);
    }
}
