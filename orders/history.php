<?php
include '../config/db.php';
$user_id = $_SESSION['user']['id'];
$result = mysqli_query($conn, "SELECT orders.*, routes.from_address, routes.to_address
FROM orders
JOIN routes ON orders.route_id=routes.id
WHERE user_id=$user_id ORDER BY orders.id DESC");

while($row = mysqli_fetch_assoc($result)) {
    echo "<p>{$row['from_address']} → {$row['to_address']} | {$row['status']} | {$row['price']} сом</p>";
}
?>