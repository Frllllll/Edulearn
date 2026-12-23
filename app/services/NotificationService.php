<?php
use PHPMailer\PHPMailer\PHPMailer;

class NotificationService
{
    private array $config;
    private bool $enabled;

    public function __construct()
    {
        $envFile       = __DIR__ . '/../../config/env.php';
        $this->config  = is_file($envFile) ? require $envFile : [];
        $this->enabled = (bool) ($this->config['NOTIF_EMAIL_ENABLED'] ?? false);
    }

    public function isEnabled(): bool
    {
        return $this->enabled;
    }

    // Lewati domain .example agar akun dummy tidak memicu error/bounce SMTP
    public function shouldSkipEmail(string $email): bool
    {
        $clean = strtolower(trim($email));
        return $clean === '' || str_ends_with($clean, '.example');
    }

    public function kirimKonfirmasiEmail(string $nama, string $email, string $token): bool
    {
        if (!$this->enabled || $this->shouldSkipEmail($email)) {
            return false;
        }

        $baseUrl   = rtrim((string) ($this->config['APP_URL'] ?? 'http://localhost/Edulearn/public'), '/');
        $verifyUrl = $baseUrl . '/index.php?page=verifikasi_email&token=' . urlencode($token);

        $safeNama = htmlspecialchars($nama, ENT_QUOTES, 'UTF-8');
        $safeUrl  = htmlspecialchars($verifyUrl, ENT_QUOTES, 'UTF-8');

        $subject = 'Konfirmasi Email Akun EduLearn Anda';
        $html    = '<div style="font-family: Arial, sans-serif; line-height: 1.6; color: #0f172a;">'
            . '<h2 style="color: #2563eb; margin-bottom: 8px;">Halo, ' . $safeNama . '!</h2>'
            . '<p>Terima kasih telah mendaftar di <strong>EduLearn</strong>. Klik tombol di bawah ini untuk mengonfirmasi alamat email Anda:</p>'
            . '<p style="margin: 24px 0;">'
            . '<a href="' . $safeUrl . '" style="background: #2563eb; color: #ffffff; padding: 12px 20px; border-radius: 8px; text-decoration: none; font-weight: bold;">Konfirmasi Email Saya</a>'
            . '</p>'
            . '<p style="font-size: 13px; color: #64748b;">Jika tombol tidak bisa diklik, salin dan buka tautan berikut di browser:<br>'
            . '<a href="' . $safeUrl . '">' . $safeUrl . '</a></p>'
            . '<p style="font-size: 13px; color: #64748b;">Tautan ini berlaku selama 24 jam. Abaikan email ini jika Anda tidak merasa mendaftar.</p>'
            . '</div>';

        $plain = "Halo {$nama},\n\n"
            . "Terima kasih telah mendaftar di EduLearn.\n"
            . "Buka tautan berikut untuk mengonfirmasi email Anda (berlaku 24 jam):\n{$verifyUrl}\n\n"
            . "Abaikan email ini jika Anda tidak merasa mendaftar.";

        return $this->kirimEmail($email, $nama, $subject, $html, $plain);
    }

    public function kirimNotifikasiBergabung(array $user): void
    {
        if (!$this->enabled) {
            return;
        }

        $nama  = $user['nama'] ?? 'Pengguna';
        $email = trim($user['email'] ?? '');
        $role  = ucfirst($user['role'] ?? 'siswa');

        if ($this->shouldSkipEmail($email)) {
            return;
        }

        $baseUrl  = rtrim((string) ($this->config['APP_URL'] ?? 'http://localhost/Edulearn/public'), '/');
        $loginUrl = $baseUrl . '/index.php?page=login';

        $safeNama = htmlspecialchars($nama, ENT_QUOTES, 'UTF-8');
        $safeRole = htmlspecialchars($role, ENT_QUOTES, 'UTF-8');
        $safeUrl  = htmlspecialchars($loginUrl, ENT_QUOTES, 'UTF-8');

        $subject = 'Selamat Bergabung di EduLearn!';
        $html    = '<div style="font-family: Arial, sans-serif; line-height: 1.6; color: #0f172a;">'
            . '<h2 style="color: #2563eb; margin-bottom: 8px;">Selamat Bergabung, ' . $safeNama . '!</h2>'
            . '<p>Email Anda telah berhasil dikonfirmasi dan akun <strong>' . $safeRole . '</strong> Anda di <strong>EduLearn</strong> sekarang sudah aktif.</p>'
            . '<p>Silakan masuk ke portal untuk mulai menggunakan EduLearn:</p>'
            . '<p style="margin: 20px 0;">'
            . '<a href="' . $safeUrl . '" style="background: #2563eb; color: #ffffff; padding: 11px 18px; border-radius: 8px; text-decoration: none; font-weight: bold;">Masuk ke EduLearn</a>'
            . '</p>'
            . '</div>';

        $plain = "Selamat Bergabung, {$nama}!\n\n"
            . "Email Anda telah berhasil dikonfirmasi dan akun {$role} Anda di EduLearn sudah aktif.\n"
            . "Silakan masuk melalui: {$loginUrl}";

        $this->kirimEmail($email, $nama, $subject, $html, $plain);
    }

