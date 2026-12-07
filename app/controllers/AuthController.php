<?php
class AuthController extends Controller
{
    public function login(): void
    {
        $this->view('auth/login');
    }

    public function prosesLogin(): void
    {
        // TODO (Tahap Backend): Validasi email & password via Model User, set session, lalu redirect sesuai role.
        $role = $_POST['role_preview'] ?? 'siswa';
        if ($role === 'pengajar') {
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
        // TODO (Tahap Backend): Tambahkan session_start(), session_unset(), session_destroy().
        $this->redirect('login');
    }
}
