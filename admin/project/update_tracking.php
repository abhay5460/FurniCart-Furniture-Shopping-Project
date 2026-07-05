<?php
/*
 * update_tracking.php
 * AJAX endpoint — inserts a new order_tracking row and updates orders.status
 * POST: order_id (int), customer_id (int), status (string)
 */
if (session_status() === PHP_SESSION_NONE) session_start();

header('Content-Type: application/json');

// Auth guard — admin only
if (!isset($_SESSION['admin_email']) && !isset($_SESSION['email'])) {
    http_response_code(401);
    echo json_encode(['ok' => false, 'error' => 'Unauthorised']);
    exit();
}

$allowed = ['Placed', 'Confirmed', 'Packed', 'Shipped', 'Delivered', 'Cancelled'];
$messages = [
    'Placed'    => 'Your order has been placed successfully',
    'Confirmed' => 'Your order has been confirmed by the store',
    'Packed'    => 'Your order has been packed and is ready',
    'Shipped'   => 'Your order is on the way',
    'Delivered' => 'Your order has been delivered successfully',
    'Cancelled' => 'Your order has been cancelled',
];

$order_id    = isset($_POST['order_id'])    ? (int)$_POST['order_id']    : 0;
$customer_id = isset($_POST['customer_id']) ? (int)$_POST['customer_id'] : 0;
$status      = isset($_POST['status'])      ? trim($_POST['status'])      : '';

if ($order_id <= 0 || $customer_id <= 0 || !in_array($status, $allowed, true)) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Invalid input']);
    exit();
}

$message = $messages[$status];

$conn = new mysqli('localhost:3307', 'root', '', 'project');
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'DB error']);
    exit();
}

// Ensure order_tracking table exists (safe no-op if already present)
$conn->query("
    CREATE TABLE IF NOT EXISTS `order_tracking` (
        `tracking_id`    INT          NOT NULL AUTO_INCREMENT PRIMARY KEY,
        `order_id`       INT          NOT NULL,
        `customer_id`    INT          NOT NULL,
        `status`         ENUM('Placed','Confirmed','Packed','Shipped','Delivered','Cancelled')
                         NOT NULL DEFAULT 'Placed',
        `status_message` VARCHAR(255) NOT NULL DEFAULT '',
        `updated_at`     DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_order_id    (`order_id`),
        INDEX idx_customer_id (`customer_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
");

// Ensure orders.status ENUM covers all 6 stages
$conn->query("
    ALTER TABLE `orders`
    MODIFY COLUMN `status`
    ENUM('Pending','Placed','Confirmed','Packed','Shipped','Delivered','Cancelled')
    NOT NULL DEFAULT 'Pending'
");

// INSERT new tracking history row (full history kept — never update, always insert)
$stmt = $conn->prepare(
    "INSERT INTO order_tracking (order_id, customer_id, status, status_message, updated_at)
     VALUES (?, ?, ?, ?, NOW())"
);
$stmt->bind_param('iiss', $order_id, $customer_id, $status, $message);
$ok1 = $stmt->execute();
$stmt->close();

// UPDATE orders table current status
$stmt2 = $conn->prepare("UPDATE orders SET status = ? WHERE order_id = ?");
$stmt2->bind_param('si', $status, $order_id);
$ok2 = $stmt2->execute();
$stmt2->close();

$conn->close();

echo json_encode([
    'ok'      => ($ok1 && $ok2),
    'status'  => $status,
    'message' => $message,
]);
