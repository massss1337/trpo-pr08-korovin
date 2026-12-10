<h1>Оформление заказа</h1>
<p>Товары — <?= e(money($data['cartTotal'])) ?>. Стоимость доставки зависит от способа.</p>
<?php if (isset($data['errors']['form'])): ?>
    <p class="error" role="alert"><?= e($data['errors']['form']) ?></p>
<?php endif; ?>
<form class="checkout-form" action="/checkout" method="post" novalidate>
    <input type="hidden" name="csrf_token" value="<?= e($data['csrfToken']) ?>">
    <label>Имя
        <input type="text" name="name" value="<?= e($data['values']['name'] ?? '') ?>" required>
        <?php if (isset($data['errors']['name'])): ?>
            <span class="error"><?= e($data['errors']['name']) ?></span>
        <?php endif; ?>
    </label>
    <label>Email
        <input type="email" name="email" value="<?= e($data['values']['email'] ?? '') ?>">
        <?php if (isset($data['errors']['email'])): ?>
            <span class="error"><?= e($data['errors']['email']) ?></span>
        <?php endif; ?>
    </label>
    <label>Телефон
        <input type="tel" name="phone" value="<?= e($data['values']['phone'] ?? '') ?>">
        <?php if (isset($data['errors']['phone'])): ?>
            <span class="error"><?= e($data['errors']['phone']) ?></span>
        <?php endif; ?>
    </label>
    <label>Способ доставки
        <select name="delivery" required>
            <option value="">Выбери доставку</option>
            <?php foreach ($data['methods'] as $method): ?>
                <option value="<?= e($method['id']) ?>" <?= ($data['values']['delivery'] ?? '') === $method['id'] ? 'selected' : '' ?>>
                    <?= e($method['title']) ?> — <?= e(money($method['price'])) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?php if (isset($data['errors']['delivery'])): ?>
            <span class="error"><?= e($data['errors']['delivery']) ?></span>
        <?php endif; ?>
    </label>
    <label>Адрес для курьера
        <input type="text" name="address" value="<?= e($data['values']['address'] ?? '') ?>">
        <?php if (isset($data['errors']['address'])): ?>
            <span class="error"><?= e($data['errors']['address']) ?></span>
        <?php endif; ?>
    </label>
    <button type="submit">Оформить заказ</button>
</form>
<p><a href="/cart">Вернуться в корзину</a></p>
