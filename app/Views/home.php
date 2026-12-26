<?php
/** @var array $products */
/** @var array $categories */
?>
<h1>Каталог товаров</h1>

<div class="categories">
    <a href="/" class="<?= !isset($_GET['category']) ? 'active' : '' ?>">Все товары</a>
    <?php foreach ($categories as $cat): ?>
        <a href="/?category=<?= $cat['id'] ?>" class="<?= (isset($_GET['category']) && $_GET['category'] == $cat['id']) ? 'active' : '' ?>">
            <?= htmlspecialchars($cat['name']) ?>
        </a>
    <?php endforeach; ?>
</div>

<form method="GET" class="filter-form" style="margin-bottom:20px; display:flex; gap:10px; flex-wrap:wrap; align-items:center;">
    <?php if (!empty($_GET['category'])): ?>
        <input type="hidden" name="category" value="<?= (int)$_GET['category'] ?>">
    <?php endif; ?>
    <input type="number" name="min_price" placeholder="Цена от" value="<?= htmlspecialchars($_GET['min_price'] ?? '') ?>" style="padding:8px;">
    <input type="number" name="max_price" placeholder="Цена до" value="<?= htmlspecialchars($_GET['max_price'] ?? '') ?>" style="padding:8px;">
    <label><input type="checkbox" name="in_stock" value="1" <?= !empty($_GET['in_stock']) ? 'checked' : '' ?>> В наличии</label>
    <button type="submit">Применить</button>
</form>

<div class="products">
    <?php foreach ($products as $product): ?>
        <div class="product">
            <?php if (!empty($product['image_path'])): ?>
                <img src="/<?= htmlspecialchars($product['image_path']) ?>" alt="" style="max-width:100%; height:120px; object-fit:cover;">
            <?php endif; ?>
            <h2>
                <a href="/product?id=<?= $product['id'] ?>" style="text-decoration:none; color:#333;">
                    <?= htmlspecialchars($product['name']) ?>
                </a>
            </h2>
            <p><?= htmlspecialchars($product['description']) ?></p>
            <div class="price"><?= $product['price'] ?> руб.</div>
            <p style="font-size:13px; color:#777;">В наличии: <?= (int)($product['stock'] ?? 0) ?> шт.</p>

            <?php if (isset($_SESSION['user_id'])): ?>
                <button class="add-to-cart" data-id="<?= $product['id'] ?>">В корзину</button>
            <?php else: ?>
                <a href="/login" class="btn-login-buy">Войдите, чтобы купить</a>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</div>
</main>
<script src="/assets/app.js"></script>
</body>
</html>
