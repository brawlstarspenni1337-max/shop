<?php
/** @var array $product */
?>
<h1><?= htmlspecialchars($product['name']) ?></h1>

<div class="product-page" style="display:flex; gap:30px; flex-wrap:wrap;">
    <div style="flex:1; min-width:250px;">
        <?php if (!empty($product['image_path'])): ?>
            <img src="/<?= htmlspecialchars($product['image_path']) ?>" alt="" style="max-width:100%; border-radius:8px;">
        <?php else: ?>
            <div style="width:100%; height:250px; background:#eee; border-radius:8px; display:flex; align-items:center; justify-content:center; color:#999;">Нет фото</div>
        <?php endif; ?>
    </div>
    <div style="flex:2; min-width:250px;">
        <p><strong>Цена:</strong> <span style="color:#e74c3c; font-size:22px; font-weight:bold;"><?= $product['price'] ?> руб.</span></p>
        <p><strong>Наличие:</strong> <?= (int)($product['stock'] ?? 0) ?> шт.</p>
        <p><?= nl2br(htmlspecialchars($product['description'])) ?></p>

        <?php if (isset($_SESSION['user_id'])): ?>
            <button class="add-to-cart" data-id="<?= $product['id'] ?>">В корзину</button>
        <?php else: ?>
            <a href="/login" class="btn-login-buy">Войдите, чтобы купить</a>
        <?php endif; ?>

        <p style="margin-top:20px;"><a href="/">&larr; Назад в каталог</a></p>
    </div>
</div>
</main>
<script src="/assets/app.js"></script>
</body>
</html>
