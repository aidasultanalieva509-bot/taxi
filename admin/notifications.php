<?php
require_once '../config/db.php';
require_once '../auth/admin_only.php';

$stmt = $pdo->query("
    SELECT n.*, u.name, o.id AS order_number
    FROM notifications n
    INNER JOIN users u ON u.id = n.user_id
    LEFT JOIN orders o ON o.id = n.order_id
    ORDER BY n.id DESC
");
$notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);

require_once '../includes/header.php';
?>

<div class="card">
    <h1 class="section-title">Уведомления</h1>
</div>

<table class="table">
    <tr>
        <th>ID</th>
        <th>Пользователь</th>
        <th>Заказ</th>
        <th>Сообщение</th>
        <th>Дата</th>
    </tr>
    <?php foreach ($notifications as $notification): ?>
        <tr>
            <td><?= (int)$notification['id'] ?></td>
            <td><?= e($notification['name']) ?></td>
            <td><?= e($notification['order_number'] ?? '-') ?></td>
            <td><?= e($notification['message']) ?></td>
            <td><?= e($notification['created_at']) ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<?php require_once '../includes/footer.php'; ?>