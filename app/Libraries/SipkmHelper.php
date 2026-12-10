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
     * Validasi ketat komposisi Kelompok PKM (termasuk Ketua + Anggota):
     * (a) Total tim minimal 3 orang (1 Ketua + 2 Anggota) dan maksimal 5 orang (1 Ketua + 4 Anggota).
     * (b) Minimal 2 Program Studi berbeda dalam 1 kelompok.
     * (c) Maksimal 2 orang dari Angkatan yang sama (2 digit awal NIM).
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
            $errors[] = "Kelompok wajib memiliki minimal 2 Program Studi yang berbeda. Saat ini baru {$prodiCount} Program Studi.";
        }

        foreach ($angkatanCounts as $ang => $cnt) {
            if ($cnt > 2) {
                $errors[] = "Maksimal 2 orang berasal dari Angkatan yang sama. Angkatan {$ang} berjumlah {$cnt} orang.";
            }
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
    public static function roleDisplayLabel(string $role, bool $inTeamList = false): string
    {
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
     * Bahasa UI aktif ('id' atau 'en').
     */
    public static function getLang(): string
    {
        $lang = session()->get('lang') ?? 'id';
        return in_array($lang, ['id', 'en'], true) ? $lang : 'id';
    }

    /**
     * Kamus terjemahan dwibahasa (ID / EN).
     */
    public static function t(string $key, ?string $lang = null): string
    {
        $l = $lang ?? self::getLang();
        $dict = [
            'id' => [
                'dashboard'        => 'Dasbor',
                'lomba_board'      => 'Papan Informasi Lomba',
                'login'            => 'Masuk',
                'register'         => 'Daftar Akun',
                'logout'           => 'Keluar',
                'hero_badge'       => 'Direktorat Kemahasiswaan dan Karir Alumni · UBL',
                'hero_title'       => 'Sistem Informasi Pengelolaan PKM & Papan Informasi Lomba',
                'hero_subtitle'    => 'Portal terpadu pembinaan Program Kreativitas Mahasiswa (PKM), bimbingan daring, peninjauan proposal, pengesahan tanda tangan digital, serta informasi kompetisi nasional dan internasional Universitas Budi Luhur.',
                'cta_portal'       => 'Masuk ke Portal PKM',
                'cta_explore'      => 'Jelajahi Papan Lomba',
                'lomba_heading'    => 'Papan Informasi Lomba Aktif',
                'lomba_sub'        => 'Klik kartu lomba untuk membaca ketentuan, tenggat pendaftaran, tautan resmi, dan QR Code pendaftaran.',
                'search_lomba'     => 'Cari judul lomba, penyelenggara, atau kata kunci...',
                'all_categories'   => 'Semua Kategori',
                'active_period'    => 'Periode Pendaftaran',
                'requirements'     => 'Syarat & Ketentuan Utama',
                'register_link'    => 'Buka Tautan Pendaftaran Resmi',
                'scan_qr'          => 'Pindai QR Code Pendaftaran',
                'team_tracking'    => 'Pelacakan Progres Tim',
                'register_team'    => 'Daftarkan Kelompok Sekarang',
                'right_welcome'    => 'Selamat datang! Daftarkan kelompok PKM untuk mengaktifkan seluruh fitur pengajuan & pelacakan progres.',
            ],
            'en' => [
                'dashboard'        => 'Dashboard',
                'lomba_board'      => 'Competition Info Board',
                'login'            => 'Sign In',
                'register'         => 'Create Account',
                'logout'           => 'Sign Out',
                'hero_badge'       => 'Directorate of Student Affairs & Alumni Career · UBL',
                'hero_title'       => 'PKM Management System & Student Competition Board',
                'hero_subtitle'    => 'Integrated portal for Universitas Budi Luhur Student Creativity Program (PKM): team onboarding, online mentoring logbook, proposal review, digital signatures, and national/international competitions.',
                'cta_portal'       => 'Open PKM Portal',
                'cta_explore'      => 'Explore Competitions',
                'lomba_heading'    => 'Active Competitions Board',
                'lomba_sub'        => 'Click any competition card to read requirements, deadlines, official links, and registration QR Code.',
                'search_lomba'     => 'Search competition title, category, or keywords...',
                'all_categories'   => 'All Categories',
                'active_period'    => 'Registration Period',
                'requirements'     => 'Requirements & Guidelines',
                'register_link'    => 'Open Official Registration Link',
                'scan_qr'          => 'Scan Registration QR Code',
                'team_tracking'    => 'Team Progress Tracking',
                'register_team'    => 'Register Team Now',
                'right_welcome'    => 'Welcome! Register your PKM team first to unlock proposal submission and 2-track progress tracking.',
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
