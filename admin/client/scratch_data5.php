<?php
require_once __DIR__ . '/db_connection.php';
$stmt = $conn->query("SELECT * FROM orders ORDER BY order_id DESC LIMIT 10");
$latest_orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode([
    'latest_orders' => $latest_orders
], JSON_PRETTY_PRINT);
