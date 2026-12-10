<?php

function e(string|int $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function money(int $value): string
{
    return number_format($value, 0, ',', ' ') . ' ₽';
}

function readJson(string $path): array
{
    if (!is_readable($path)) {
        throw new RuntimeException('Файл данных недоступен: ' . basename($path));
    }

    $content = file_get_contents($path);
    if ($content === false) {
        throw new RuntimeException('Не удалось прочитать данные');
    }

    return json_decode($content, true, 512, JSON_THROW_ON_ERROR);
}
