<?php

namespace App\Core;

use Closure;

final class Router
{
    public function __construct(
        private readonly array $routes,
        private readonly Closure $notFound
    ) {
    }

    public function dispatch(string $method, string $uri): void
    {
        $path = parse_url($uri, PHP_URL_PATH) ?? '/';
        $handlers = $this->routes[$path] ?? [];

        if ($handlers === []) {
            ($this->notFound)();
            return;
        }

        if (!isset($handlers[$method])) {
            http_response_code(405);
            header('Allow: ' . implode(', ', array_keys($handlers)));
            echo 'Метод запроса не поддерживается';
            return;
        }

        $handlers[$method]();
    }
}
