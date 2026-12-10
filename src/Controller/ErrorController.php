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
}
