<?php

namespace App\Core;

final class View
{
    public function __construct(
        private readonly string $directory,
        private readonly string $storeName,
        private readonly int $cartCount,
        private readonly ?string $flash,
        private readonly Csrf $csrf
    ) {
    }

    public function render(string $template, array $data = [], int $status = 200): void
    {
        http_response_code($status);
        $storeName = $this->storeName;
        $cartCount = $this->cartCount;
        $flash = $this->flash;
        $csrfToken = $this->csrf->token;
        $templatePath = $this->directory . '/' . $template . '.php';

        require $this->directory . '/layout.php';
    }
}
