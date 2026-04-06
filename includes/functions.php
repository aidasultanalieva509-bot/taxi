<?php

function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function redirect($url)
{
    if (!headers_sent()) {
        header('Location: ' . $url);
        exit;
    }

    echo '<script>window.location.href=' . json_encode($url) . ';</script>';
    exit;
}

function isLoggedIn()
{
    return isset($_SESSION['user']);
}

function isAdmin()
{
    return isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin';
}

function orderStatusLabel($status)
{
    $statuses = [
        'new' => 'Новый',
        'accepted' => 'Принят',
        'driver_assigned' => 'Водитель назначен',
        'on_the_way' => 'В пути',
        'completed' => 'Завершён',
        'cancelled' => 'Отменён'
    ];

    return $statuses[$status] ?? $status;
}

function statusClass($status)
{
    return 'status-' . $status;
}

function allowedTransitions($role, $currentStatus)
{
    $map = [
        'client' => [
            'new' => ['cancelled']
        ],
        'admin' => [
            'new' => ['accepted', 'cancelled'],
            'accepted' => ['driver_assigned', 'cancelled'],
            'driver_assigned' => ['on_the_way'],
            'on_the_way' => ['completed'],
            'completed' => [],
            'cancelled' => []
        ]
    ];

    return $map[$role][$currentStatus] ?? [];
}

function logAction(PDO $pdo, $userId, $orderId, $action, $details = null)
{
    $ip = $_SERVER['REMOTE_ADDR'] ?? null;

    $stmt = $pdo->prepare("
        INSERT INTO logs (user_id, order_id, action, details, ip_address)
        VALUES (?, ?, ?, ?, ?)
    ");
    $stmt->execute([$userId, $orderId, $action, $details, $ip]);
}

function createNotification(PDO $pdo, $userId, $orderId, $message)
{
    $stmt = $pdo->prepare("
        INSERT INTO notifications (user_id, order_id, message)
        VALUES (?, ?, ?)
    ");
    $stmt->execute([$userId, $orderId, $message]);
}

function estimatePrice($distanceKm)
{
    $base = 120;
    $perKm = 25;
    return $base + ($distanceKm * $perKm);
}