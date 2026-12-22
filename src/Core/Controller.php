<?php
declare(strict_types=1);

namespace App\Core;

class Controller
{
    protected function view(string $template, array $data = [], ?string $layout = 'layouts/public'): void
    {
        View::render($template, $data, $layout);
    }

    protected function adminView(string $template, array $data = [], ?string $layout = 'layouts/admin'): void
    {
        View::render($template, $data, $layout);
    }

    protected function json(array $data, int $status = 200): never
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    protected function redirect(string $url, int $status = 302): never
    {
        redirect($url, $status);
    }

    public function requireAdmin(?string $permission = null): void
    {
        Auth::requireAdmin($permission);
    }

    protected function validateCsrf(): void
    {
        Csrf::verifyOrFail();
    }

    protected function input(string $key, mixed $default = null): mixed
    {
        return $_POST[$key] ?? $_GET[$key] ?? $default;
    }

    protected function allInput(): array
    {
        return array_merge($_GET, $_POST);
    }
}
