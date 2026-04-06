<?php
require_once '../config/db.php';
require_once '../auth/admin_only.php';

$stmt = $pdo->query("
    SELECT l.*, u.name, o.id AS order_number
    FROM logs l
    LEFT JOIN users u ON u.id = l.user_id
    LEFT JOIN orders o ON o.id = l.order_id
    ORDER BY l.id DESC
");
$logs = $stmt->fetchAll(PDO::FETCH_ASSOC);

require_once '../includes/header.php';
?>

<div class="card">
    <h1 class="section-title">Журнал действий</h1>
</div>

<table class="table">
    <tr>
        <th>ID</th>
        <th>Пользователь</th>
        <th>Заказ</th>
        <th>Действие</th>
        <th>Описание</th>
        <th>IP</th>
        <th>Дата</th>
    </tr>
    <?php foreach ($logs as $log): ?>
        <tr>
            <td><?= (int)$log['id'] ?></td>
            <td><?= e($log['name'] ?? 'Система') ?></td>
            <td><?= e($log['order_number'] ?? '-') ?></td>
            <td><?= e($log['action']) ?></td>
            <td><?= e($log['details']) ?></td>
            <td><?= e($log['ip_address']) ?></td>
            <td><?= e($log['created_at']) ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<?php require_once '../includes/footer.php'; ?>