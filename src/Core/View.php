<?php

namespace App\Core;

final class View
{
    public function __construct(
        private readonly string $directory,
        private readonly string $storeName
    ) {
    }

    public function render(string $template, array $data = [], int $status = 200): void
    {
        http_response_code($status);
        $storeName = $this->storeName;
        $templatePath = $this->directory . '/' . $template . '.php';

        require $this->directory . '/layout.php';
    }
}
