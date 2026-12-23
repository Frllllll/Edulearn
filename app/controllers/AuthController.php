<?php
class AuthController extends Controller
{
    public function login(): void
    {
        if (!empty($_SESSION['user'])) {
            $role = $_SESSION['user']['role'] ?? 'siswa';
            $this->redirect($role === 'pengajar' ? 'pengajar/dashboard' : 'siswa/dashboard');
        }

        $flash = $this->getFlash();
        $this->view('auth/login', ['flash' => $flash]);
    }

    public function prosesLogin(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('login');
        }

        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($email === '' || $password === '') {
            $this->setFlash('error', 'Email dan kata sandi wajib diisi.');
            session_write_close();
            $this->redirect('login');
        }

        $userModel = new User();
        $user      = $userModel->findByEmail($email);

        if (!$user || !password_verify($password, $user['password'])) {
            $this->setFlash('error', 'Email atau kata sandi yang Anda masukkan salah.');
            session_write_close();
            $this->redirect('login');
        }

        if ((int) ($user['is_verified'] ?? 0) !== 1) {
            $this->setFlash('error', 'Email akun Anda belum dikonfirmasi. Silakan klik tautan verifikasi di kotak masuk atau folder Spam.');
            session_write_close();
            $this->redirect('login');
        }

        $_SESSION['user'] = [
            'id'     => (int) $user['id'],
            'nama'   => $user['nama'],
            'email'  => $user['email'],
            'role'   => $user['role'],
            'avatar' => $user['avatar'],
        ];

        session_write_close();

        // Kirim notifikasi email berhasil login
        $notif = new NotificationService();
        $notif->kirimNotifikasiLogin($user, [
            'ip'         => $_SERVER['REMOTE_ADDR'] ?? 'Tidak diketahui',
            'user_agent' => substr($_SERVER['HTTP_USER_AGENT'] ?? 'Tidak diketahui', 0, 150),
        ]);

