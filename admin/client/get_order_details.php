<?php
/**
 * get_order_details.php
 * AJAX endpoint — returns full order details as JSON for the profile order modal.
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json; charset=utf-8');

// Must be logged in
if (empty($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Not authenticated']);
    exit;
}

$order_id = isset($_GET['order_id']) ? (int) $_GET['order_id'] : 0;
if ($order_id <= 0) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid order_id']);
    exit;
}

require_once __DIR__ . '/db_connection.php';

$user_id = (int) $_SESSION['user_id'];

// ── 1. Order header + status ─────────────────────────────────────────────────
// orders.customer_id maps to users.user_id (same integer, confirmed from schema)
$stmtOrder = $conn->prepare(
    'SELECT o.order_id, o.order_date, o.order_price,
            COALESCE(ot.status, "Placed") AS status
     FROM orders o
     LEFT JOIN order_tracking ot ON ot.order_id = o.order_id
     WHERE o.order_id = :oid
       AND o.customer_id = :uid
     ORDER BY ot.updated_at DESC
     LIMIT 1'
);
$stmtOrder->execute([':oid' => $order_id, ':uid' => $user_id]);
$order = $stmtOrder->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    http_response_code(404);
    echo json_encode(['error' => 'Order not found']);
    exit;
}

// ── 2. Order items ────────────────────────────────────────────────────────────
$stmtItems = $conn->prepare(
    'SELECT od.product_id,
            TRIM(p.product_name) AS product_name,
            p.product_price,
            od.product_quantity,
            MIN(pi.product_img) AS product_img
     FROM order_details od
     JOIN product p ON p.product_id = od.product_id
     LEFT JOIN product_image pi ON pi.product_id = od.product_id
     WHERE od.order_id = :oid
     GROUP BY od.product_id, p.product_name, p.product_price, od.product_quantity'
);
$stmtItems->execute([':oid' => $order_id]);
$items = $stmtItems->fetchAll(PDO::FETCH_ASSOC);

// ── 3. Assemble response ──────────────────────────────────────────────────────
echo json_encode([
    'order_id'    => (int) $order['order_id'],
    'order_date'  => $order['order_date'],
    'order_price' => (int) $order['order_price'],
    'status'      => $order['status'],
    'items'       => $items,
], JSON_UNESCAPED_UNICODE);
