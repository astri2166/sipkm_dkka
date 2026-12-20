<?php

namespace App\Libraries;

class SipkmHelper
{
    /**
     * Peta Kode Program Studi Resmi Universitas Budi Luhur (Digit 3-4 NIM 10 digit).
     */
    public const PRODI_MAP = [
        '11' => 'Teknik Informatika',
        '12' => 'Sistem Informasi',
        '13' => 'Sistem Komputer',
        '31' => 'S1 Manajemen',
        '32' => 'S1 Akuntansi',
        '33' => 'D3 Sekretari (ASTRI)',
        '34' => 'S1 Manajemen Bencana',
        '35' => 'S1 Pariwisata',
        '42' => 'S1 Hubungan Internasional',
        '43' => 'S1 Kriminologi',
        '51' => 'S1 Arsitektur',
        '52' => 'S1 Teknik Elektro',
        '71' => 'S1 Ilmu Komunikasi',
        '72' => 'S1 Desain Komunikasi Visual',
    ];

    /**
     * Parse NIM 10 digit Universitas Budi Luhur:
     * Digit 1-2 = Tahun Masuk / Angkatan (20XX)
     * Digit 3-4 = Kode Program Studi resmi UBL (14 Prodi)
     *
     * @return array{valid: bool, nim: string, angkatan: ?string, kodeProdi: ?string, programStudi: ?string, error: ?string}
     */
    public static function parseNimUbl(string $nim): array
    {
        $clean = preg_replace('/\s+/', '', trim($nim));
        if (! preg_match('/^\d{10}$/', $clean)) {
            return [
                'valid'        => false,
                'nim'          => $clean,
                'angkatan'     => null,
                'kodeProdi'    => null,
                'programStudi' => null,
                'error'        => 'NIM wajib terdiri dari tepat 10 digit angka.',
            ];
        }

        $tahun2Digit  = substr($clean, 0, 2);
        $kodeProdi    = substr($clean, 2, 2);
        $programStudi = self::PRODI_MAP[$kodeProdi] ?? null;

        if ($programStudi === null) {
            return [
                'valid'        => false,
                'nim'          => $clean,
                'angkatan'     => null,
                'kodeProdi'    => $kodeProdi,
                'programStudi' => null,
                'error'        => "Kode Program Studi ({$kodeProdi}) tidak dikenali di sistem Universitas Budi Luhur.",
            ];
        }

        return [
            'valid'        => true,
            'nim'          => $clean,
            'angkatan'     => '20' . $tahun2Digit,
            'kodeProdi'    => $kodeProdi,
            'programStudi' => $programStudi,
            'error'        => null,
        ];
    }

    /**
     * Validasi ketat 4 aturan kekuatan Kata Sandi:
     * Min 8 karakter, 1 huruf kapital, 1 angka, 1 simbol.
     */
    public static function validatePasswordStrength(string $password): array
    {
        $errors = [];
        if (strlen($password) < 8) {
            $errors[] = 'Kata sandi minimal terdiri dari 8 karakter.';
        }
        if (! preg_match('/[A-Z]/', $password)) {
            $errors[] = 'Kata sandi harus mengandung minimal 1 huruf kapital (A-Z).';
        }
        if (! preg_match('/[0-9]/', $password)) {
            $errors[] = 'Kata sandi harus mengandung minimal 1 angka (0-9).';
        }
        if (! preg_match('/[^A-Za-z0-9]/', $password)) {
            $errors[] = 'Kata sandi harus mengandung minimal 1 simbol karakter khusus.';
        }

        return [
            'valid'  => empty($errors),
            'errors' => $errors,
        ];
    }

