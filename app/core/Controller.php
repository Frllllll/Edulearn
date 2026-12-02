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
        header("Location: index.php?page=" . $page);
        exit;
    }
}
