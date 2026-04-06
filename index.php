<?php
require_once 'config/db.php';
require_once 'includes/header.php';

$totalOrders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$totalDrivers = $pdo->query("SELECT COUNT(*) FROM drivers")->fetchColumn();
$newOrders = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'new'")->fetchColumn();
$completedOrders = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'completed'")->fetchColumn();
?>

<section class="hero">
    <h1>Система онлайн-заказа такси</h1>
    <p>
        Создавайте маршрут, оформляйте заказ, отслеживайте статус поездки и получайте уведомления.
        Администратор управляет заказами, назначает водителей и контролирует выполнение поездок.
    </p>
    <div class="hero-actions">
        <?php if (isLoggedIn()): ?>
            <a class="btn" href="orders/create.php">Заказать такси</a>
            <a class="btn btn-outline" href="orders/my_orders.php">Мои заказы</a>
        <?php else: ?>
            <a class="btn" href="register.php">Начать</a>
            <a class="btn btn-outline" href="login.php">Войти</a>
        <?php endif; ?>
    </div>
</section>

<div class="stats-grid">
    <div class="stat-box">
        <h3>Всего заказов</h3>
        <p><?= (int)$totalOrders ?></p>
    </div>
    <div class="stat-box">
        <h3>Водителей</h3>
        <p><?= (int)$totalDrivers ?></p>
    </div>
    <div class="stat-box">
        <h3>Новых заказов</h3>
        <p><?= (int)$newOrders ?></p>
    </div>
    <div class="stat-box">
        <h3>Завершённых поездок</h3>
        <p><?= (int)$completedOrders ?></p>
    </div>
</div>

<div class="card" style="margin-top:22px;">
    <h2 class="section-title">Как это работает</h2>
    <p>1. Клиент указывает маршрут.</p>
    <p>2. Система создаёт заказ.</p>
    <p>3. Администратор принимает заказ и назначает водителя.</p>
    <p>4. Поездка проходит этапы workflow и завершается.</p>
</div>

<?php require_once 'includes/footer.php'; ?>