    /**
     * Standarisasi penulisan Nama Lengkap (Title Case) dengan tetap menjaga gelar akademik bertitik (S.Kom., M.T.I., Dr., dll.).
     */
    public static function toTitleCaseName(string $name): string
    {
        $clean = preg_replace('/\s+/', ' ', trim($name));
        if ($clean === '') {
            return '';
        }

        $tokens = explode(' ', $clean);
        $formatted = array_map(static function (string $word): string {
            // Jika mengandung titik (gelar seperti S.Kom., M.T.I., Ph.D., Dr.)
            if (str_contains($word, '.')) {
                $parts = explode('.', $word);
                $parts = array_map(static function (string $seg): string {
                    if ($seg === '') {
                        return '';
                    }
                    // Pertahankan singkatan huruf kapital murni 2-3 huruf seperti TI, SI, SE, MT, MM
                    if (preg_match('/^[A-Z]{2,3}$/', $seg)) {
                        return $seg;
                    }
                    return mb_strtoupper(mb_substr($seg, 0, 1, 'UTF-8'), 'UTF-8')
                         . mb_strtolower(mb_substr($seg, 1, null, 'UTF-8'), 'UTF-8');
                }, $parts);
                return implode('.', $parts);
            }

            // Jika dipisahkan tanda koma di akhir (mis. "Santoso,")
            $suffix = '';
            if (str_ends_with($word, ',')) {
                $suffix = ',';
                $word   = substr($word, 0, -1);
            }
            if ($word === '') {
                return $suffix;
            }
            $titled = mb_strtoupper(mb_substr($word, 0, 1, 'UTF-8'), 'UTF-8')
                    . mb_strtolower(mb_substr($word, 1, null, 'UTF-8'), 'UTF-8');
            return $titled . $suffix;
        }, $tokens);

        return implode(' ', $formatted);
    }

    /**
     * Validasi ketat komposisi Kelompok PKM (termasuk Ketua + Anggota):
     * (a) Total tim minimal 3 orang (1 Ketua + 2 Anggota) dan maksimal 5 orang (1 Ketua + 4 Anggota).
     * (b) Wajib terdiri dari minimal 2 Program Studi berbeda.
     * (c) Wajib terdiri dari minimal 2 Angkatan berbeda (diperiksa otomatis dari 2 digit awal NIM).
     *
     * @param array<int, array<string, mixed>> $membersBaris Daftar lengkap baris user (1 Ketua + N Anggota).
     * @return array{valid: bool, errors: string[], prodiList: string[], angkatanCounts: array<string, int>}
     */
    public static function validateKomposisiKelompok(array $membersBaris): array
    {
        $errors         = [];
        $uniqueIds      = [];
        $prodiSet       = [];
        $angkatanCounts = [];

        foreach ($membersBaris as $m) {
            $idUser = (int) ($m['idUser'] ?? 0);
            if ($idUser <= 0 || in_array($idUser, $uniqueIds, true)) {
                $errors[] = 'Terdapat duplikasi mahasiswa dalam komposisi kelompok atau akun tidak ditemukan.';
                continue;
            }
            $uniqueIds[] = $idUser;

            $nim    = trim((string) ($m['nim'] ?? ''));
            $parsed = self::parseNimUbl($nim);
            $prodi  = trim((string) ($m['programStudi'] ?? ($parsed['programStudi'] ?? '')));

            if ($prodi !== '') {
                $prodiSet[$prodi] = true;
            }

            $angkatan = $parsed['angkatan'] ?? (strlen($nim) >= 2 ? '20' . substr($nim, 0, 2) : 'Unknown');
            $angkatanCounts[$angkatan] = ($angkatanCounts[$angkatan] ?? 0) + 1;
        }

        $total = count($uniqueIds);
        if ($total < 3 || $total > 5) {
            $errors[] = "Total anggota tim wajib 3 sampai 5 orang (1 Ketua + 2 s.d. 4 Anggota). Terdeteksi: {$total} orang.";
        }

        $prodiCount = count($prodiSet);
        if ($prodiCount < 2) {
            $errors[] = "Kelompok wajib terdiri dari minimal 2 Program Studi yang berbeda. Saat ini baru {$prodiCount} Program Studi.";
        }

        $angkatanCount = count($angkatanCounts);
        if ($angkatanCount < 2) {
            $errors[] = "Kelompok wajib terdiri dari minimal 2 Angkatan berbeda (berdasarkan 2 digit awal NIM). Saat ini baru {$angkatanCount} Angkatan.";
        }

        return [
            'valid'          => empty($errors),
            'errors'         => array_values(array_unique($errors)),
            'prodiList'      => array_keys($prodiSet),
            'angkatanCounts' => $angkatanCounts,
        ];
    }

    private static function hmacSecret(): string
    {
        $fromEnv = function_exists('env') ? env('encryption.key') : ($_ENV['encryption.key'] ?? getenv('encryption.key'));
        return (string) ($fromEnv ?: 'sipkm-dkka-ubl-hmac-fallback-key-2026');
    }

