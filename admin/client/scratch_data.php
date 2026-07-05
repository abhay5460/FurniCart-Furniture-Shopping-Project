<?php
require_once __DIR__ . '/db_connection.php';

$stmt = $conn->query("SELECT * FROM order_details WHERE order_id = 131");
$order_details = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt2 = $conn->query("
    SELECT od.product_id,
           TRIM(p.product_name) AS product_name,
           p.product_price,
           od.product_quantity,
           MIN(pi.product_img) AS product_img
    FROM order_details od
    JOIN product p ON p.product_id = od.product_id
    LEFT JOIN product_image pi ON pi.product_id = od.product_id
    WHERE od.order_id = 131
    GROUP BY od.product_id, p.product_name, p.product_price, od.product_quantity
");
$joined = $stmt2->fetchAll(PDO::FETCH_ASSOC);

echo json_encode([
    'raw_order_details' => $order_details,
    'joined_result' => $joined
], JSON_PRETTY_PRINT);
