<div class="auth-box">
    <h1>Вход</h1>
    <?php if (isset($error)): ?><p class="error"><?= $error ?></p><?php endif; ?>
    <form method="POST">
        <!-- type="text", чтобы принимало и почту, и телефон -->
        <input type="text" name="login" placeholder="Email или Телефон" required>
        <input type="password" name="password" placeholder="Пароль" required>
        <button type="submit">Войти</button>
    </form>
    <p>Нет аккаунта? <a href="/register">Регистрация</a></p>
</div>
</main>
</body>
</html>
