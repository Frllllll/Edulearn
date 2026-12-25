<?php
class ProfilController extends Controller
{
    public function __construct()
    {
        if (empty($_SESSION['user'])) {
            $this->redirect('login');
        }
    }

    public function index(): void
    {
        $userId    = (int) $_SESSION['user']['id'];
        $userModel = new User();
        $user      = $userModel->findById($userId);

        if (!$user) {
            $this->redirect('logout');
        }

        $flash = $this->getFlash();

        $this->view('profil/index', [
            'user'  => $user,
            'flash' => $flash,
        ]);
    }

    public function updateNama(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('profil');
        }

        $userId = (int) $_SESSION['user']['id'];
        $nama   = trim($_POST['nama'] ?? '');

        if ($nama === '' || mb_strlen($nama) < 2) {
            $this->setFlash('error', 'Nama lengkap minimal terdiri dari 2 karakter.');
            session_write_close();
            $this->redirect('profil');
        }

        if (mb_strlen($nama) > 100) {
            $this->setFlash('error', 'Nama lengkap maksimal 100 karakter.');
            session_write_close();
            $this->redirect('profil');
        }

        $userModel = new User();
        if ($userModel->updateNama($userId, $nama)) {
            $_SESSION['user']['nama'] = $nama;
            $this->setFlash('success', 'Nama profil berhasil diperbarui.');
        } else {
            $this->setFlash('error', 'Gagal memperbarui nama profil.');
        }

        session_write_close();
        $this->redirect('profil');
    }

    public function updatePassword(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('profil');
        }

        $userId          = (int) $_SESSION['user']['id'];
        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword     = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if ($currentPassword === '' || $newPassword === '' || $confirmPassword === '') {
            $this->setFlash('error', 'Semua kolom kata sandi wajib diisi.');
            session_write_close();
            $this->redirect('profil');
        }

        if (strlen($newPassword) < 8) {
            $this->setFlash('error', 'Kata sandi baru minimal harus 8 karakter.');
            session_write_close();
            $this->redirect('profil');
        }

        if ($newPassword !== $confirmPassword) {
            $this->setFlash('error', 'Konfirmasi kata sandi baru tidak cocok.');
            session_write_close();
            $this->redirect('profil');
        }

        $userModel = new User();
        $user      = $userModel->findById($userId);

        if (!$user || !password_verify($currentPassword, $user['password'])) {
            $this->setFlash('error', 'Kata sandi saat ini yang Anda masukkan salah.');
            session_write_close();
            $this->redirect('profil');
        }

        $hashed = password_hash($newPassword, PASSWORD_DEFAULT);
        if ($userModel->updatePassword($userId, $hashed)) {
            $this->setFlash('success', 'Kata sandi berhasil diperbarui.');
        } else {
            $this->setFlash('error', 'Gagal memperbarui kata sandi.');
        }

        session_write_close();
        $this->redirect('profil');
    }

    public function updateAvatar(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('profil');
        }

        $userId      = (int) $_SESSION['user']['id'];
        $croppedData = $_POST['cropped_image'] ?? '';

        if (!preg_match('/^data:image\/(jpeg|jpg|png|webp);base64,(.+)$/i', $croppedData, $matches)) {
            $this->setFlash('error', 'Silakan pilih dan atur area foto profil terlebih dahulu.');
            session_write_close();
            $this->redirect('profil');
        }

        $ext        = strtolower($matches[1]) === 'jpeg' ? 'jpg' : strtolower($matches[1]);
        $binaryData = base64_decode($matches[2], true);

        if ($binaryData === false || strlen($binaryData) > 5 * 1024 * 1024) {
            $this->setFlash('error', 'Data gambar tidak valid atau ukuran melebihi 5MB.');
            session_write_close();
            $this->redirect('profil');
        }

        if (@getimagesizefromstring($binaryData) === false) {
            $this->setFlash('error', 'File yang diunggah bukan gambar yang valid.');
            session_write_close();
            $this->redirect('profil');
        }

        $uploadDir = __DIR__ . '/../../public/assets/img/avatars/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $newFileName = 'avatar_' . $userId . '_' . time() . '.' . $ext;
        if (file_put_contents($uploadDir . $newFileName, $binaryData) === false) {
            $this->setFlash('error', 'Gagal menyimpan foto profil ke server.');
            session_write_close();
            $this->redirect('profil');
        }

        $userModel = new User();
        $user      = $userModel->findById($userId);
        $oldAvatar = ($user && !empty($user['avatar'])) ? $user['avatar'] : '';

        $dbPath = 'avatars/' . $newFileName;
        if ($userModel->updateAvatar($userId, $dbPath)) {
            // Hapus foto profil kustom sebelumnya agar folder tetap hemat ruang (foto bawaan tidak dihapus)
            if ($oldAvatar !== '' && $oldAvatar !== $dbPath && str_starts_with($oldAvatar, 'avatars/')) {
                $oldPath = __DIR__ . '/../../public/assets/img/' . $oldAvatar;
                if (is_file($oldPath)) {
                    @unlink($oldPath);
                }
            }
            $_SESSION['user']['avatar'] = $dbPath;
            $this->setFlash('success', 'Foto profil berhasil diperbarui!');
        } else {
            if (is_file($uploadDir . $newFileName)) {
                @unlink($uploadDir . $newFileName);
            }
            $this->setFlash('error', 'Gagal memperbarui foto profil di database.');
        }

        session_write_close();
        $this->redirect('profil');
    }
}