<?php

// Встроенный сервер PHP отдаёт публичные стили и логотип напрямую.
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if (PHP_SAPI === 'cli-server' && in_array($path, ['/assets/shop.css', '/assets/shop-logo.svg'], true)) {
    return false;
}

try {
    $router = require dirname(__DIR__) . '/bootstrap.php';
    $router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
} catch (Throwable $exception) {
    error_log($exception->getMessage());
    http_response_code(500);
    require dirname(__DIR__) . '/views/server-error.php';
}
