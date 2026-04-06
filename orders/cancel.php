<?php
require_once '../config/db.php';
require_once '../auth/client_only.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $_SESSION['user']['id']]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    redirect('my_orders.php');
}

$allowed = allowedTransitions('client', $order['status']);

if (!in_array('cancelled', $allowed, true)) {
    redirect('view.php?id=' . $id);
}

$update = $pdo->prepare("UPDATE orders SET status = 'cancelled' WHERE id = ?");
$update->execute([$id]);

logAction($pdo, $_SESSION['user']['id'], $id, 'cancel', 'Клиент отменил заказ');
createNotification($pdo, $_SESSION['user']['id'], $id, 'Ваш заказ был отменён.');

redirect('view.php?id=' . $id);