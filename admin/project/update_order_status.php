<?php
/*
 * update_order_status.php
 * AJAX endpoint — updates order status from the view_order.php dropdown.
 * Expects POST: order_id (int), status (string: Pending|Delivered|Cancelled)
 */
if (session_status() === PHP_SESSION_NONE) session_start();

header('Content-Type: application/json');

// Auth guard
if (!isset($_SESSION['admin_email']) && !isset($_SESSION['email'])) {
    http_response_code(401);
    echo json_encode(['ok' => false, 'error' => 'Unauthorised']);
    exit();
}

// Validate inputs
$allowed = ['Pending', 'Delivered', 'Cancelled'];
$order_id = isset($_POST['order_id']) ? (int) $_POST['order_id'] : 0;
$status   = isset($_POST['status'])   ? trim((string) $_POST['status']) : '';

if ($order_id <= 0 || !in_array($status, $allowed, true)) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Invalid input']);
    exit();
}

$conn = new mysqli('localhost:3307', 'root', '', 'project');
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'DB connection failed']);
    exit();
}

// Ensure the status column exists (safe to run repeatedly — ALTER IGNORE)
$conn->query(
    "ALTER TABLE `orders`
     ADD COLUMN IF NOT EXISTS `status`
     ENUM('Pending','Delivered','Cancelled') NOT NULL DEFAULT 'Pending'"
);

// Update
$stmt = $conn->prepare("UPDATE `orders` SET `status` = ? WHERE `order_id` = ?");
$stmt->bind_param('si', $status, $order_id);
$ok = $stmt->execute();
$stmt->close();
$conn->close();

echo json_encode(['ok' => $ok]);
