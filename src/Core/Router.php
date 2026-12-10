<?php

namespace App\Core;

use Closure;

final class Router
{
    public function __construct(
        private readonly array $routes,
        private readonly Closure $notFound,
        private readonly Closure $methodNotAllowed
    ) {
    }

    public function dispatch(string $method, string $uri): void
    {
        $path = parse_url($uri, PHP_URL_PATH);
        $handlers = is_string($path) ? ($this->routes[$path] ?? []) : [];

        if ($handlers === []) {
            ($this->notFound)();
            return;
        }

        if (!isset($handlers[$method])) {
            ($this->methodNotAllowed)(array_keys($handlers));
            return;
        }

        $handlers[$method]();
    }
}
