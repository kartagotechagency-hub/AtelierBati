<?php
declare(strict_types=1);

namespace App\Core;

final class Router
{
    private array $routes = [];
    private mixed $notFound = null;

    public function get(string $path, callable|array $handler, array $meta = []): void { $this->add('GET', $path, $handler, $meta); }
    public function post(string $path, callable|array $handler, array $meta = []): void { $this->add('POST', $path, $handler, $meta); }

    public function add(string $method, string $path, callable|array $handler, array $meta = []): void
    {
        $this->routes[] = compact('method', 'path', 'handler', 'meta');
    }

    public function notFound(callable|array $handler): void { $this->notFound = $handler; }

    public function dispatch(string $method, string $uri): mixed
    {
        $path = '/' . trim(parse_url($uri, PHP_URL_PATH) ?: '/', '/');
        if ($path !== '/') $path = rtrim($path, '/');
        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) continue;
            $params = $this->match($route['path'], $path);
            if ($params === null) continue;
            return $this->invoke($route['handler'], $params, $route['meta']);
        }
        if ($this->notFound) return $this->invoke($this->notFound, [], []);
        http_response_code(404);
        echo '404 Not Found';
        return null;
    }

    private function match(string $pattern, string $path): ?array
    {
        $pattern = '/' . trim($pattern, '/');
        if ($pattern !== '/') $pattern = rtrim($pattern, '/');
        $regex = preg_replace('#\{([a-zA-Z_][a-zA-Z0-9_]*)\}#', '(?P<$1>[^/]+)', $pattern);
        $regex = '#^' . $regex . '$#';
        if (preg_match($regex, $path, $m)) {
            $params = [];
            foreach ($m as $k => $v) if (is_string($k)) $params[$k] = urldecode($v);
            return $params;
        }
        return null;
    }

    private function invoke(callable|array $handler, array $params, array $meta): mixed
    {
        if (is_array($handler)) {
            [$class, $method] = $handler;
            $controller = new $class();
            if (!empty($meta['admin'])) {
                $controller->requireAdmin($meta['permission'] ?? null);
            }
            return $controller->$method($params);
        }
        return $handler($params);
    }
}
