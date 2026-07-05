<?php
require_once __DIR__ . '/db_connection.php';
$stmt = $conn->query("SELECT * FROM order_details LIMIT 5");
$all = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt2 = $conn->query("SELECT * FROM orders WHERE order_id = 131");
$order = $stmt2->fetchAll(PDO::FETCH_ASSOC);

echo json_encode([
    'sample_order_details' => $all,
    'order_131' => $order
], JSON_PRETTY_PRINT);
