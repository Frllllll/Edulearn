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

        $_SESSION['user'] = [
            'id'     => (int) $user['id'],
            'nama'   => $user['nama'],
            'email'  => $user['email'],
            'role'   => $user['role'],
            'avatar' => $user['avatar'],
        ];

        session_write_close();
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

        $userModel = new User();
        if ($userModel->findByEmail($email)) {
            $this->setFlash('error', 'Alamat email sudah terdaftar. Silakan gunakan email lain atau masuk.');
            session_write_close();
            $this->redirect('register');
        }

        $avatar = ($role === 'pengajar') ? 'avatar-guru.png' : 'avatar-siswa.png';

        $created = $userModel->create([
            'nama'     => $nama,
            'email'    => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'role'     => $role,
            'avatar'   => $avatar,
        ]);

        if ($created) {
            $this->setFlash('success', 'Pendaftaran berhasil! Silakan masuk menggunakan akun baru Anda.');
            session_write_close();
            $this->redirect('login');
        }

        $this->setFlash('error', 'Terjadi kesalahan saat menyimpan akun ke database.');
        session_write_close();
        $this->redirect('register');
    }

    public function logout(): void
    {
        $_SESSION = [];
        session_destroy();
        $this->redirect('login');
    }
}