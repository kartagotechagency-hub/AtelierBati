<?php
declare(strict_types=1);

namespace App\Core;

final class App
{
    private Router $router;

    public function __construct(private string $root)
    {
        Config::load($root);
        $this->bootstrapSession();
        $this->router = new Router();
        $this->registerRoutes();
    }

    public function router(): Router
    {
        return $this->router;
    }

    public function run(): void
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $uri = $_SERVER['REQUEST_URI'] ?? '/';
        $this->router->dispatch($method, $uri);
    }

    private function bootstrapSession(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
            session_name('atelierbati_session');
            session_set_cookie_params([
                'lifetime' => 0,
                'path' => '/',
                'domain' => '',
                'secure' => $secure,
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
            session_start();
        }
        // Ensure CSRF token exists
        Csrf::token();
    }

    private function registerRoutes(): void
    {
        $routes = require $this->root . '/src/routes.php';
        $routes($this->router);
    }
}
