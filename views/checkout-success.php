<h1>Заказ оформлен</h1>
<p>Номер заказа — <strong><?= e($data['order']['number']) ?></strong></p>
<p>Способ доставки — <?= e($data['order']['delivery']) ?></p>
<p>Итоговая сумма — <strong><?= e(money($data['order']['total'])) ?></strong></p>
<p><a href="/catalog">Вернуться в каталог</a></p>
