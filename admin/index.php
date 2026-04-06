<?php
require_once '../config/db.php';
require_once '../auth/admin_only.php';
require_once '../includes/header.php';

$totalOrders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$totalDrivers = $pdo->query("SELECT COUNT(*) FROM drivers")->fetchColumn();
$totalUsers = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'client'")->fetchColumn();
$newOrders = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'new'")->fetchColumn();
?>

<div class="stats-grid">
    <div class="stat-box">
        <h3>Заказы</h3>
        <p><?= (int)$totalOrders ?></p>
    </div>
    <div class="stat-box">
        <h3>Клиенты</h3>
        <p><?= (int)$totalUsers ?></p>
    </div>
    <div class="stat-box">
        <h3>Водители</h3>
        <p><?= (int)$totalDrivers ?></p>
    </div>
    <div class="stat-box">
        <h3>Новые заказы</h3>
        <p><?= (int)$newOrders ?></p>
    </div>
</div>

<div class="card" style="margin-top:22px;">
    <div class="actions">
        <a class="btn" href="orders.php">Управление заказами</a>
        <a class="btn" href="drivers.php">Водители</a>
        <a class="btn" href="notifications.php">Уведомления</a>
        <a class="btn" href="logs.php">Журнал</a>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>