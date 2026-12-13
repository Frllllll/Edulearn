<?php
class AuthController extends Controller
{
    public function login(): void
    {
        if (isset($_SESSION['user'])) {
            $target = $_SESSION['user']['role'] === 'pengajar'
                ? 'pengajar/dashboard'
                : 'siswa/dashboard';
            $this->redirect($target);
        }

        $flash = $this->getFlash();
        $this->view('auth/login', ['flash' => $flash]);
    }

    public function prosesLogin(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('login');
        }

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($email === '' || $password === '') {
            $this->setFlash('error', 'Email dan kata sandi wajib diisi.');
            $this->redirect('login');
        }

        $userModel = new User();
        $user = $userModel->findByEmail($email);

        if (!$user || !password_verify($password, $user['password'])) {
            $this->setFlash('error', 'Email atau kata sandi yang Anda masukkan salah.');
            $this->redirect('login');
        }

        $_SESSION['user'] = [
            'id'     => $user['id'],
            'nama'   => $user['nama'],
            'email'  => $user['email'],
            'role'   => $user['role'],
            'avatar' => $user['avatar'],
        ];

        session_write_close();

        if ($user['role'] === 'pengajar') {
            $this->redirect('pengajar/dashboard');
        }

        $this->redirect('siswa/dashboard');
    }

    // BARU: halaman daftar akun
    public function register(): void
    {
        $this->view('auth/register');
    }

    // BARU
    public function prosesRegister(): void
    {
        // TODO (Tahap Backend): Validasi input, password_hash(), simpan lewat Model User, lalu redirect ke login.
        $this->redirect('login');
    }

    public function logout(): void
    {
        $_SESSION = [];
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }
        session_start();
        $this->setFlash('success', 'Anda telah keluar dari sistem.');
        session_write_close();
        $this->redirect('login');
    }
}