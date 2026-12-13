<?php

namespace App\Controllers;

use App\Libraries\SipkmHelper;
use App\Models\InformasiLombaModel;

class HomeController extends BaseController
{
    protected InformasiLombaModel $lombaModel;

    public function __construct()
    {
        $this->lombaModel = new InformasiLombaModel();
    }

    /**
     * Papan Informasi Lomba Publik (Landing Page).
     */
    public function index()
    {
        $keyword  = trim((string) ($this->request->getGet('search') ?? ''));
        $kategori = trim((string) ($this->request->getGet('kategori') ?? ''));

        $data = [
            'title'          => 'Papan Informasi Lomba & PKM | SIPKM-DKKA Universitas Budi Luhur',
            'daftarLomba'    => $this->lombaModel->getActiveLomba($keyword, $kategori),
            'daftarKategori' => $this->lombaModel->getKategoriList(true),
            'keyword'        => $keyword,
            'kategoriAktif'  => $kategori,
            'lang'           => SipkmHelper::getLang(),
        ];

        return view('home/landing', $data);
    }

    /**
     * Rincian Informasi Lomba (mendukung AJAX Drawer maupun fallback halaman penuh).
     */
    public function detailLomba(int $idLomba)
    {
        $lomba = $this->lombaModel->select('informasi_lomba.*, user.namaLengkap AS namaAdmin')
                                  ->join('user', 'user.idUser = informasi_lomba.idAdmin', 'left')
                                  ->where('informasi_lomba.idLomba', $idLomba)
                                  ->first();

        if (! $lomba) {
            if ($this->request->isAJAX()) {
                return $this->response->setStatusCode(404)->setJSON(['error' => 'Informasi lomba tidak ditemukan.']);
            }
            return redirect()->to(base_url('/'))->with('error', 'Informasi lomba tidak ditemukan.');
        }

        $parsed = InformasiLombaModel::parseDeskripsiDanSyarat((string) $lomba['deskripsiLomba']);
        $lomba['ringkasan']    = $parsed['ringkasan'];
        $lomba['syaratList']   = $parsed['syarat'];
        $lomba['posterUrl']    = ! empty($lomba['posterBanner']) ? base_url($lomba['posterBanner']) : null;

        if ($this->request->isAJAX()) {
            return $this->response->setJSON(['lomba' => $lomba]);
        }

        return view('home/detail_lomba', [
            'title' => $lomba['judulLomba'] . ' | SIPKM-DKKA',
            'lomba' => $lomba,
        ]);
    }

    /**
     * Pengalih bahasa dwibahasa (ID / EN) tersinkronisasi di sesi & cookie persisten 30 hari.
     */
    public function setLanguage(string $lang)
    {
        $clean   = strtolower(trim($lang));
        $referer = (string) $this->request->getServer('HTTP_REFERER');
        $target  = $referer !== '' ? $referer : base_url('/');

        if (in_array($clean, ['id', 'en'], true)) {
            session()->set('lang', $clean);
            return redirect()->to($target)->setCookie([
                'name'     => 'sipkm_lang',
                'value'    => $clean,
                'expire'   => 60 * 60 * 24 * 30,
                'path'     => '/',
                'httponly' => false,
                'samesite' => 'Lax',
            ]);
        }

        return redirect()->to($target);
    }
}