    public function kirimNotifikasiLogin(array $user, array $meta): void
    {
        if (!$this->enabled) {
            return;
        }

        $nama      = $user['nama'] ?? 'Pengguna';
        $email     = trim($user['email'] ?? '');
        $role      = ucfirst($user['role'] ?? 'siswa');
        $waktu     = $meta['waktu'] ?? (new DateTimeImmutable('now', new DateTimeZone('Asia/Jakarta')))->format('d M Y, H:i:s') . ' WIB';
        $ip        = $meta['ip'] ?? 'Tidak diketahui';
        $userAgent = $meta['user_agent'] ?? 'Tidak diketahui';

        if ($this->shouldSkipEmail($email)) {
            return;
        }

        $safeNama  = htmlspecialchars($nama, ENT_QUOTES, 'UTF-8');
        $safeRole  = htmlspecialchars($role, ENT_QUOTES, 'UTF-8');
        $safeWaktu = htmlspecialchars($waktu, ENT_QUOTES, 'UTF-8');
        $safeIp    = htmlspecialchars($ip, ENT_QUOTES, 'UTF-8');
        $safeUa    = htmlspecialchars($userAgent, ENT_QUOTES, 'UTF-8');

        $subject = 'Notifikasi Login Akun EduLearn';
        $html    = '<div style="font-family: Arial, sans-serif; line-height: 1.6; color: #0f172a;">'
            . '<p>Halo <strong>' . $safeNama . '</strong>,</p>'
            . '<p>Akun EduLearn Anda (<strong>' . $safeRole . '</strong>) baru saja berhasil login:</p>'
            . '<ul>'
            . '<li><strong>Waktu:</strong> ' . $safeWaktu . '</li>'
            . '<li><strong>IP Address:</strong> ' . $safeIp . '</li>'
            . '<li><strong>Perangkat:</strong> ' . $safeUa . '</li>'
            . '</ul>'
            . '<p>Jika ini bukan aktivitas Anda, segera ganti kata sandi melalui menu <strong>Profil</strong>.</p>'
            . '</div>';

        $plain = "Halo {$nama},\n\n"
            . "Akun EduLearn Anda ({$role}) baru saja berhasil login.\n"
            . "Waktu: {$waktu}\n"
            . "IP Address: {$ip}\n"
            . "Perangkat: {$userAgent}\n\n"
            . "Jika ini bukan Anda, segera ganti kata sandi melalui menu Profil.";

        $this->kirimEmail($email, $nama, $subject, $html, $plain);
    }

    private function muatPHPMailer(): bool
    {
        if (class_exists(PHPMailer::class)) {
            return true;
        }

        $base = __DIR__ . '/../libs/PHPMailer/src/';
        if (
            is_file($base . 'Exception.php') &&
            is_file($base . 'PHPMailer.php') &&
            is_file($base . 'SMTP.php')
        ) {
            require_once $base . 'Exception.php';
            require_once $base . 'PHPMailer.php';
            require_once $base . 'SMTP.php';
            return class_exists(PHPMailer::class);
        }

        error_log('NotificationService: File PHPMailer tidak ditemukan di ' . $base);
        return false;
    }

    private function kirimEmail(
        string $toEmail,
        string $toName,
        string $subject,
        string $htmlBody,
        string $plainBody
    ): bool {
        $smtpUser = trim((string) ($this->config['SMTP_USER'] ?? ''));
        $smtpPass = (string) ($this->config['SMTP_PASS'] ?? '');

        if ($smtpUser === '' || $smtpPass === '') {
            error_log('NotificationService: SMTP_USER atau SMTP_PASS belum diisi di config/env.php.');
            return false;
        }

        if (!$this->muatPHPMailer()) {
            return false;
        }

        try {
            $mail = new PHPMailer(true);
            $mail->SMTPDebug  = 0;
            $mail->isSMTP();
            $mail->Host       = $this->config['SMTP_HOST'] ?? 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = $smtpUser;
            $mail->Password   = $smtpPass;
            $mail->Port       = (int) ($this->config['SMTP_PORT'] ?? 587);
            $mail->SMTPSecure = ($mail->Port === 465)
                ? PHPMailer::ENCRYPTION_SMTPS
                : PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Timeout    = 10;
            $mail->CharSet    = 'UTF-8';

            $mail->setFrom($smtpUser, $this->config['SMTP_FROM_NAME'] ?? 'EduLearn');
            $mail->addAddress($toEmail, $toName);

            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body    = $htmlBody;
            $mail->AltBody = $plainBody;

            $mail->send();
            return true;
        } catch (\Throwable $e) {
            error_log('Gagal kirim email (' . $subject . '): ' . $e->getMessage());
            return false;
        }
    }
}