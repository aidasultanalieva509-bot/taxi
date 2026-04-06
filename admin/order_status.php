<?php
require_once '../config/db.php';
require_once '../auth/admin_only.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action_type'] ?? '') === 'assign_driver') {
    $id = (int)($_POST['id'] ?? 0);
    $driverId = (int)($_POST['driver_id'] ?? 0);

    $stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
    $stmt->execute([$id]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$order) {
        redirect('orders.php');
    }

    $driverStmt = $pdo->prepare("SELECT * FROM drivers WHERE id = ?");
    $driverStmt->execute([$driverId]);
    $driver = $driverStmt->fetch(PDO::FETCH_ASSOC);

    if (!$driver) {
        redirect('order_view.php?id=' . $id);
    }

    $update = $pdo->prepare("UPDATE orders SET driver_id = ?, status = 'driver_assigned' WHERE id = ?");
    $update->execute([$driverId, $id]);

    $pdo->prepare("UPDATE drivers SET status = 'busy' WHERE id = ?")->execute([$driverId]);

    logAction($pdo, $_SESSION['user']['id'], $id, 'assign_driver', 'Назначен водитель: ' . $driver['full_name']);
    createNotification($pdo, $order['user_id'], $id, 'Вам назначен водитель: ' . $driver['full_name']);

    redirect('order_view.php?id=' . $id);
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$newStatus = trim($_GET['status'] ?? '');

$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->execute([$id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    redirect('orders.php');
}

$allowed = allowedTransitions('admin', $order['status']);

if (!in_array($newStatus, $allowed, true)) {
    redirect('order_view.php?id=' . $id);
}

$update = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
$update->execute([$newStatus, $id]);

if ($newStatus === 'completed' || $newStatus === 'cancelled') {
    if (!empty($order['driver_id'])) {
        $pdo->prepare("UPDATE drivers SET status = 'free' WHERE id = ?")->execute([$order['driver_id']]);
    }
}

logAction($pdo, $_SESSION['user']['id'], $id, 'status_change', 'Статус изменён: ' . $order['status'] . ' -> ' . $newStatus);
createNotification($pdo, $order['user_id'], $id, 'Статус вашего заказа изменён на: ' . orderStatusLabel($newStatus));

redirect('order_view.php?id=' . $id);