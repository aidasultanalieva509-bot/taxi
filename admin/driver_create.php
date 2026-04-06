<?php
require_once '../config/db.php';
require_once '../auth/admin_only.php';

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
        $stmt = $pdo->prepare("
            INSERT INTO drivers (full_name, phone, car_model, car_number, status)
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->execute([$fullName, $phone, $carModel, $carNumber, $status]);

        redirect('drivers.php');
    }
}

require_once '../includes/header.php';
?>

<div class="form-box">
    <h1>Добавить водителя</h1>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post">
        <div class="form-group">
            <label>ФИО</label>
            <input type="text" name="full_name" required>
        </div>

        <div class="form-group">
            <label>Телефон</label>
            <input type="text" name="phone" required>
        </div>

        <div class="form-group">
            <label>Модель авто</label>
            <input type="text" name="car_model" required>
        </div>

        <div class="form-group">
            <label>Номер авто</label>
            <input type="text" name="car_number" required>
        </div>

        <div class="form-group">
            <label>Статус</label>
            <select name="status">
                <option value="free">free</option>
                <option value="busy">busy</option>
            </select>
        </div>

        <button class="btn" type="submit">Сохранить</button>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>