    /**
     * Menghasilkan Signed Token HMAC-SHA256 stateless untuk Lupa Kata Sandi (masa berlaku 15 menit).
     */
    public static function generateResetToken(array $user, int $ttlSeconds = 900): string
    {
        $secret = self::hmacSecret();
        $payload = [
            'uid' => (int) $user['idUser'],
            'exp' => time() + $ttlSeconds,
            'fp'  => substr(hash('sha256', (string) $user['password']), 0, 16),
        ];

        $b64 = self::base64UrlEncode((string) json_encode($payload));
        $sig = self::base64UrlEncode(hash_hmac('sha256', $b64, $secret, true));

        return $b64 . '.' . $sig;
    }

    /**
     * Verifikasi Signed Token HMAC-SHA256 stateless.
     *
     * @param callable(int): ?array $findUserCallback
     * @return array{valid: bool, user: ?array, error: ?string}
     */
    public static function verifyResetToken(string $token, callable $findUserCallback): array
    {
        $parts = explode('.', trim($token), 2);
        if (count($parts) !== 2) {
            return ['valid' => false, 'user' => null, 'error' => 'Format token pemulihan tidak valid.'];
        }

        [$b64, $sigProvided] = $parts;
        $secret       = self::hmacSecret();
        $sigExpected  = self::base64UrlEncode(hash_hmac('sha256', $b64, $secret, true));

        if (! hash_equals($sigExpected, $sigProvided)) {
            return ['valid' => false, 'user' => null, 'error' => 'Tanda tangan digital token tidak valid.'];
        }

        $json = self::base64UrlDecode($b64);
        $data = json_decode($json, true);
        if (! is_array($data) || empty($data['uid']) || empty($data['exp']) || empty($data['fp'])) {
            return ['valid' => false, 'user' => null, 'error' => 'Muatan token pemulihan rusak.'];
        }

        if ((int) $data['exp'] < time()) {
            return ['valid' => false, 'user' => null, 'error' => 'Tautan pemulihan telah kedaluwarsa (melebihi 15 menit).'];
        }

        $user = $findUserCallback((int) $data['uid']);
        if (! $user) {
            return ['valid' => false, 'user' => null, 'error' => 'Akun pengguna tidak ditemukan.'];
        }

        $currentFp = substr(hash('sha256', (string) $user['password']), 0, 16);
        if (! hash_equals($currentFp, (string) $data['fp'])) {
            return ['valid' => false, 'user' => null, 'error' => 'Tautan pemulihan sudah pernah digunakan sebelumnya.'];
        }

        return ['valid' => true, 'user' => $user, 'error' => null];
    }

    /**
     * Simpan gambar tanda tangan digital dari Data URL Canvas PNG (<= 1.5 MB) ke public/assets/uploads/ttd/.
     */
    public static function saveCanvasSignature(string $dataUrl, string $prefix = 'ttd'): ?string
    {
        $raw = trim($dataUrl);
        if (! preg_match('#^data:image/(png|jpeg|jpg|webp);base64,(.+)$#is', $raw, $m)) {
            return null;
        }

        $ext    = strtolower($m[1]) === 'jpeg' ? 'jpg' : strtolower($m[1]);
        $binary = base64_decode($m[2], true);
        if ($binary === false || strlen($binary) < 100 || strlen($binary) > 1572864) {
            return null;
        }

        $dir = FCPATH . 'assets/uploads/ttd/';
        if (! is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }

        $safePrefix = preg_replace('/[^a-z0-9_-]/i', '', $prefix);
        $fileName   = $safePrefix . '_' . date('YmdHis') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $fullPath   = $dir . $fileName;

        if (@file_put_contents($fullPath, $binary) === false) {
            return null;
        }

        return 'assets/uploads/ttd/' . $fileName;
    }

    /**
     * Label peran ramah pengguna (Mahasiswa untuk Member tanpa mengubah ENUM DB).
     */
    public static function roleDisplayLabel(string $role, bool $inTeamList = false, ?string $lang = null): string
    {
        $l = $lang ?? self::getLang();
        if ($l === 'en') {
            return match ($role) {
                'SuperAdmin' => 'DKKA Super Admin',
                'Admin'      => 'DKKA Admin',
                'Dosen'      => 'Reviewer Lecturer',
                'Pembimbing' => 'Advisor Lecturer',
                'Ketua'      => 'Team Leader',
                'Member'     => $inTeamList ? 'Member' : 'Student',
                default      => $role,
            };
        }

        return match ($role) {
            'SuperAdmin' => 'Super Admin DKKA',
            'Admin'      => 'Admin DKKA',
            'Dosen'      => 'Dosen Peninjau',
            'Pembimbing' => 'Dosen Pembimbing',
            'Ketua'      => 'Ketua Kelompok',
            'Member'     => $inTeamList ? 'Anggota' : 'Mahasiswa',
            default      => $role,
        };
    }

