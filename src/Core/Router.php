<?php

namespace DonorNexa\Core;

class Router
{
    private array $routes = [];

    public function get(string $path, callable $callback): void
    {
        $this->addRoute('GET', $path, $callback);
    }

    public function post(string $path, callable $callback): void
    {
        $this->addRoute('POST', $path, $callback);
    }

    private function addRoute(string $method, string $path, callable $callback): void
    {
        $this->routes[$method][$this->normalise($path)] = $callback;
    }

    public function dispatch(string $method, string $uri): void
    {
        $method = strtoupper($method);

        if ($method === 'HEAD') {
            $method = 'GET';
        }

        $path = parse_url($uri, PHP_URL_PATH);
        $path = is_string($path) ? rawurldecode($path) : '/';

        $basePath = $this->basePath();

        if (
            $basePath !== ''
            && ($path === $basePath || strpos($path, $basePath . '/') === 0)
        ) {
            $path = substr($path, strlen($basePath));
        }

        if ($path === '/index.php' || strpos($path, '/index.php/') === 0) {
            $path = substr($path, strlen('/index.php'));
        }

        $path = $this->normalise($path);

        $callback = $this->routes[$method][$path] ?? null;

        if ($callback !== null) {
            call_user_func($callback);
            return;
        }

        http_response_code(404);

        $errorPage = dirname(__DIR__, 2) . '/templates/errors/404.php';

        if (is_file($errorPage) && filesize($errorPage) > 0) {
            require $errorPage;
            return;
        }

        echo '<h1>404 - Page Not Found</h1>';
        echo '<p>Requested route: ' . htmlspecialchars($path, ENT_QUOTES, 'UTF-8') . '</p>';
    }

    private function basePath(): string
    {
        $scriptName = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? ''));
        $dir = rtrim(dirname($scriptName), '/');

        return $dir === '.' ? '' : $dir;
    }

    private function normalise(string $path): string
    {
        $path = '/' . trim($path, '/');

        return $path === '//' ? '/' : $path;
    }
}