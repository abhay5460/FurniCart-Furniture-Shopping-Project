<?php
require_once __DIR__ . '/db_connection.php';

$tables = ['order_details', 'product', 'product_image', 'orders'];
$output = [];

foreach ($tables as $table) {
    try {
        $stmt = $conn->query("DESCRIBE `$table`");
        $output[$table] = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        $output[$table] = $e->getMessage();
    }
}

echo json_encode($output, JSON_PRETTY_PRINT);
