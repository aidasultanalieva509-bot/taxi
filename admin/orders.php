<?php
require_once '../config/db.php';
require_once '../auth/admin_only.php';

$stmt = $pdo->query("
    SELECT o.*, u.name AS client_name, r.from_address, r.to_address, r.price, d.full_name AS driver_name
    FROM orders o
    INNER JOIN users u ON u.id = o.user_id
    INNER JOIN routes r ON r.id = o.route_id
    LEFT JOIN drivers d ON d.id = o.driver_id
    ORDER BY o.id DESC
");
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

require_once '../includes/header.php';
?>

<div class="card">
    <h1 class="section-title">Управление заказами</h1>
</div>

<table class="table">
    <tr>
        <th>ID</th>
        <th>Клиент</th>
        <th>Маршрут</th>
        <th>Цена</th>
        <th>Водитель</th>
        <th>Статус</th>
        <th>Действия</th>
    </tr>
    <?php foreach ($orders as $order): ?>
        <tr>
            <td>#<?= (int)$order['id'] ?></td>
            <td><?= e($order['client_name']) ?></td>
            <td><?= e($order['from_address']) ?> → <?= e($order['to_address']) ?></td>
            <td><?= e($order['price']) ?> сом</td>
            <td><?= e($order['driver_name'] ?? '-') ?></td>
            <td>
                <span class="status-badge <?= e(statusClass($order['status'])) ?>">
                    <?= e(orderStatusLabel($order['status'])) ?>
                </span>
            </td>
            <td>
                <a class="btn" href="order_view.php?id=<?= (int)$order['id'] ?>">Открыть</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<?php require_once '../includes/footer.php'; ?>