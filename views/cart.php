<?php $cart = $data['cart']; ?>
<h1>Корзина</h1>
<?php if ($cart['rows'] === []): ?>
    <p>Корзина пуста.</p>
    <a href="/catalog">Перейти в каталог</a>
<?php else: ?>
    <div class="table-scroll">
        <table>
            <thead>
                <tr><th>Товар</th><th>Цена</th><th>Количество</th><th>Сумма</th><th>Действие</th></tr>
            </thead>
            <tbody>
                <?php foreach ($cart['rows'] as $row): ?>
                    <tr>
                        <td><?= e($row['product']->name) ?></td>
                        <td><?= e(money($row['product']->price)) ?></td>
                        <td>
                            <form action="/cart/update" method="post">
                                <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                                <input type="hidden" name="product_id" value="<?= e($row['product']->id) ?>">
                                <input type="number" name="qty" min="1" step="1" required
                                    aria-label="Количество для <?= e($row['product']->name) ?>"
                                    value="<?= e($row['quantity']) ?>">
                                <button type="submit">Обновить</button>
                            </form>
                        </td>
                        <td><?= e(money($row['subtotal'])) ?></td>
                        <td>
                            <form action="/cart/remove" method="post">
                                <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                                <input type="hidden" name="product_id" value="<?= e($row['product']->id) ?>">
                                <button type="submit">Удалить</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <p>Всего товаров: <strong><?= e($cart['count']) ?></strong></p>
    <p>Итого: <strong><?= e(money($cart['total'])) ?></strong></p>
    <p><a href="/checkout">Оформить заказ</a></p>
<?php endif; ?>
