<?php
require_once '../config/db.php';
require_once '../auth/admin_only.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    $stmt = $pdo->prepare("DELETE FROM drivers WHERE id = ?");
    $stmt->execute([$id]);
}

redirect('drivers.php');