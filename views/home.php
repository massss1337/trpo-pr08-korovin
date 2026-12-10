<h1><?= e($data['page']['store_name']) ?></h1>
<p><?= e($data['page']['tagline']) ?></p>
<h2>Преимущества</h2>
<ul>
    <?php foreach ($data['page']['benefits'] as $benefit): ?>
        <li><?= e($benefit) ?></li>
    <?php endforeach; ?>
</ul>
<p><a href="/catalog">Перейти в каталог</a></p>
