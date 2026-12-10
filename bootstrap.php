<?php

use App\Controller\CartController;
use App\Controller\CatalogController;
use App\Controller\CheckoutController;
use App\Controller\ErrorController;
use App\Controller\HomeController;
use App\Core\Csrf;
use App\Core\Router;
use App\Core\View;
use App\Repository\OrderRepository;
use App\Repository\ProductRepository;
use App\Service\CartService;
use App\Service\OrderValidator;

$root = __DIR__;
require $root . '/autoload.php';
require $root . '/src/Core/helpers.php';
require $root . '/config/routes.php';

session_start();
$_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));
$csrf = new Csrf($_SESSION['csrf_token']);

$page = readJson($root . '/dataset/pages.json');
$products = new ProductRepository(
    $root . '/dataset/products.json',
    $root . '/dataset/categories.json',
    $root . '/dataset/cart/products.json'
);
$cart = new CartService($products, $_SESSION['cart'] ?? []);
$flash = null;
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
}
$view = new View($root . '/views', $page['store_name'], $cart->summary()['count'], $flash, $csrf);
$error = new ErrorController($view);
$catalog = new CatalogController($view, $products, $error);
$cartController = new CartController($view, $cart, $csrf);
$methods = array_column(readJson($root . '/dataset/delivery_methods.json'), null, 'id');
$orders = new OrderRepository($root . '/var/orders.json', $root . '/dataset/orders_seed.json');
$checkout = new CheckoutController(
    $view,
    $cart,
    $methods,
    new OrderValidator(),
    $orders,
    $error,
    $csrf
);

$routes = loadRoutes($root . '/dataset/routes.csv', [
    'HomeController' => new HomeController($view, $page),
    'CatalogController' => $catalog,
    'ErrorController' => $error,
]);

$routes = addShopRoutes($routes, $catalog, $cartController, $checkout);

return new Router(
    $routes,
    Closure::fromCallable([$error, 'notFound']),
    Closure::fromCallable([$error, 'methodNotAllowed'])
);
