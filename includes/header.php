<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/functions.php';

$isNested = strpos($_SERVER['PHP_SELF'], '/orders/') !== false
    || strpos($_SERVER['PHP_SELF'], '/admin/') !== false
    || strpos($_SERVER['PHP_SELF'], '/auth/') !== false;

$base = $isNested ? '../' : '';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Taxi Booking</title>
    <link rel="stylesheet" href="<?= $base ?>assets/css/style.css">
</head>
<body>
<header class="topbar">
    <div class="container topbar-inner">
        <a href="<?= $base ?>index.php" class="logo">TAXI BOOKING</a>

        <nav class="nav">
            <a href="<?= $base ?>index.php">Главная</a>

            <?php if (isLoggedIn()): ?>
                <a href="<?= $base ?>orders/create.php">Заказать такси</a>
                <a href="<?= $base ?>orders/my_orders.php">Мои заказы</a>
                <?php if (isAdmin()): ?>
                    <a href="<?= $base ?>admin/index.php">Админка</a>
                <?php endif; ?>
                <a href="<?= $base ?>logout.php">Выход</a>
            <?php else: ?>
                <a href="<?= $base ?>login.php">Вход</a>
                <a href="<?= $base ?>register.php">Регистрация</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<div class="container page">