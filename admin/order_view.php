<?php
require_once '../config/db.php';
require_once '../auth/admin_only.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $pdo->prepare("
    SELECT o.*, u.name AS client_name, u.phone AS client_phone, r.from_address, r.to_address, r.distance_km, r.price, d.full_name AS driver_name
    FROM orders o
    INNER JOIN users u ON u.id = o.user_id
    INNER JOIN routes r ON r.id = o.route_id
    LEFT JOIN drivers d ON d.id = o.driver_id
    WHERE o.id = ?
");
$stmt->execute([$id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    redirect('orders.php');
}

$drivers = $pdo->query("SELECT * FROM drivers ORDER BY full_name ASC")->fetchAll(PDO::FETCH_ASSOC);
$availableTransitions = allowedTransitions('admin', $order['status']);

require_once '../includes/header.php';
?>

<div class="card">
    <h1 class="section-title">Заказ #<?= (int)$order['id'] ?></h1>

    <p><strong>Клиент:</strong> <?= e($order['client_name']) ?></p>
    <p><strong>Телефон клиента:</strong> <?= e($order['client_phone']) ?></p>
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
    <p><strong>Водитель:</strong> <?= e($order['driver_name'] ?? '-') ?></p>
</div>

<?php if ($order['status'] === 'accepted' || $order['status'] === 'driver_assigned' || $order['driver_id'] === null): ?>
    <div class="form-box" style="margin-bottom:20px;">
        <h2>Назначить водителя</h2>

        <form method="post" action="order_status.php">
            <input type="hidden" name="id" value="<?= (int)$order['id'] ?>">
            <input type="hidden" name="action_type" value="assign_driver">

            <div class="form-group">
                <label>Водитель</label>
                <select name="driver_id" required>
                    <option value="">Выберите водителя</option>
                    <?php foreach ($drivers as $driver): ?>
                        <option value="<?= (int)$driver['id'] ?>" <?= $order['driver_id'] == $driver['id'] ? 'selected' : '' ?>>
                            <?= e($driver['full_name']) ?> (<?= e($driver['car_model']) ?> / <?= e($driver['car_number']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button class="btn" type="submit">Назначить водителя</button>
        </form>
    </div>
<?php endif; ?>

<?php if (!empty($availableTransitions)): ?>
    <div class="card">
        <h2 class="section-title">Смена статуса</h2>
        <div class="actions">
            <?php foreach ($availableTransitions as $nextStatus): ?>
                <a class="btn btn-green" href="order_status.php?id=<?= (int)$order['id'] ?>&status=<?= urlencode($nextStatus) ?>">
                    Перевести в <?= e(orderStatusLabel($nextStatus)) ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>