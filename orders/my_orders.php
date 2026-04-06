<?php
require_once '../config/db.php';
require_once '../auth/client_only.php';

$stmt = $pdo->prepare("
    SELECT o.*, r.from_address, r.to_address, r.distance_km, r.price, d.full_name AS driver_name
    FROM orders o
    INNER JOIN routes r ON r.id = o.route_id
    LEFT JOIN drivers d ON d.id = o.driver_id
    WHERE o.user_id = ?
    ORDER BY o.id DESC
");
$stmt->execute([$_SESSION['user']['id']]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

$notifStmt = $pdo->prepare("
    SELECT * FROM notifications
    WHERE user_id = ?
    ORDER BY id DESC
");
$notifStmt->execute([$_SESSION['user']['id']]);
$notifications = $notifStmt->fetchAll(PDO::FETCH_ASSOC);

require_once '../includes/header.php';
?>

<div class="card">
    <h1 class="section-title">Мои заказы</h1>
</div>

<?php if ($notifications): ?>
    <div class="card">
        <h2 class="section-title">Уведомления</h2>
        <?php foreach ($notifications as $notification): ?>
            <p><?= e($notification['message']) ?> — <?= e($notification['created_at']) ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<table class="table">
    <tr>
        <th>ID</th>
        <th>Маршрут</th>
        <th>Км</th>
        <th>Цена</th>
        <th>Водитель</th>
        <th>Статус</th>
        <th>Действия</th>
    </tr>
    <?php foreach ($orders as $order): ?>
        <tr>
            <td>#<?= (int)$order['id'] ?></td>
            <td><?= e($order['from_address']) ?> → <?= e($order['to_address']) ?></td>
            <td><?= e($order['distance_km']) ?></td>
            <td><?= e($order['price']) ?> сом</td>
            <td><?= e($order['driver_name'] ?? '-') ?></td>
            <td>
                <span class="status-badge <?= e(statusClass($order['status'])) ?>">
                    <?= e(orderStatusLabel($order['status'])) ?>
                </span>
            </td>
            <td>
                <div class="actions">
                    <a class="btn" href="view.php?id=<?= (int)$order['id'] ?>">Открыть</a>
                    <?php if (in_array('cancelled', allowedTransitions('client', $order['status']), true)): ?>
                        <a class="btn btn-danger" href="cancel.php?id=<?= (int)$order['id'] ?>" onclick="return confirm('Отменить заказ?')">Отменить</a>
                    <?php endif; ?>
                </div>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<?php require_once '../includes/footer.php'; ?>