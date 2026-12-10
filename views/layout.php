<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="/assets/shop.css">
    <title><?= e($data['title'] ?? $storeName) ?> · <?= e($storeName) ?></title>
</head>
<body>
<header>
    <nav>
        <a class="brand" href="/">
            <img src="/assets/shop-logo.svg" alt="" width="34" height="34">
            <?= e($storeName) ?>
        </a>
        <a href="/catalog">Каталог</a>
        <a href="/about">О магазине</a>
    </nav>
</header>
<main>
    <?php require $templatePath; ?>
</main>
</body>
</html>
