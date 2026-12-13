<?php
class Controller
{
    protected function view(string $viewPath, array $data = []): void
    {
        extract($data);
        $fullPath = __DIR__ . '/../views/' . $viewPath . '.php';
        if (file_exists($fullPath)) {
            require $fullPath;
        } else {
            http_response_code(404);
            echo "Halaman view tidak ditemukan: " . htmlspecialchars($viewPath);
        }
    }

    protected function redirect(string $page): void
    {
        session_write_close();
        header("Location: index.php?page=" . $page);
        exit;
    }

    protected function setFlash(string $type, string $message): void
    {
        $_SESSION['flash'] = [
            'type'    => $type,
            'message' => $message,
        ];
    }

    protected function getFlash(): ?array
    {
        if (!isset($_SESSION['flash'])) {
            return null;
        }
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }

    protected function requireRole(string $requiredRole): void
    {
        if (!isset($_SESSION['user'])) {
            $this->setFlash('error', 'Silakan masuk terlebih dahulu untuk mengakses halaman tersebut.');
            $this->redirect('login');
        }

        if ($_SESSION['user']['role'] !== $requiredRole) {
            $target = $_SESSION['user']['role'] === 'pengajar' ? 'pengajar/dashboard' : 'siswa/dashboard';
            $this->redirect($target);
        }
    }
}