    /**
     * Bahasa UI aktif ('id' atau 'en'), tersinkronisasi antara session & cookie persisten.
     */
    public static function getLang(): string
    {
        $sessionLang = function_exists('session') ? session()->get('lang') : null;
        if (in_array($sessionLang, ['id', 'en'], true)) {
            return $sessionLang;
        }

        $cookieLang = $_COOKIE['sipkm_lang'] ?? null;
        if (in_array($cookieLang, ['id', 'en'], true)) {
            if (function_exists('session')) {
                session()->set('lang', $cookieLang);
            }
            return $cookieLang;
        }

        return 'id';
    }

    /**
     * Kamus terjemahan dwibahasa (ID / EN) untuk seluruh halaman publik, autentikasi & app shell.
     */
    public static function t(string $key, ?string $lang = null): string
    {
        $l = $lang ?? self::getLang();
        $dict = [
            'id' => [
                'dashboard'              => 'Dasbor',
                'lomba_board'            => 'Papan Informasi Lomba',
                'login'                  => 'Masuk',
                'register'               => 'Daftar Akun',
                'logout'                 => 'Keluar',
                'hero_badge'             => 'Direktorat Kemahasiswaan dan Karir Alumni · UBL',
                'hero_title'             => 'Sistem Informasi Pengelolaan PKM & Papan Informasi Lomba',
                'hero_subtitle'          => 'Portal terpadu pembinaan Program Kreativitas Mahasiswa (PKM), bimbingan daring, peninjauan proposal, pengesahan tanda tangan digital, serta informasi kompetisi nasional dan internasional Universitas Budi Luhur.',
                'cta_portal'             => 'Masuk ke Portal PKM',
                'cta_explore'            => 'Jelajahi Papan Lomba',
                'hero_open_label'        => 'Lomba Aktif Terbuka',
                'hero_competitions'      => 'Kompetisi',
                'hero_ready_badge'       => 'Siap Didaftarkan',
                'lomba_heading'          => 'Papan Informasi Lomba Aktif',
                'lomba_sub'              => 'Klik kartu lomba untuk membaca ketentuan, tenggat pendaftaran, tautan resmi, dan QR Code pendaftaran.',
                'search_lomba'           => 'Cari judul lomba, penyelenggara, atau kata kunci...',
                'search_btn'             => 'Cari',
                'all_categories'         => 'Semua Kategori',
                'lomba_empty_title'      => 'Belum ada informasi lomba aktif yang sesuai pencarian Anda.',
                'lomba_empty_sub'        => 'Coba kata kunci atau kategori lain.',
                'days_left'              => 'Sisa',
                'days_unit'              => 'Hari',
                'until_short'            => 's.d.',
                'view_detail'            => 'Lihat Detail',
                'loading_detail'         => 'Memuat detail lomba...',
                'active_period'          => 'Periode Pendaftaran',
                'period_label'           => 'Periode',
                'requirements'           => 'Syarat & Ketentuan',
                'register_link'          => 'Buka Tautan Pendaftaran Resmi',
                'scan_qr'                => 'Pindai QR untuk membuka tautan',
                'back_to_board'          => 'Kembali ke Papan Lomba',
                'footer_copy'            => 'Direktorat Kemahasiswaan dan Karir Alumni (DKKA) · Universitas Budi Luhur',
                // Auth: Login
                'login_page_title'       => 'Masuk Portal | SIPKM-DKKA',
                'login_badge'            => 'Portal Pintu Tunggal (Single-Door Auth)',
                'login_left_title'       => 'Masuk Portal PKM & Pembinaan DKKA',
                'login_left_desc'        => 'Gunakan <strong>NIM (10 digit)</strong> untuk Mahasiswa/Ketua Kelompok atau <strong>NIP (6 digit)</strong> untuk Dosen Pembimbing, Dosen Peninjau, Admin DKKA, dan Super Admin.',
                'login_form_title'       => 'Masuk ke Akun Anda',
                'login_form_sub'         => 'Masukkan nomor induk resmi dan kata sandi Anda.',
                'login_id_label'         => 'NIM (10 Digit) atau NIP (6 Digit)',
                'login_id_placeholder'   => 'Contoh: 2412500401 atau 100001',
                'login_id_hint'          => 'Ketik tepat 10 digit NIM Mahasiswa atau 6 digit NIP Dosen/Admin.',
                'login_id_nim_ok'        => 'Terdeteksi format NIM Mahasiswa (10 digit).',
                'login_id_nip_ok'        => 'Terdeteksi format NIP Dosen / Admin / Super Admin (6 digit).',
                'login_id_len_warn'      => 'Jumlah digit saat ini: {n} (harus tepat 6 digit NIP atau 10 digit NIM).',
                'password_label'         => 'Kata Sandi',
                'password_placeholder'   => 'Masukkan kata sandi Anda',
                'forgot_password_q'      => 'Lupa Kata Sandi?',
                'login_submit'           => 'Masuk Sekarang',
                'login_no_account'       => 'Mahasiswa baru Universitas Budi Luhur dan belum memiliki akun?',
                'register_student_cta'   => 'Daftar Akun Mahasiswa',
                // Auth: Register
                'reg_page_title'         => 'Daftar Akun Mahasiswa | SIPKM-DKKA',
                'reg_badge'              => 'Parsing Otomatis NIM 10 Digit',
                'reg_left_title'         => 'Registrasi Akun Mahasiswa PKM',
                'reg_left_desc'          => 'Program Studi dan Angkatan Anda terisi otomatis saat mengetik <strong>10 digit NIM Universitas Budi Luhur</strong>. Setelah masuk, Anda dapat mendaftarkan kelompok PKM (3–5 mahasiswa lintas prodi).',
                'reg_example_title'      => 'Contoh Format NIM 10 Digit:',
                'reg_example_body'       => '<code class="font-bold text-white">24</code> (Angkatan 2024) + <code class="font-bold text-white">12</code> (Sistem Informasi) + <code class="font-bold text-white">500401</code>',
                'reg_has_account'        => 'Sudah Punya Akun',
                'reg_board_short'        => 'Papan Lomba',
                'reg_form_title'         => 'Buat Akun Mahasiswa',
                'reg_form_sub'           => 'Akun Dosen & Admin didaftarkan langsung oleh Super Admin / Admin DKKA.',
                'reg_nim_label'          => 'NIM (10 Digit Angka)',
                'reg_nim_placeholder'    => 'Ketik 10 digit NIM Anda, cth. 2412500401',
                'reg_nim_hint'           => 'Ketik tepat 10 digit NIM untuk deteksi otomatis Program Studi & Angkatan.',
                'reg_nim_progress'       => 'Baru {n} dari 10 digit NIM terketik.',
                'reg_nim_valid'          => 'NIM valid: Angkatan {year} · Program Studi {prodi}.',
                'reg_nim_invalid'        => 'Kode Program Studi tidak dikenali di Universitas Budi Luhur.',
                'reg_prodi_label'        => 'Program Studi (Otomatis)',
                'reg_prodi_placeholder'  => 'Terdeteksi dari NIM...',
                'reg_angkatan_label'     => 'Angkatan',
                'reg_name_label'         => 'Nama Lengkap',
                'reg_name_placeholder'   => 'Nama lengkap sesuai KTM',
                'reg_email_label'        => 'Surel Resmi (Email)',
                'reg_email_hint'         => 'Wajib sesuai NIM Anda dengan format <NIM>@student.budiluhur.ac.id (terisi otomatis saat 10 digit NIM valid).',
                'reg_email_ok'           => 'Surel resmi sesuai dengan NIM Universitas Budi Luhur.',
                'reg_email_invalid'      => 'Surel wajib tepat sesuai NIM Anda: {expected}.',
                'reg_pw_placeholder'     => 'Minimal 8 karakter dengan kapital, angka & simbol',
                'pw_rule_len'            => 'Minimal 8 karakter',
                'pw_rule_upper'          => 'Minimal 1 huruf kapital',
                'pw_rule_num'            => 'Minimal 1 angka (0-9)',
                'pw_rule_sym'            => 'Minimal 1 simbol khusus',
                // Auth: Forgot & Reset Password
                'fp_page_title'          => 'Lupa Kata Sandi | SIPKM-DKKA',
                'fp_badge'               => 'Verifikasi HMAC-SHA256 (15 Menit)',
                'fp_heading'             => 'Pemulihan Kata Sandi',
                'fp_sent_title'          => 'Tautan Konfirmasi Telah Dibuat',
                'fp_sent_desc'           => 'Sistem mengirimkan konfirmasi pemulihan untuk akun <strong>{name}</strong> menuju surel <strong>{email}</strong> (berlaku 15 menit, sekali pakai).',
                'fp_dev_preview'         => 'Pratinjau Surel Lokal (Mode Pengembangan)',
                'fp_dev_question'        => 'Apakah benar Anda meminta pengubahan kata sandi akun SIPKM-DKKA?',
                'fp_yes_btn'             => 'Ya, Ini Saya — Ubah Sandi',
                'fp_no_btn'              => 'Bukan Saya (Abaikan)',
                'fp_id_label'            => 'Surel, NIM (10 Digit), atau NIP (6 Digit)',
                'fp_id_placeholder'      => 'Masukkan email @budiluhur.ac.id, NIM, atau NIP terdaftar',
                'fp_submit'              => 'Kirim Tautan Konfirmasi Reset',
                'rp_page_title'          => 'Atur Ulang Kata Sandi | SIPKM-DKKA',
                'rp_badge'               => 'Token HMAC Terverifikasi',
                'rp_heading'             => 'Buat Kata Sandi Baru',
                'rp_account_label'       => 'Akun',
                'rp_new_pw_label'        => 'Kata Sandi Baru',
                'rp_submit'              => 'Simpan Kata Sandi Baru',
                // App Shell & Sidebar
                'menu_dashboard'         => 'Dasbor',
                'menu_kelola_admin'      => 'Kelola Admin',
                'menu_peninjau'          => 'Dosen Peninjau',
                'menu_pembimbing'        => 'Dosen Pembimbing',
                'menu_kelompok'          => 'Kelompok PKM',
                'menu_template'          => 'Template Penilaian',
                'menu_proposal'          => 'Proposal PKM',
                'menu_lomba'             => 'Informasi Lomba',
                'menu_laporan'           => 'Laporan DKKA',
                'menu_review_prop'       => 'Peninjauan Proposal',
                'menu_logbook'           => 'Logbook Bimbingan',
                'menu_pengesahan'        => 'Pengesahan TTD Surat',
                'menu_data_kelompok'     => 'Data Kelompok',
                'menu_bimbingan'         => 'Catatan Bimbingan',
                'menu_proposal_awal'     => 'Proposal Awal',
                'menu_surat_revisi'      => 'Surat & Revisi Final',
                'menu_tracking'          => 'Pelacakan 2 Jalur',
                'change_pw_btn'          => 'Kata Sandi',
                'change_pw_title'        => 'Ubah Kata Sandi',
                'old_pw_label'           => 'Kata Sandi Lama',
                'cancel_btn'             => 'Batal',
                'save_pw_btn'            => 'Simpan Kata Sandi',
                'team_tracking'          => 'Pelacakan Progres Tim',
                'register_team'          => 'Daftarkan Kelompok Sekarang',
                'right_welcome'          => 'Selamat datang! Daftarkan kelompok PKM untuk mengaktifkan seluruh fitur pengajuan & pelacakan progres.',
                'onboarding_status'      => 'Status Akun: Mahasiswa (Belum Berkelompok)',
                'onboarding_desc'        => 'Akun Anda saat ini berstatus <strong>Mahasiswa</strong> dan belum tergabung ke dalam Kelompok PKM. Daftarkan kelompok Anda (3–5 orang lintas minimal 2 Program Studi berbeda dan minimal 2 Angkatan berbeda) atau tunggu Ketua tim Anda mendaftarkan NIM Anda.',
            ],
            'en' => [
                'dashboard'              => 'Dashboard',
                'lomba_board'            => 'Competition Info Board',
                'login'                  => 'Sign In',
                'register'               => 'Create Account',
                'logout'                 => 'Sign Out',
                'hero_badge'             => 'Directorate of Student Affairs & Alumni Career · UBL',
                'hero_title'             => 'PKM Management System & Student Competition Board',
                'hero_subtitle'          => 'Integrated portal for Universitas Budi Luhur Student Creativity Program (PKM): team onboarding, online mentoring logbook, proposal review, digital signatures, and national/international competitions.',
                'cta_portal'             => 'Open PKM Portal',
                'cta_explore'            => 'Explore Competitions',
                'hero_open_label'        => 'Open Active Competitions',
                'hero_competitions'      => 'Competitions',
                'hero_ready_badge'       => 'Open for Registration',
                'lomba_heading'          => 'Active Competitions Board',
                'lomba_sub'              => 'Click any competition card to read requirements, deadlines, official links, and registration QR Code.',
                'search_lomba'           => 'Search competition title, category, or keywords...',
                'search_btn'             => 'Search',
                'all_categories'         => 'All Categories',
                'lomba_empty_title'      => 'No active competitions match your search.',
                'lomba_empty_sub'        => 'Try another keyword or category.',
                'days_left'              => '',
                'days_unit'              => 'Days Left',
                'until_short'            => 'until',
                'view_detail'            => 'View Details',
                'loading_detail'         => 'Loading competition details...',
                'active_period'          => 'Registration Period',
                'period_label'           => 'Period',
                'requirements'           => 'Requirements & Guidelines',
                'register_link'          => 'Open Official Registration Link',
                'scan_qr'                => 'Scan QR Code to open link',
                'back_to_board'          => 'Back to Competition Board',
                'footer_copy'            => 'Directorate of Student Affairs & Alumni Career (DKKA) · Universitas Budi Luhur',
                // Auth: Login
                'login_page_title'       => 'Portal Sign In | SIPKM-DKKA',
                'login_badge'            => 'Single-Door Authentication Portal',
                'login_left_title'       => 'Sign In to PKM & DKKA Portal',
                'login_left_desc'        => 'Use your <strong>10-digit Student ID (NIM)</strong> for Students/Team Leaders or <strong>6-digit Staff ID (NIP)</strong> for Advisor Lecturers, Reviewer Lecturers, DKKA Admins, and Super Admins.',
                'login_form_title'       => 'Sign In to Your Account',
                'login_form_sub'         => 'Enter your official ID number and password.',
                'login_id_label'         => 'NIM (10 Digits) or NIP (6 Digits)',
                'login_id_placeholder'   => 'Example: 2412500401 or 100001',
                'login_id_hint'          => 'Enter exactly 10 digits for Student NIM or 6 digits for Lecturer/Admin NIP.',
                'login_id_nim_ok'        => 'Detected Student NIM format (10 digits).',
                'login_id_nip_ok'        => 'Detected Lecturer / Admin / Super Admin NIP format (6 digits).',
                'login_id_len_warn'      => 'Current digit count: {n} (must be exactly 6-digit NIP or 10-digit NIM).',
                'password_label'         => 'Password',
                'password_placeholder'   => 'Enter your password',
                'forgot_password_q'      => 'Forgot Password?',
                'login_submit'           => 'Sign In Now',
                'login_no_account'       => 'New Universitas Budi Luhur student without an account?',
                'register_student_cta'   => 'Register Student Account',
                // Auth: Register
                'reg_page_title'         => 'Student Registration | SIPKM-DKKA',
                'reg_badge'              => 'Auto 10-Digit NIM Parsing',
                'reg_left_title'         => 'PKM Student Account Registration',
                'reg_left_desc'          => 'Your Study Program and Cohort Year are filled automatically when entering your <strong>10-digit Universitas Budi Luhur NIM</strong>. After signing in, you can register a PKM team (3–5 cross-program students).',
                'reg_example_title'      => '10-Digit NIM Format Example:',
                'reg_example_body'       => '<code class="font-bold text-white">24</code> (Cohort 2024) + <code class="font-bold text-white">12</code> (Information Systems) + <code class="font-bold text-white">500401</code>',
                'reg_has_account'        => 'Already Have an Account',
                'reg_board_short'        => 'Competition Board',
                'reg_form_title'         => 'Create Student Account',
                'reg_form_sub'           => 'Lecturer & Admin accounts are created directly by Super Admin / DKKA Admin.',
                'reg_nim_label'          => 'NIM (10 Numeric Digits)',
                'reg_nim_placeholder'    => 'Type your 10-digit NIM, e.g. 2412500401',
                'reg_nim_hint'           => 'Type exactly 10 digits to auto-detect Study Program & Cohort Year.',
                'reg_nim_progress'       => '{n} of 10 NIM digits entered.',
                'reg_nim_valid'          => 'Valid NIM: Cohort {year} · Study Program {prodi}.',
                'reg_nim_invalid'        => 'Study Program code is not recognized at Universitas Budi Luhur.',
                'reg_prodi_label'        => 'Study Program (Automatic)',
                'reg_prodi_placeholder'  => 'Detected from NIM...',
                'reg_angkatan_label'     => 'Cohort Year',
                'reg_name_label'         => 'Full Name',
                'reg_name_placeholder'   => 'Full name as shown on Student ID',
                'reg_email_label'        => 'Official Email',
                'reg_email_hint'         => 'Must match your NIM as <NIM>@student.budiluhur.ac.id (auto-filled when 10-digit NIM is valid).',
                'reg_email_ok'           => 'Official email matches your Universitas Budi Luhur NIM.',
                'reg_email_invalid'      => 'Email must exactly match your NIM: {expected}.',
                'reg_pw_placeholder'     => 'Min. 8 chars with uppercase, number & symbol',
                'pw_rule_len'            => 'At least 8 characters',
                'pw_rule_upper'          => 'At least 1 uppercase letter',
                'pw_rule_num'            => 'At least 1 number (0-9)',
                'pw_rule_sym'            => 'At least 1 special symbol',
                // Auth: Forgot & Reset Password
                'fp_page_title'          => 'Forgot Password | SIPKM-DKKA',
                'fp_badge'               => 'HMAC-SHA256 Verification (15 Minutes)',
                'fp_heading'             => 'Password Recovery',
                'fp_sent_title'          => 'Confirmation Link Generated',
                'fp_sent_desc'           => 'A recovery confirmation for <strong>{name}</strong> has been prepared for <strong>{email}</strong> (valid 15 minutes, single-use).',
                'fp_dev_preview'         => 'Local Email Preview (Development Mode)',
                'fp_dev_question'        => 'Did you request a password change for your SIPKM-DKKA account?',
                'fp_yes_btn'             => 'Yes, It Was Me — Reset Password',
                'fp_no_btn'              => 'Not Me (Ignore)',
                'fp_id_label'            => 'Email, NIM (10 Digits), or NIP (6 Digits)',
                'fp_id_placeholder'      => 'Enter registered @budiluhur.ac.id email, NIM, or NIP',
                'fp_submit'              => 'Send Reset Confirmation Link',
                'rp_page_title'          => 'Reset Password | SIPKM-DKKA',
                'rp_badge'               => 'HMAC Token Verified',
                'rp_heading'             => 'Create New Password',
                'rp_account_label'       => 'Account',
                'rp_new_pw_label'        => 'New Password',
                'rp_submit'              => 'Save New Password',
                // App Shell & Sidebar
                'menu_dashboard'         => 'Dashboard',
                'menu_kelola_admin'      => 'Manage Admins',
                'menu_peninjau'          => 'Reviewer Lecturers',
                'menu_pembimbing'        => 'Advisor Lecturers',
                'menu_kelompok'          => 'PKM Teams',
                'menu_template'          => 'Evaluation Templates',
                'menu_proposal'          => 'PKM Proposals',
                'menu_lomba'             => 'Competition Info',
                'menu_laporan'           => 'DKKA Reports',
                'menu_review_prop'       => 'Proposal Reviews',
                'menu_logbook'           => 'Mentoring Logbook',
                'menu_pengesahan'        => 'Revision Letter Signatures',
                'menu_data_kelompok'     => 'Team Profile',
                'menu_bimbingan'         => 'Mentoring Logbook',
                'menu_proposal_awal'     => 'Initial Proposal',
                'menu_surat_revisi'      => 'Revision Letter & Final',
                'menu_tracking'          => '2-Track Progress',
                'change_pw_btn'          => 'Password',
                'change_pw_title'        => 'Change Password',
                'old_pw_label'           => 'Current Password',
                'cancel_btn'             => 'Cancel',
                'save_pw_btn'            => 'Save Password',
                'team_tracking'          => 'Team Progress Tracking',
                'register_team'          => 'Register Team Now',
                'right_welcome'          => 'Welcome! Register your PKM team first to unlock proposal submission and 2-track progress tracking.',
                'onboarding_status'      => 'Account Status: Student (No Team Yet)',
                'onboarding_desc'        => 'Your account is currently registered as a <strong>Student</strong> without a PKM Team. Register your team (3–5 members across at least 2 different Study Programs and at least 2 different Cohort Years) or wait for your Team Leader to add your NIM.',
            ],
        ];

        return $dict[$l][$key] ?? $dict['id'][$key] ?? $key;
    }

    private static function base64UrlEncode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    private static function base64UrlDecode(string $data): string
    {
        $pad = strlen($data) % 4;
        if ($pad > 0) {
            $data .= str_repeat('=', 4 - $pad);
        }
        return (string) base64_decode(strtr($data, '-_', '+/'));
    }
}
