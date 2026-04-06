<?php
require_once '../config/db.php';
require_once '../auth/client_only.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $pdo->prepare("
    SELECT o.*, r.from_address, r.to_address, r.distance_km, r.price, d.full_name AS driver_name, d.phone AS driver_phone, d.car_model, d.car_number
    FROM orders o
    INNER JOIN routes r ON r.id = o.route_id
    LEFT JOIN drivers d ON d.id = o.driver_id
    WHERE o.id = ? AND o.user_id = ?
");
$stmt->execute([$id, $_SESSION['user']['id']]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    redirect('my_orders.php');
}

require_once '../includes/header.php';
?>

<div class="card">
    <h1 class="section-title">Заказ #<?= (int)$order['id'] ?></h1>

    <p><strong>Маршрут:</strong> <?= e($order['from_address']) ?> → <?= e($order['to_address']) ?></p>
    <p><strong>Расстояние:</strong> <?= e($order['distance_km']) ?> км</p>
    <p><strong>Стоимость:</strong> <?= e($order['price']) ?> сом</p>
    <p><strong>Комментарий:</strong> <?= nl2br(e($order['comment'])) ?></p>
    <p>
        <strong>Статус:</strong>
        <span class="status-badge <?= e(statusClass($order['status'])) ?>">
            <?= e(orderStatusLabel($order['status'])) ?>
        </span>
    </p>

    <?php if (!empty($order['driver_name'])): ?>
        <hr>
        <p><strong>Водитель:</strong> <?= e($order['driver_name']) ?></p>
        <p><strong>Телефон водителя:</strong> <?= e($order['driver_phone']) ?></p>
        <p><strong>Авто:</strong> <?= e($order['car_model']) ?> / <?= e($order['car_number']) ?></p>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>