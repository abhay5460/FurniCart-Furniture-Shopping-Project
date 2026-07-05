<?php
require_once __DIR__ . '/db_connection.php';
$stmt = $conn->query("SELECT * FROM invoice WHERE order_id = 131 LIMIT 5");
$inv = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt2 = $conn->query("SELECT * FROM order_details ORDER BY order_id DESC LIMIT 10");
$latest_od = $stmt2->fetchAll(PDO::FETCH_ASSOC);

echo json_encode([
    'invoice_131' => $inv,
    'latest_order_details' => $latest_od
], JSON_PRETTY_PRINT);
