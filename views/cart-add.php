<form action="/cart/add" method="post">
    <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
    <input type="hidden" name="product_id" value="<?= e($product->id) ?>">
    <button type="submit">В корзину</button>
</form>
