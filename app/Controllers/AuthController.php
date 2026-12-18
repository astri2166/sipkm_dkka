<?php

namespace App\Controllers;

use App\Filters\RoleFilter;
use App\Libraries\SipkmHelper;
use App\Models\UserModel;

class AuthController extends BaseController
{
    protected UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    /**
     * Halaman Masuk (GET)
     */
    public function login()
    {
        if (session()->get('logged_in') || session()->get('isLoggedIn')) {
            return redirect()->to(RoleFilter::dashboardUrlByRole((string) session()->get('role')));
        }

        return view('auth/login', ['title' => 'Masuk Portal | SIPKM-DKKA']);
    }

    /**
     * Verifikasi Login Pintu Tunggal: strictly NIM (10 digit) atau NIP (6 digit) + Kata Sandi.
     * Jika valid langsung diarahkan ke dasbor peran tanpa notifikasi tambahan.
     */
    public function verifikasiLogin()
    {
        $identityRaw = trim((string) ($this->request->getPost('identity') ?? $this->request->getPost('username') ?? ''));
        $password    = (string) $this->request->getPost('password');
        $cleanDigits = preg_replace('/\D/', '', $identityRaw);

        if ($cleanDigits === '' || $password === '') {
            return redirect()->back()->withInput()->with('error', 'Masukkan NIM (10 digit) atau NIP (6 digit) beserta Kata Sandi.');
        }

        if (! in_array(strlen($cleanDigits), [6, 10], true)) {
            return redirect()->back()->withInput()->with('error', 'Identitas masuk hanya menerima NIM (10 digit) atau NIP (6 digit).');
        }

        $user = $this->userModel->findByLoginIdentity($cleanDigits);
        if (! $user || ! password_verify($password, $user['password'])) {
            log_message('warning', '[SECURITY][AUTH] Gagal login dari IP {ip} untuk identitas {id}', [
                'ip' => $this->request->getIPAddress(),
                'id' => substr($cleanDigits, 0, 4) . '******',
            ]);
            return redirect()->back()->withInput()->with('error', 'NIM/NIP atau Kata Sandi yang Anda masukkan salah.');
        }

        if ($user['statusAkun'] !== 'Aktif') {
            return redirect()->back()->withInput()->with('error', 'Akun Anda berstatus Nonaktif. Hubungi Administrator DKKA.');
        }

        $activeLang = SipkmHelper::getLang();
        $sessionData = [
            'idUser'       => (int) $user['idUser'],
            'email'        => $user['email'],
            'namaLengkap'  => $user['namaLengkap'],
            'role'         => $user['role'],
            'idKelompok'   => $user['idKelompok'] !== null ? (int) $user['idKelompok'] : null,
            'nim'          => $user['nim'],
            'nip'          => $user['nip'],
            'programStudi' => $user['programStudi'],
            'lang'         => $activeLang,
            'logged_in'    => true,
            'isLoggedIn'   => true,
        ];

        session()->regenerate(true);
        session()->set($sessionData);

        // Langsung arahkan ke dasbor peran tanpa notifikasi tambahan
        return redirect()->to(RoleFilter::dashboardUrlByRole($user['role']));
    }

    /**
     * Halaman Registrasi Mahasiswa (GET)
     */
    public function register()
    {
        if (session()->get('logged_in') || session()->get('isLoggedIn')) {
            return redirect()->to(RoleFilter::dashboardUrlByRole((string) session()->get('role')));
        }

        return view('auth/register', [
            'title'     => 'Daftar Akun Mahasiswa | SIPKM-DKKA',
            'prodi_map' => SipkmHelper::PRODI_MAP,
        ]);
    }

    /**
     * API JSON Parsing NIM 10 digit UBL real-time (dipanggil form Register & admin).
     */
    public function parseNimApi()
    {
        $nim    = trim((string) ($this->request->getGet('nim') ?? $this->request->getPost('nim') ?? ''));
        $parsed = SipkmHelper::parseNimUbl($nim);

        return $this->response->setJSON($parsed);
    }

