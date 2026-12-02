<h1>Каталог</h1><p class="muted">Учебные товары</p>
<?php if (!$items): ?><p>Товаров пока нет.</p><?php endif; ?>
<div class="grid"><?php foreach ($items as $item): ?><article class="card"><p class="muted">Товар №<?= e((string)$item['id']) ?></p><h2><?= e($item['name']) ?></h2><strong><?= e((string)$item['price']) ?> ₽</strong></article><?php endforeach; ?></div>
