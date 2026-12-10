<?php

use App\Controller\CatalogController;
use App\Controller\ErrorController;
use App\Controller\HomeController;
use App\Core\Router;
use App\Core\View;
use App\Repository\ProductRepository;

// Встроенный сервер PHP отдаёт публичные стили и логотип напрямую.
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if (PHP_SAPI === 'cli-server' && in_array($path, ['/assets/shop.css', '/assets/shop-logo.svg'], true)) {
    return false;
}

$root = dirname(__DIR__);
require $root . '/autoload.php';
require $root . '/src/Core/helpers.php';
require $root . '/config/routes.php';

$page = readJson($root . '/dataset/pages.json');
$view = new View($root . '/views', $page['store_name']);
$error = new ErrorController($view);
$products = new ProductRepository(
    $root . '/dataset/products.json',
    $root . '/dataset/categories.json'
);
$catalog = new CatalogController($view, $products, $error);

$routes = loadRoutes($root . '/dataset/routes.csv', [
    'HomeController' => new HomeController($view, $page),
    'CatalogController' => $catalog,
    'ErrorController' => $error,
]);

$routes = addCatalogRoutes($routes, $catalog);

$router = new Router($routes, Closure::fromCallable([$error, 'notFound']));
$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
