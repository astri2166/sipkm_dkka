<?php

namespace App\Controllers;

use App\Filters\RoleFilter;
use App\Models\UserModel;

class AuthController extends BaseController
{
    protected UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    /**
     * Halaman Login (GET)
     */
    public function login()
    {
        if (session()->get('logged_in') || session()->get('isLoggedIn')) {
            return redirect()->to(RoleFilter::dashboardUrlByRole((string) session()->get('role')));
        }

        return view('auth/login');
    }

    /**
     * Verifikasi Kredensial Login ke Tabel users (POST)
     */
    public function verifikasiLogin()
    {
        $rules = [
            'username' => 'required',
            'password' => 'required',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Silakan isi username/email dan password.');
        }

        $loginInput = trim((string) $this->request->getPost('username'));
        $password   = (string) $this->request->getPost('password');

        $user = $this->userModel->findByLogin($loginInput);

        if (! $user || ! password_verify($password, $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Username/Email atau password yang Anda masukkan salah.');
        }

        if ($user['status_akun'] !== 'Aktif') {
            return redirect()->back()->withInput()->with('error', 'Akun Anda berstatus nonaktif. Silakan hubungi Administrator DKKA.');
        }

        $sessionData = [
            'id_user'       => (int) $user['id_user'],
            'username'      => $user['username'],
            'email'         => $user['email'],
            'nama_lengkap'  => $user['nama_lengkap'],
            'role'          => $user['role'],
            'id_kelompok'   => $user['id_kelompok'] ? (int) $user['id_kelompok'] : null,
            'nim'           => $user['nim'],
            'nip'           => $user['nip'],
            'program_studi' => $user['program_studi'],
            'jabatan'       => $user['jabatan'],
            'logged_in'     => true,
            'isLoggedIn'    => true,
        ];

        session()->regenerate(true);
        session()->set($sessionData);
        session()->setFlashdata('success', 'Selamat datang kembali, ' . esc($user['nama_lengkap']) . '!');

        return redirect()->to(RoleFilter::dashboardUrlByRole($user['role']));
    }

    /**
     * Formulir Registrasi Mahasiswa (GET)
     */
    public function register()
    {
        if (session()->get('logged_in') || session()->get('isLoggedIn')) {
            return redirect()->to(RoleFilter::dashboardUrlByRole((string) session()->get('role')));
        }

        return view('auth/register');
    }

    /**
     * Proses Registrasi Mahasiswa Baru (POST)
     * 1x INSERT ke tabel users sesuai peran pilihan (Ketua atau Member), id_kelompok = NULL, tanpa no_whatsapp
     */
    public function prosesRegister()
    {
        $rules = [
            'role'          => 'required|in_list[Ketua,Member]',
            'nim'           => 'required|max_length[20]|is_unique[users.nim]',
            'nama_lengkap'  => 'required|min_length[3]|max_length[100]',
            'program_studi' => 'required|in_list[Teknik Informatika,Sistem Komputer,Sistem Informasi,Ilmu Komunikasi,Design Komunikasi Visual,Hubungan Internasional,Kriminologi,Manajemen,Akuntansi,International Program,Manajemen Bencana,Arsitektur,Teknik Elektro,Pariwisata,Sekretari]',
            'email'         => 'required|valid_email|max_length[100]|is_unique[users.email]',
            'username'      => 'required|min_length[3]|max_length[50]|is_unique[users.username]',
            'password'      => 'required|min_length[6]',
        ];

        $messages = [
            'role'     => [
                'required' => 'Silakan pilih peran pendaftaran (Ketua Kelompok atau Anggota Kelompok).',
                'in_list'  => 'Pilihan peran tidak valid.',
            ],
            'nim'      => ['is_unique' => 'NIM tersebut sudah terdaftar di sistem.'],
            'email'    => ['is_unique' => 'Email tersebut sudah terdaftar di sistem.'],
            'username' => ['is_unique' => 'Username ini sudah dipakai oleh pengguna lain.'],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $roleDipilih = trim((string) $this->request->getPost('role'));

        $inserted = $this->userModel->insert([
            'id_kelompok'     => null,
            'username'        => trim((string) $this->request->getPost('username')),
            'email'           => trim((string) $this->request->getPost('email')),
            'password'        => password_hash((string) $this->request->getPost('password'), PASSWORD_BCRYPT),
            'nama_lengkap'    => trim((string) $this->request->getPost('nama_lengkap')),
            'role'            => $roleDipilih,
            'nim'             => trim((string) $this->request->getPost('nim')),
            'nip'             => null,
            'program_studi'   => trim((string) $this->request->getPost('program_studi')),
            'jabatan'         => null,
            'kuota_bimbingan' => null,
            'status_akun'     => 'Aktif',
        ]);

        if (! $inserted) {
            return redirect()->back()->withInput()->with('error', 'Gagal mendaftarkan akun mahasiswa. Silakan coba lagi.');
        }

        $labelPeran = $roleDipilih === 'Ketua' ? 'Ketua Kelompok' : 'Anggota Kelompok';
        $lanjutan   = $roleDipilih === 'Ketua'
            ? 'Silakan masuk untuk membentuk kelompok PKM dan memilih Dosen Pembimbing.'
            : 'Silakan masuk dan tunggu Ketua Kelompok mengundang NIM Anda ke dalam tim.';

        return redirect()->to(base_url('login'))
                         ->with('success', "Registrasi sebagai {$labelPeran} berhasil! {$lanjutan}");
    }

    /**
     * Halaman Lupa / Reset Password Publik (GET)
     */
    public function resetPassword()
    {
        if (session()->get('logged_in') || session()->get('isLoggedIn')) {
            return redirect()->to(RoleFilter::dashboardUrlByRole((string) session()->get('role')));
        }

        return view('auth/reset_password');
    }

    /**
     * Proses Reset Password via Username, Email, NIM, atau NIP (POST)
     */
    public function prosesResetPassword()
    {
        $rules = [
            'identity'            => 'required',
            'password_baru'       => 'required|min_length[6]',
            'konfirmasi_password' => 'required|matches[password_baru]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $identity = trim((string) $this->request->getPost('identity'));
        $user     = $this->userModel->findByLoginOrIdentifier($identity);

        if (! $user) {
            return redirect()->back()->withInput()->with('error', 'Akun dengan identitas "' . esc($identity) . '" tidak ditemukan.');
        }

        if ($user['status_akun'] !== 'Aktif') {
            return redirect()->back()->withInput()->with('error', 'Akun tersebut sedang nonaktif. Hubungi Administrator DKKA.');
        }

        $this->userModel->resetUserPassword((int) $user['id_user'], (string) $this->request->getPost('password_baru'));

        return redirect()->to(base_url('login'))
                         ->with('success', 'Password akun ' . esc($user['nama_lengkap']) . ' (' . esc($user['role']) . ') berhasil direset!');
    }

    /**
     * Ganti Password untuk Pengguna yang Sedang Login (POST)
     */
    public function ubahPasswordLogin()
    {
        if (! (session()->get('logged_in') || session()->get('isLoggedIn'))) {
            return redirect()->to(base_url('login'));
        }

        $rules = [
            'password_lama'       => 'required',
            'password_baru'       => 'required|min_length[6]',
            'konfirmasi_password' => 'required|matches[password_baru]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->with('error', implode('<br>', $this->validator->getErrors()));
        }

        $idUser = (int) session()->get('id_user');
        $user   = $this->userModel->findByUserId($idUser);

        if (! $user || ! password_verify((string) $this->request->getPost('password_lama'), $user['password'])) {
            return redirect()->back()->with('error', 'Password lama tidak sesuai.');
        }

        $this->userModel->resetUserPassword($idUser, (string) $this->request->getPost('password_baru'));

        return redirect()->back()->with('success', 'Password Anda berhasil diperbarui.');
    }

    /**
     * Logout & Hapus Sesi
     */
    public function logout()
    {
        session()->destroy();
        return redirect()->to(base_url('login'))->with('success', 'Anda telah berhasil keluar dari sistem SIPKM-DKKA.');
    }
}
