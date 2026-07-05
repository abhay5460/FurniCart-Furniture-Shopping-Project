<?php
session_start();
header('Content-Type: application/json');

include_once("db_connection.php");

function json_out($status, $message, $extra = [])
{
    echo json_encode(array_merge([
        "status" => $status,
        "message" => $message
    ], $extra));
    exit();
}

$customer_id = 0;
if (isset($_SESSION['customer_id']) && (int)$_SESSION['customer_id'] > 0) {
    $customer_id = (int)$_SESSION['customer_id'];
} elseif (isset($_SESSION['user_id']) && (int)$_SESSION['user_id'] > 0) {
    $customer_id = (int)$_SESSION['user_id'];
}

if ($customer_id <= 0) {
    json_out("error", "Please login to save customization.");
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_out("error", "Invalid request method.");
}

$product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
$customization_color = isset($_POST['customization_color']) ? trim($_POST['customization_color']) : '';
$customization_size = isset($_POST['customization_size']) ? trim($_POST['customization_size']) : '';

if ($product_id <= 0) {
    json_out("error", "Invalid product.");
}
if ($customization_color === '' || $customization_size === '') {
    json_out("error", "Color and size are required.");
}

try {
    $insertCustomization = $conn->prepare(
        "INSERT INTO customization (product_id, customer_id, customization_size, customization_color, customization_date)
         VALUES (?, ?, ?, ?, CURDATE())"
    );
    $insertCustomization->execute([$product_id, $customer_id, $customization_size, $customization_color]);
    $customization_id = (int)$conn->lastInsertId();
    json_out("success", "Customization saved!", ["customization_id" => $customization_id]);
} catch (Exception $e) {
    json_out("error", $e->getMessage());
}
?>
