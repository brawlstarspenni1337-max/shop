<?php 
/** @var array $orders */
?>
<h1>Личный кабинет</h1>
<p>Привет, <strong><?= htmlspecialchars($_SESSION['last_name'] . ' ' . $_SESSION['first_name']) ?></strong>!</p>
<h3>Ваши заказы:</h3>
<?php if (empty($orders)): ?>
    <p>У вас пока нет заказов.</p>
<?php else: ?>
    <table class="cart-table">
        <tr><th>№ Заказа</th><th>Сумма</th><th>Статус</th><th>Дата</th></tr>
        <?php foreach ($orders as $order): ?>
            <tr>
                <td>#<?= $order['id'] ?></td>
                <td><?= $order['total_price'] ?> руб.</td>
                <td><strong><?= $order['status'] ?></strong></td>
                <td><?= date('d.m.Y H:i', strtotime($order['created_at'])) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>
</main>
</body>
</html>
