<h1>Каталог</h1>
<form action="/catalog" method="get">
    <label>Категория
        <select name="category">
            <option value="">Все категории</option>
            <?php foreach ($data['categories'] as $category): ?>
                <option value="<?= e($category->id) ?>" <?= $data['selectedCategory'] === (string) $category->id ? 'selected' : '' ?>>
                    <?= e($category->name) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>Сортировка
        <select name="sort">
            <option value="name" <?= $data['sort'] === 'name' ? 'selected' : '' ?>>По названию</option>
            <option value="price" <?= $data['sort'] === 'price' ? 'selected' : '' ?>>По цене</option>
        </select>
    </label>
    <button type="submit">Применить</button>
    <a href="/catalog">Сбросить</a>
</form>
<p>Найдено товаров: <?= e(count($data['products'])) ?></p>
<?php if ($data['products'] === []): ?>
    <p>Товары не найдены.</p>
<?php endif; ?>
<section class="products">
    <?php foreach ($data['products'] as $product): ?>
        <article class="card">
            <h2><a href="/product?id=<?= e($product->id) ?>"><?= e($product->name) ?></a></h2>
            <p><?= e($product->category->name) ?></p>
            <p><?= e(money($product->price)) ?> · Осталось <?= e($product->stock) ?></p>
            <?php require __DIR__ . '/cart-add.php'; ?>
        </article>
    <?php endforeach; ?>
</section>
