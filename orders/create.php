<?php
require_once '../config/db.php';
require_once '../auth/client_only.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $from = trim($_POST['from_address'] ?? '');
    $to = trim($_POST['to_address'] ?? '');
    $distance = (float)($_POST['distance_km'] ?? 0);
    $comment = trim($_POST['comment'] ?? '');

    if ($from === '' || $to === '' || $distance <= 0) {
        $error = 'Заполните все обязательные поля.';
    } else {
        $price = estimatePrice($distance);

        $routeStmt = $pdo->prepare("
            INSERT INTO routes (from_address, to_address, distance_km, price)
            VALUES (?, ?, ?, ?)
        ");
        $routeStmt->execute([$from, $to, $distance, $price]);
        $routeId = $pdo->lastInsertId();

        $orderStmt = $pdo->prepare("
            INSERT INTO orders (user_id, route_id, status, comment)
            VALUES (?, ?, 'new', ?)
        ");
        $orderStmt->execute([$_SESSION['user']['id'], $routeId, $comment]);
        $orderId = $pdo->lastInsertId();

        logAction($pdo, $_SESSION['user']['id'], $orderId, 'create', 'Создан новый заказ такси');
        createNotification($pdo, $_SESSION['user']['id'], $orderId, 'Ваш заказ такси успешно создан.');

        redirect('view.php?id=' . $orderId);
    }
}

require_once '../includes/header.php';
?>

<div class="form-box">
    <h1>Заказать такси</h1>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post">
        <div class="form-group">
            <label>Откуда</label>
            <input type="text" name="from_address" required>
        </div>

        <div class="form-group">
            <label>Куда</label>
            <input type="text" name="to_address" required>
        </div>

        <div class="form-group">
            <label>Расстояние (км)</label>
            <input type="number" name="distance_km" step="0.1" min="0.1" required>
        </div>

        <div class="form-group">
            <label>Комментарий</label>
            <textarea name="comment"></textarea>
        </div>

        <button class="btn" type="submit">Создать заказ</button>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>