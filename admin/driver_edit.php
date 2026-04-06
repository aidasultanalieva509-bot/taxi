<?php
require_once '../config/db.php';
require_once '../auth/admin_only.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $pdo->prepare("SELECT * FROM drivers WHERE id = ?");
$stmt->execute([$id]);
$driver = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$driver) {
    redirect('drivers.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $carModel = trim($_POST['car_model'] ?? '');
    $carNumber = trim($_POST['car_number'] ?? '');
    $status = trim($_POST['status'] ?? 'free');

    if ($fullName === '' || $phone === '' || $carModel === '' || $carNumber === '') {
        $error = 'Заполните все поля.';
    } else {
        $update = $pdo->prepare("
            UPDATE drivers
            SET full_name = ?, phone = ?, car_model = ?, car_number = ?, status = ?
            WHERE id = ?
        ");
        $update->execute([$fullName, $phone, $carModel, $carNumber, $status, $id]);

        redirect('drivers.php');
    }
}

require_once '../includes/header.php';
?>

<div class="form-box">
    <h1>Редактировать водителя</h1>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post">
        <div class="form-group">
            <label>ФИО</label>
            <input type="text" name="full_name" value="<?= e($driver['full_name']) ?>" required>
        </div>

        <div class="form-group">
            <label>Телефон</label>
            <input type="text" name="phone" value="<?= e($driver['phone']) ?>" required>
        </div>

        <div class="form-group">
            <label>Модель авто</label>
            <input type="text" name="car_model" value="<?= e($driver['car_model']) ?>" required>
        </div>

        <div class="form-group">
            <label>Номер авто</label>
            <input type="text" name="car_number" value="<?= e($driver['car_number']) ?>" required>
        </div>

        <div class="form-group">
            <label>Статус</label>
            <select name="status">
                <option value="free" <?= $driver['status'] === 'free' ? 'selected' : '' ?>>free</option>
                <option value="busy" <?= $driver['status'] === 'busy' ? 'selected' : '' ?>>busy</option>
            </select>
        </div>

        <button class="btn" type="submit">Сохранить</button>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>