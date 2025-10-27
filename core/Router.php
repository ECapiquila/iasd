<?php

namespace Core;

class Router
{
    private array $routes = [];

    public function add(string $method, string $uri, callable $action): void
    {
        $this->routes[strtoupper($method)][$this->normalize($uri)] = $action;
    }

    public function dispatch(string $method, string $uri)
    {
        $method = strtoupper($method);
        $path = parse_url($uri, PHP_URL_PATH);
        $normalized = $this->normalize($path);

        if (!empty($this->routes[$method])) {
            foreach ($this->routes[$method] as $route => $action) {
                $pattern = preg_replace('#\{([^/]+)\}#', '([^/]+)', $route);
                if (preg_match('#^' . $pattern . '$#', $normalized, $matches)) {
                    array_shift($matches);
                    return call_user_func_array($action, $matches);
                }
            }
        }

        http_response_code(404);
        include __DIR__ . '/../app/views/errors/404.php';
        exit;
    }

    private function normalize(string $uri): string
    {
        return '/' . trim($uri, '/');
    }
}
