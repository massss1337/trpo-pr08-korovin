<?php $product = $data['product']; ?>
<h1><?= e($product->name) ?></h1>
<p>Категория — <?= e($product->category->name) ?></p>
<p>Цена — <?= e(money($product->price)) ?></p>
<p>В наличии — <?= e($product->stock) ?></p>
<?php require __DIR__ . '/cart-add.php'; ?>
<p><a href="/catalog">Назад в каталог</a></p>
