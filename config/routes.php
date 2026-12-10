<?php

function loadRoutes(string $path, array $controllers): array
{
    $file = fopen($path, 'r');
    if ($file === false) {
        throw new RuntimeException('Не удалось открыть список маршрутов');
    }

    $routes = [];
    try {
        fgetcsv($file, 0, ';', '"', '');

        while (($row = fgetcsv($file, 0, ';', '"', '')) !== false) {
            if ($row === [null]) {
                continue;
            }

            [$method, $uri, $controller, $action] = $row;
            $routes[$uri][$method] = [$controllers[$controller], $action];
        }
    } finally {
        fclose($file);
    }

    return $routes;
}

function addCatalogRoutes(array $routes, App\Controller\CatalogController $catalog): array
{
    $routes['/product']['GET'] = [$catalog, 'show'];
    return $routes;
}
