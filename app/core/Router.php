<?php
class Router
{
    private array $routes = [];

    public function add(string $route, string $controller, string $method): void
    {
        $this->routes[$route] = [
            'controller' => $controller,
            'method' => $method,
        ];
    }

    public function dispatch(string $page): void
    {
        $page = trim($page, '/');
        if ($page === '') {
            $page = 'home';
        }

        if (!isset($this->routes[$page])) {
            http_response_code(404);
            echo "404 — Halaman tidak ditemukan.";
            return;
        }

        $controllerName = $this->routes[$page]['controller'];
        $methodName = $this->routes[$page]['method'];

        $controllerFile = __DIR__ . '/../controllers/' . $controllerName . '.php';
        if (!file_exists($controllerFile)) {
            http_response_code(500);
            echo "Controller tidak ditemukan: " . htmlspecialchars($controllerName);
            return;
        }

        require_once $controllerFile;
        $controller = new $controllerName();
        $controller->$methodName();
    }
}
