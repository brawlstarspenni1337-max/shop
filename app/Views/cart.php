<?php 
/** @var array $cartItems */
/** @var float $total */
?>
<h1>Ваша корзина</h1>
<?php if (empty($cartItems)): ?>
    <p>Корзина пуста. <a href="/">Перейти к покупкам</a></p>
<?php else: ?>
    <table class="cart-table">
        <tr><th>Товар</th><th>Цена</th><th>Кол-во</th><th>Сумма</th><th>Действие</th></tr>
        <?php foreach ($cartItems as $item): ?>
            <tr>
                <td><?= htmlspecialchars($item['name']) ?></td>
                <td><?= $item['price'] ?> руб.</td>
                <td>
                    <div class="qty-control">
                        <form action="/cart/update" method="POST">
                            <input type="hidden" name="id" value="<?= $item['id'] ?>">
                            <input type="hidden" name="action" value="minus">
                            <button type="submit" class="btn-qty">-</button>
                        </form>
                        <span class="qty-value"><?= $item['qty'] ?></span>
                        <form action="/cart/update" method="POST">
                            <input type="hidden" name="id" value="<?= $item['id'] ?>">
                            <input type="hidden" name="action" value="plus">
                            <button type="submit" class="btn-qty">+</button>
                        </form>
                    </div>
                </td>
                <td><?= $item['sum'] ?> руб.</td>
                <td>
                    <form action="/cart/remove" method="POST">
                        <input type="hidden" name="id" value="<?= $item['id'] ?>">
                        <button type="submit" class="btn-remove">Удалить</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        <tr>
            <td colspan="3"><strong>Итого:</strong></td>
            <td colspan="2"><strong><?= $total ?> руб.</strong></td>
        </tr>
    </table>
    <form action="/checkout" method="POST" style="margin-top: 20px;">
        <button type="submit" class="btn-checkout">Оформить заказ</button>
    </form>
<?php endif; ?>
</main>
</body>
</html>
