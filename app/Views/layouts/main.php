<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Интернет-магазин</title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
    <header>
        <div class="logo"><a href="/">МойМагазин</a></div>
        <nav>
            <a href="/">Главная</a>
            
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="/cart">Корзина (<span id="cart-count"><?= array_sum($_SESSION['cart'] ?? []) ?></span>)</a>
                <a href="/profile">ЛК (<?= htmlspecialchars($_SESSION['last_name'] . ' ' . $_SESSION['first_name']) ?>)</a>
                <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                    <a href="/admin" style="color: red; font-weight: bold;">Админка</a>
                <?php endif; ?>
                <a href="/logout">Выйти</a>
            <?php else: ?>
                <a href="/login">Войти</a>
                <a href="/register">Регистрация</a>
            <?php endif; ?>
        </nav>
    </header>
    <main>