    /**
     * Proses Registrasi Mahasiswa Baru (POST).
     * Otomatis mem-parsing Angkatan & Program Studi dari 10 digit NIM.
     * Mahasiswa baru selalu mendapat role = 'Member' dan idKelompok = NULL.
     */
    public function prosesRegister()
    {
        $nim         = preg_replace('/\D/', '', trim((string) $this->request->getPost('nim')));
        $namaLengkap = trim((string) $this->request->getPost('namaLengkap'));
        $email       = trim((string) $this->request->getPost('email'));
        $password    = (string) $this->request->getPost('password');

        $parsed = SipkmHelper::parseNimUbl($nim);
        if (! $parsed['valid']) {
            return redirect()->back()->withInput()->with('error', (string) $parsed['error']);
        }

        $expectedEmail = $nim . '@student.budiluhur.ac.id';
        if (strtolower($email) !== strtolower($expectedEmail)) {
            $errMsg = SipkmHelper::getLang() === 'en'
                ? "Student email must exactly match your NIM: {$expectedEmail}."
                : "Surel mahasiswa wajib sama persis dengan NIM Anda: {$expectedEmail}.";
            return redirect()->back()->withInput()->with('error', $errMsg);
        }

        $pwCheck = SipkmHelper::validatePasswordStrength($password);
        if (! $pwCheck['valid']) {
            return redirect()->back()->withInput()->with('error', implode(' ', $pwCheck['errors']));
        }

        $rules = [
            'nim'         => 'required|exact_length[10]|is_unique[user.nim]',
            'namaLengkap' => 'required|min_length[3]|max_length[60]',
            'email'       => 'required|valid_email|max_length[60]|is_unique[user.email]',
        ];

        $messages = [
            'nim'   => ['is_unique' => 'NIM ini sudah terdaftar di sistem SIPKM-DKKA.'],
            'email' => ['is_unique' => 'Surel (Email) ini sudah terdaftar di sistem SIPKM-DKKA.'],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $inserted = $this->userModel->insert([
            'idKelompok'     => null,
            'email'          => $email,
            'password'       => password_hash($password, PASSWORD_BCRYPT),
            'namaLengkap'    => $namaLengkap,
            'role'           => 'Member',
            'nim'            => $nim,
            'nip'            => null,
            'programStudi'   => $parsed['programStudi'],
            'kuotaBimbingan' => null,
            'statusAkun'     => 'Aktif',
        ]);

        if (! $inserted) {
            return redirect()->back()->withInput()->with('error', 'Gagal mendaftarkan akun mahasiswa. Silakan coba lagi.');
        }

        return redirect()->to(base_url('login'))
                         ->with('success', 'Registrasi berhasil! Silakan masuk menggunakan NIM ' . esc($nim) . ' (' . esc($parsed['programStudi']) . ') untuk mendaftarkan kelompok PKM.');
    }

    /**
     * Langkah 1 Lupa Kata Sandi (GET) — Menampilkan form input Email/NIM/NIP.
     */
    public function forgotPassword()
    {
        if (session()->get('logged_in') || session()->get('isLoggedIn')) {
            return redirect()->to(RoleFilter::dashboardUrlByRole((string) session()->get('role')));
        }

        return view('auth/forgot_password', [
            'title' => 'Lupa Kata Sandi | SIPKM-DKKA',
        ]);
    }

    /**
     * Langkah 2 Lupa Kata Sandi (POST) — Hasilkan Signed Token HMAC-SHA256 (15 menit) & kirim email konfirmasi.
     */
    public function sendResetToken()
    {
        $identifier = trim((string) $this->request->getPost('identity'));
        if ($identifier === '') {
            return redirect()->back()->withInput()->with('error', 'Masukkan Surel, NIM, atau NIP terdaftar Anda.');
        }

        $user = $this->userModel->findByResetIdentifier($identifier);
        if (! $user) {
            return redirect()->back()->withInput()->with('error', 'Akun dengan identitas tersebut tidak ditemukan.');
        }

        if ($user['statusAkun'] !== 'Aktif') {
            return redirect()->back()->withInput()->with('error', 'Akun tersebut sedang Nonaktif. Hubungi Administrator DKKA.');
        }

        $token     = SipkmHelper::generateResetToken($user, 900);
        $verifyUrl = base_url('reset-password/verify?token=' . urlencode($token));
        $rejectUrl = base_url('login?reset=cancelled');

        // Kirim surel konfirmasi dengan tombol "Ya, Ini Saya — Ubah Sandi" / "Bukan Saya"
        $emailSent = false;
        $emailCfg  = config('Email');
        if ($emailCfg->SMTPHost !== '' || ENVIRONMENT === 'production') {
            try {
                $mailer = \Config\Services::email();
                $mailer->setTo($user['email']);
                $mailer->setFrom('no-reply@dkka.budiluhur.ac.id', 'SIPKM-DKKA Universitas Budi Luhur');
                $mailer->setSubject('Konfirmasi Atur Ulang Kata Sandi SIPKM-DKKA (Berlaku 15 Menit)');
                $mailer->setMailType('html');
                $mailer->setMessage(view('auth/email_reset_confirmation', [
                    'user'      => $user,
                    'verifyUrl' => $verifyUrl,
                    'rejectUrl' => $rejectUrl,
                ]));
                $emailSent = @$mailer->send(false);
            } catch (\Throwable $e) {
                $emailSent = false;
            }
        }

        $flashData = [
            'reset_sent_email' => $user['email'],
            'reset_nama'       => $user['namaLengkap'],
            'reset_email_ok'   => $emailSent,
        ];

        // Pada lingkungan pengembangan lokal tanpa SMTP aktif, tampilkan tautan konfirmasi uji langsung
        if (ENVIRONMENT !== 'production') {
            $flashData['dev_verify_url'] = $verifyUrl;
            $flashData['dev_reject_url'] = $rejectUrl;
        }

        return redirect()->to(base_url('forgot-password'))->with('reset_info', $flashData);
    }

    /**
     * Langkah 3 Lupa Kata Sandi (GET) — Verifikasi Signed Token HMAC-SHA256 & tampilkan form Kata Sandi baru.
     */
    public function verifyResetToken()
    {
        $token = trim((string) ($this->request->getGet('token') ?? $this->request->getPost('token') ?? ''));
        $check = SipkmHelper::verifyResetToken($token, fn (int $uid) => $this->userModel->findByUserId($uid));

        if (! $check['valid']) {
            return redirect()->to(base_url('forgot-password'))->with('error', (string) $check['error']);
        }

        return view('auth/reset_password_form', [
            'title' => 'Atur Ulang Kata Sandi | SIPKM-DKKA',
            'token' => $token,
            'user'  => $check['user'],
        ]);
    }

    /**
     * Langkah 3B Lupa Kata Sandi (POST) — Simpan Kata Sandi baru setelah token tervalidasi.
     */
    public function completePasswordReset()
    {
        $token       = trim((string) $this->request->getPost('token'));
        $newPassword = (string) $this->request->getPost('password_baru');

        $check = SipkmHelper::verifyResetToken($token, fn (int $uid) => $this->userModel->findByUserId($uid));
        if (! $check['valid']) {
            return redirect()->to(base_url('forgot-password'))->with('error', (string) $check['error']);
        }

        $pwCheck = SipkmHelper::validatePasswordStrength($newPassword);
        if (! $pwCheck['valid']) {
            return redirect()->back()->with('error', implode(' ', $pwCheck['errors']));
        }

        $user = $check['user'];
        $this->userModel->skipValidation(true)->update((int) $user['idUser'], [
            'password' => password_hash($newPassword, PASSWORD_BCRYPT),
        ]);

        return redirect()->to(base_url('login'))
                         ->with('success', 'Kata sandi akun ' . esc($user['namaLengkap']) . ' berhasil diubah. Silakan masuk dengan kata sandi baru.');
    }

    /**
     * Ubah Kata Sandi untuk pengguna yang sudah masuk (POST).
     */
    public function ubahPasswordLogin()
    {
        if (! (session()->get('logged_in') || session()->get('isLoggedIn'))) {
            return redirect()->to(base_url('login'));
        }

        $idUser      = (int) session()->get('idUser');
        $oldPassword = (string) $this->request->getPost('password_lama');
        $newPassword = (string) $this->request->getPost('password_baru');

        $user = $this->userModel->findByUserId($idUser);
        if (! $user || ! password_verify($oldPassword, $user['password'])) {
            return redirect()->back()->with('error', 'Kata sandi lama tidak sesuai.');
        }

        $pwCheck = SipkmHelper::validatePasswordStrength($newPassword);
        if (! $pwCheck['valid']) {
            return redirect()->back()->with('error', implode(' ', $pwCheck['errors']));
        }

        $this->userModel->skipValidation(true)->update($idUser, [
            'password' => password_hash($newPassword, PASSWORD_BCRYPT),
        ]);

        return redirect()->back()->with('success', 'Kata sandi Anda berhasil diperbarui.');
    }

    /**
     * Keluar & Hapus Sesi (tetap mempertahankan preferensi bahasa ID/EN pengguna)
     */
    public function logout()
    {
        $activeLang = SipkmHelper::getLang();
        session()->destroy();
        $msg = $activeLang === 'en'
            ? 'You have successfully signed out of the SIPKM-DKKA portal.'
            : 'Anda telah berhasil keluar dari portal SIPKM-DKKA.';

        return redirect()->to(base_url('login'))->setCookie([
            'name'     => 'sipkm_lang',
            'value'    => $activeLang,
            'expire'   => 60 * 60 * 24 * 30,
            'path'     => '/',
            'httponly' => false,
            'samesite' => 'Lax',
        ])->with('success', $msg);
    }
}
