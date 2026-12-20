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
        $namaLengkap = SipkmHelper::toTitleCaseName((string) $this->request->getPost('namaLengkap'));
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
    /**
     * Halaman Lupa Kata Sandi (Tahap 1: Cari NIM/NIP -> Tahap 2: Konfirmasi Akun & Input Email -> Tahap 3: Kirim Email SMTP).
     */
    public function forgotPassword()
    {
        if (session()->get('logged_in') || session()->get('isLoggedIn')) {
            return redirect()->to(RoleFilter::dashboardUrlByRole((string) session()->get('role')));
        }

        $pendingAccount = null;
        $pendingUid     = (int) session()->get('reset_pending_uid');
        if ($pendingUid > 0) {
            $u = $this->userModel->findByUserId($pendingUid);
            if ($u && $u['statusAkun'] === 'Aktif') {
                $pendingAccount = [
                    'masked_name'  => $this->maskName((string) $u['namaLengkap']),
                    'masked_email' => $this->maskEmail((string) $u['email']),
                    'identity'     => $u['nim'] ?: ($u['nip'] ?: '-'),
                    'role_label'   => SipkmHelper::roleDisplayLabel((string) $u['role'], ! empty($u['idKelompok'])),
                ];
            } else {
                session()->remove('reset_pending_uid');
            }
        }

        return view('auth/forgot_password', [
            'title'          => 'Lupa Kata Sandi | SIPKM-DKKA',
            'pendingAccount' => $pendingAccount,
        ]);
    }

    /**
     * Tahap 1 Lupa Kata Sandi (POST) — Validasi NIM (10 digit) atau NIP (6 digit) lalu masuk ke tahap konfirmasi akun.
     */
    public function cekAkunReset()
    {
        $rawId  = trim((string) $this->request->getPost('identity'));
        $digits = preg_replace('/\D/', '', $rawId);

        if ($digits === '' || ! in_array(strlen($digits), [6, 10], true)) {
            return redirect()->to(base_url('forgot-password'))
                             ->withInput()
                             ->with('error', 'Masukkan NIM (10 digit) atau NIP (6 digit) yang terdaftar.');
        }

        $user = $this->userModel->findByLoginIdentity($digits);
        if (! $user) {
            return redirect()->to(base_url('forgot-password'))
                             ->withInput()
                             ->with('error', 'Akun dengan NIM/NIP tersebut tidak ditemukan.');
        }

        if ($user['statusAkun'] !== 'Aktif') {
            return redirect()->to(base_url('forgot-password'))
                             ->withInput()
                             ->with('error', 'Akun tersebut sedang Nonaktif. Hubungi Administrator DKKA.');
        }

        session()->set('reset_pending_uid', (int) $user['idUser']);

        return redirect()->to(base_url('forgot-password'));
    }

    /**
     * Batalkan konfirmasi akun reset ("Bukan Saya").
     */
    public function batalReset()
    {
        session()->remove('reset_pending_uid');
        return redirect()->to(base_url('forgot-password'))
                         ->with('success', 'Permintaan pemulihan dibatalkan.');
    }

    /**
     * Tahap 2 Lupa Kata Sandi (POST) — Verifikasi kecocokan Email terdaftar, hasilkan Signed Token HMAC-SHA256 (15 menit) & kirim via Email SMTP.
     */
    public function sendResetToken()
    {
        $pendingUid   = (int) session()->get('reset_pending_uid');
        $confirmEmail = strtolower(trim((string) $this->request->getPost('confirm_email')));

        if ($pendingUid <= 0) {
            return redirect()->to(base_url('forgot-password'))
                             ->with('error', 'Sesi konfirmasi habis. Silakan masukkan kembali NIM atau NIP Anda.');
        }

        if ($confirmEmail === '' || ! filter_var($confirmEmail, FILTER_VALIDATE_EMAIL)) {
            return redirect()->to(base_url('forgot-password'))
                             ->withInput()
                             ->with('error', 'Masukkan alamat email lengkap yang valid untuk verifikasi kepemilikan akun.');
        }

        $user = $this->userModel->findByUserId($pendingUid);
        if (! $user || $user['statusAkun'] !== 'Aktif') {
            session()->remove('reset_pending_uid');
            return redirect()->to(base_url('forgot-password'))
                             ->with('error', 'Akun tidak ditemukan atau sedang nonaktif.');
        }

        if (strtolower(trim((string) $user['email'])) !== $confirmEmail) {
            log_message('warning', '[SECURITY][RESET] Email konfirmasi tidak cocok untuk user #{uid} dari IP {ip}', [
                'uid' => $pendingUid,
                'ip'  => $this->request->getIPAddress(),
            ]);
            return redirect()->to(base_url('forgot-password'))
                             ->withInput()
                             ->with('error', 'Alamat email tidak sesuai dengan email yang terdaftar pada akun ini.');
        }

        $token     = SipkmHelper::generateResetToken($user, 900);
        $verifyUrl = base_url('reset-password/verify?token=' . urlencode($token));
        $rejectUrl = base_url('login?reset=cancelled');

        // Kirim email resmi via SMTP (tidak pernah membocorkan tautan reset di halaman web)
        $emailSent   = false;
        $smtpReady   = false;
        $emailCfg    = config('Email');
        $fromEmail   = $emailCfg->fromEmail !== '' ? $emailCfg->fromEmail : ($emailCfg->SMTPUser !== '' ? $emailCfg->SMTPUser : 'no-reply@dkka.budiluhur.ac.id');
        $fromName    = $emailCfg->fromName !== '' ? $emailCfg->fromName : 'SIPKM-DKKA Universitas Budi Luhur';

        if ($emailCfg->SMTPHost !== '' && $emailCfg->SMTPUser !== '') {
            $smtpReady = true;
            try {
                $mailer = \Config\Services::email();
                $mailer->setTo($user['email']);
                $mailer->setFrom($fromEmail, $fromName);
                $mailer->setSubject('Tautan Atur Ulang Kata Sandi SIPKM-DKKA (Berlaku 15 Menit)');
                $mailer->setMailType('html');
                $mailer->setMessage(view('auth/email_reset_confirmation', [
                    'user'      => $user,
                    'verifyUrl' => $verifyUrl,
                    'rejectUrl' => $rejectUrl,
                ]));
                $emailSent = (bool) $mailer->send(false);
                if (! $emailSent) {
                    log_message('error', '[EMAIL][RESET] Gagal mengirim email reset: ' . strip_tags((string) $mailer->printDebugger(['headers'])));
                }
            } catch (\Throwable $e) {
                log_message('error', '[EMAIL][RESET] Exception SMTP: ' . $e->getMessage());
                $emailSent = false;
            }
        } else {
            log_message('warning', '[EMAIL][RESET] SMTP belum dikonfigurasi di .env sehingga email reset untuk {email} tidak terkirim.', [
                'email' => $user['email'],
            ]);
        }

        session()->remove('reset_pending_uid');

        if (! $smtpReady) {
            return redirect()->to(base_url('forgot-password'))
                             ->with('error', 'Server email (SMTP) belum dikonfigurasi pada file .env. Hubungi Administrator DKKA atau lengkapi pengaturan SMTP agar tautan reset dapat dikirim ke kotak masuk email.');
        }

        if (! $emailSent) {
            return redirect()->to(base_url('forgot-password'))
                             ->with('error', 'Gagal mengirim email pemulihan ke ' . $this->maskEmail((string) $user['email']) . '. Periksa konfigurasi SMTP / koneksi internet lalu coba kembali.');
        }

        return redirect()->to(base_url('forgot-password'))->with('reset_info', [
            'reset_sent_email' => $this->maskEmail((string) $user['email']),
            'reset_nama'       => $user['namaLengkap'],
            'reset_email_ok'   => true,
        ]);
    }

    private function maskName(string $name): string
    {
        $words = preg_split('/\s+/', trim($name)) ?: [];
        $masked = array_map(static function (string $w): string {
            $len = mb_strlen($w);
            if ($len <= 2) {
                return mb_substr($w, 0, 1) . '*';
            }
            return mb_substr($w, 0, 2) . str_repeat('*', min(4, $len - 2));
        }, $words);
        return implode(' ', $masked);
    }

    private function maskEmail(string $email): string
    {
        $parts = explode('@', $email, 2);
        if (count($parts) !== 2) {
            return '***';
        }
        [$local, $domain] = $parts;
        $prefix = substr($local, 0, min(4, strlen($local)));
        return $prefix . str_repeat('*', max(3, strlen($local) - strlen($prefix))) . '@' . $domain;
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
