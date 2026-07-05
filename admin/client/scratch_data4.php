<?php
require_once __DIR__ . '/db_connection.php';
$stmt = $conn->query("DESCRIBE invoice");
$inv_desc = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt2 = $conn->query("SELECT * FROM order_details ORDER BY order_id DESC LIMIT 10");
$latest_od = $stmt2->fetchAll(PDO::FETCH_ASSOC);

echo json_encode([
    'invoice_desc' => $inv_desc,
    'latest_order_details' => $latest_od
], JSON_PRETTY_PRINT);