        $this->redirect($user['role'] === 'pengajar' ? 'pengajar/dashboard' : 'siswa/dashboard');
    }

    public function register(): void
    {
        if (!empty($_SESSION['user'])) {
            $role = $_SESSION['user']['role'] ?? 'siswa';
            $this->redirect($role === 'pengajar' ? 'pengajar/dashboard' : 'siswa/dashboard');
        }

        $flash = $this->getFlash();
        $this->view('auth/register', ['flash' => $flash]);
    }

    public function prosesRegister(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('register');
        }

        $nama            = trim($_POST['nama'] ?? '');
        $email           = trim($_POST['email'] ?? '');
        $role            = $_POST['peran'] ?? $_POST['role'] ?? 'siswa';
        $password        = $_POST['password'] ?? '';
        $confirmPassword = $_POST['konfirmasi'] ?? $_POST['confirm_password'] ?? '';

        if ($nama === '' || $email === '' || $password === '' || $confirmPassword === '') {
            $this->setFlash('error', 'Semua kolom pendaftaran wajib diisi.');
            session_write_close();
            $this->redirect('register');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->setFlash('error', 'Format alamat email tidak valid.');
            session_write_close();
            $this->redirect('register');
        }

        if (!in_array($role, ['siswa', 'pengajar'], true)) {
            $role = 'siswa';
        }

        if (strlen($password) < 8) {
            $this->setFlash('error', 'Kata sandi minimal harus 8 karakter.');
            session_write_close();
            $this->redirect('register');
        }

        if ($password !== $confirmPassword) {
            $this->setFlash('error', 'Konfirmasi kata sandi tidak cocok.');
            session_write_close();
            $this->redirect('register');
        }

        $userModel    = new User();
        $existingUser = $userModel->findByEmail($email);

        if ($existingUser) {
            $isExpiredUnverified = (int) ($existingUser['is_verified'] ?? 0) === 0
                && !empty($existingUser['verification_expires_at'])
                && new DateTimeImmutable($existingUser['verification_expires_at'], new DateTimeZone('Asia/Jakarta'))
                   < new DateTimeImmutable('now', new DateTimeZone('Asia/Jakarta'));

            if ($isExpiredUnverified) {
                $userModel->deleteUnverifiedByEmail($email);
            } else {
                $this->setFlash('error', 'Alamat email sudah terdaftar. Silakan gunakan email lain atau masuk.');
                session_write_close();
                $this->redirect('register');
            }
        }

        $notif           = new NotificationService();
        $butuhVerifikasi = $notif->isEnabled() && !$notif->shouldSkipEmail($email);
        $avatar          = ($role === 'pengajar') ? 'avatar-guru.png' : 'avatar-siswa.png';

        $token     = null;
        $expiresAt = null;
        if ($butuhVerifikasi) {
            $token     = bin2hex(random_bytes(32));
            $expiresAt = (new DateTimeImmutable('+24 hours', new DateTimeZone('Asia/Jakarta')))->format('Y-m-d H:i:s');
        }

        $created = $userModel->create([
            'nama'                    => $nama,
            'email'                   => $email,
            'password'                => password_hash($password, PASSWORD_DEFAULT),
            'role'                    => $role,
            'avatar'                  => $avatar,
            'is_verified'             => $butuhVerifikasi ? 0 : 1,
            'verification_token'      => $token,
            'verification_expires_at' => $expiresAt,
        ]);

        if (!$created) {
            $this->setFlash('error', 'Terjadi kesalahan saat menyimpan akun ke database.');
            session_write_close();
            $this->redirect('register');
        }

        if ($butuhVerifikasi) {
            $terkirim = $notif->kirimKonfirmasiEmail($nama, $email, $token);
            if (!$terkirim) {
                // Bersihkan baris yang belum terverifikasi agar user bisa daftar ulang setelah SMTP diperbaiki
                $userModel->deleteUnverifiedByEmail($email);
                $this->setFlash('error', 'Gagal mengirim email konfirmasi. Periksa pengaturan SMTP di config/env.php lalu coba lagi.');
                session_write_close();
                $this->redirect('register');
            }

            $this->setFlash('success', 'Pendaftaran berhasil! Silakan buka kotak masuk (atau folder Spam) email Anda dan klik tautan konfirmasi sebelum login.');
            session_write_close();
            $this->redirect('login');
        }

        $this->setFlash('success', 'Pendaftaran berhasil! Silakan masuk menggunakan akun baru Anda.');
        session_write_close();
        $this->redirect('login');
    }

    public function verifikasiEmail(): void
    {
        $token = trim($_GET['token'] ?? '');
        if ($token === '' || !preg_match('/^[a-f0-9]{64}$/', $token)) {
            $this->setFlash('error', 'Tautan konfirmasi email tidak valid.');
            session_write_close();
            $this->redirect('login');
        }

        $userModel = new User();
        $user      = $userModel->findByVerificationToken($token);

        if (!$user) {
            $this->setFlash('error', 'Tautan konfirmasi email tidak ditemukan atau sudah digunakan.');
            session_write_close();
            $this->redirect('login');
        }

        if (!empty($user['verification_expires_at'])) {
            $expired = new DateTimeImmutable($user['verification_expires_at'], new DateTimeZone('Asia/Jakarta'))
                     < new DateTimeImmutable('now', new DateTimeZone('Asia/Jakarta'));

            if ($expired) {
                $userModel->deleteUnverifiedByEmail($user['email']);
                $this->setFlash('error', 'Tautan konfirmasi sudah kedaluwarsa (lebih dari 24 jam). Silakan daftar ulang.');
                session_write_close();
                $this->redirect('register');
            }
        }

        if ($userModel->markEmailVerified((int) $user['id'])) {
            $notif = new NotificationService();
            $notif->kirimNotifikasiBergabung($user);

            $this->setFlash('success', 'Email berhasil dikonfirmasi! Selamat bergabung di EduLearn, silakan masuk.');
        } else {
            $this->setFlash('error', 'Gagal memproses konfirmasi email.');
        }

        session_write_close();
        $this->redirect('login');
    }

    public function logout(): void
    {
        $_SESSION = [];
        session_destroy();
        $this->redirect('login');
    }
}