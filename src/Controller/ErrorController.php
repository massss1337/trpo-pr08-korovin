<?php

namespace App\Controller;

use App\Core\View;

final class ErrorController
{
    public function __construct(private readonly View $view)
    {
    }

    public function notFound(): void
    {
        $this->view->render('error', [
            'title' => 'Страница не найдена',
            'message' => 'Проверь адрес или вернись в каталог.',
        ], 404);
    }

    public function methodNotAllowed(array $allowed): void
    {
        header('Allow: ' . implode(', ', $allowed));
        $this->view->render('error', [
            'title' => 'Метод запроса не поддерживается',
            'message' => 'Открой страницу магазина и выполни действие через форму.',
        ], 405);
    }
}
