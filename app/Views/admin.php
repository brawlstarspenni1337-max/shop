<?php
/** @var array $orders */
/** @var array $products */
/** @var array $categories */

$orders     = $orders ?? [];
$products   = $products ?? [];
$categories = $categories ?? [];
$error      = $error ?? '';
?>
<?php if (($_SESSION['role'] ?? '') !== 'admin'): ?>
<div class="auth-box">
    <h1>Вход в админку</h1>
    <?php if ($error): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
    <form method="POST">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Пароль" required>
        <button type="submit" name="admin_login">Войти</button>
    </form>
</div>
</main></body></html>
<?php exit; endif; ?>

<h1>Админка</h1>

<h3>Заказы</h3>
<?php foreach ($orders as $o): ?>
    <form method="POST" style="margin-bottom:5px;">
        #<?= (int)$o['id'] ?> <?= htmlspecialchars($o['user_name'] ?? '') ?> - <?= htmlspecialchars((string)$o['total_price']) ?>р.
        <input type="hidden" name="order_id" value="<?= (int)$o['id'] ?>">
        <select name="status">
            <option <?= $o['status'] == 'Новый' ? 'selected' : '' ?>>Новый</option>
            <option <?= $o['status'] == 'В обработке' ? 'selected' : '' ?>>В обработке</option>
            <option <?= $o['status'] == 'Доставлен' ? 'selected' : '' ?>>Доставлен</option>
        </select>
        <button type="submit">OK</button>
    </form>
<?php endforeach; ?>

<h3>Категории</h3>
<form method="POST">
    <input name="name" placeholder="Имя" required>
    <input name="slug" placeholder="slug" required>
    <button type="submit" name="add_cat">Добавить</button>
</form>
<?php foreach ($categories as $c): ?>
    <div><?= htmlspecialchars($c['name'] ?? '') ?> <a href="/admin?del_cat=<?= (int)$c['id'] ?>">удалить</a></div>
<?php endforeach; ?>

<h3>Товары</h3>
<form method="POST">
    <select name="category_id">
        <?php foreach ($categories as $c): ?>
            <option value="<?= (int)$c['id'] ?>"><?= htmlspecialchars($c['name'] ?? '') ?></option>
        <?php endforeach; ?>
    </select>
    <input name="name" placeholder="Название" required>
    <input name="description" placeholder="Описание">
    <input type="number" name="price" placeholder="Цена" required>
    <button type="submit" name="add_prod">Добавить</button>
</form>
<?php foreach ($products as $p): ?>
    <div><?= htmlspecialchars($p['name'] ?? '') ?> - <?= htmlspecialchars((string)$p['price']) ?>р. <a href="/admin?del_prod=<?= (int)$p['id'] ?>">удалить</a></div>
<?php endforeach; ?>
</main>
</body>
</html>
