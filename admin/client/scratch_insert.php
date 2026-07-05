<?php
require_once __DIR__ . '/db_connection.php';
$stmt = $conn->prepare("INSERT INTO order_details (product_id, order_id, product_quantity) VALUES (1, 131, 2)");
$stmt->execute();
echo "Inserted";
