<?php
require_once '../config/db.php';
require_once '../auth/admin_only.php';

$drivers = $pdo->query("SELECT * FROM drivers ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);

require_once '../includes/header.php';
?>

<div class="card">
    <div class="actions">
        <h1 class="section-title" style="margin:0; margin-right:auto;">Водители</h1>
        <a class="btn" href="driver_create.php">Добавить водителя</a>
    </div>
</div>

<table class="table">
    <tr>
        <th>ID</th>
        <th>ФИО</th>
        <th>Телефон</th>
        <th>Авто</th>
        <th>Номер</th>
        <th>Статус</th>
        <th>Действия</th>
    </tr>
    <?php foreach ($drivers as $driver): ?>
        <tr>
            <td><?= (int)$driver['id'] ?></td>
            <td><?= e($driver['full_name']) ?></td>
            <td><?= e($driver['phone']) ?></td>
            <td><?= e($driver['car_model']) ?></td>
            <td><?= e($driver['car_number']) ?></td>
            <td><?= e($driver['status']) ?></td>
            <td>
                <div class="actions">
                    <a class="btn" href="driver_edit.php?id=<?= (int)$driver['id'] ?>">Редактировать</a>
                    <a class="btn btn-danger" href="driver_delete.php?id=<?= (int)$driver['id'] ?>" onclick="return confirm('Удалить водителя?')">Удалить</a>
                </div>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<?php require_once '../includes/footer.php'; ?>