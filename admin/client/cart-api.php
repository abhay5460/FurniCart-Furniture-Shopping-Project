<?php
/**
 * Cart JSON API — session + optional DB sync (PDO cart table).
 */
session_start();
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'message' => 'Method not allowed']);
    exit;
}

$raw = file_get_contents('php://input');
$data = json_decode($raw, true);
if (!is_array($data)) {
    echo json_encode(['ok' => false, 'message' => 'Invalid JSON']);
    exit;
}

require_once __DIR__ . '/db_connection.php';

const CART_GST_RATE = 0.125;

if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

function cart_json_response(array $payload, int $http = 200): void
{
    if ($http !== 200) {
        http_response_code($http);
    }
    echo json_encode($payload);
    exit;
}

function cart_compute_lines(array $cart): array
{
    $lines = [];
    foreach ($cart as $row) {
        $pid = (int) ($row['product_id'] ?? 0);
        $qty = max(1, (int) ($row['quantity'] ?? 1));
        $price = isset($row['custom_price']) ? (float)$row['custom_price'] : (float) ($row['product_price'] ?? 0);
        $merch = $price * $qty;
        $gst = $merch * CART_GST_RATE;
        $lines[] = [
            'product_id' => $pid,
            'quantity' => $qty,
            'line_merch' => round($merch, 2),
            'line_gst' => round($gst, 2),
            'line_total' => round($merch + $gst, 2),
        ];
    }
    return $lines;
}

function cart_compute_totals(array $cart): array
{
    // Step 1: raw base total (no GST)
    $merch = 0.0;
    foreach ($cart as $row) {
        $price = isset($row['custom_price']) ? (float)$row['custom_price'] : (float) ($row['product_price'] ?? 0);
        $merch += $price * max(1, (int) ($row['quantity'] ?? 1));
    }

    // Step 2: apply GST once
    $gst   = round($merch * CART_GST_RATE, 2);
    $gross = $merch + $gst;   // subtotal incl. GST

    // Step 3: coupon discount on GST-inclusive subtotal
    $discount = 0.0;
    if (!empty($_SESSION['cart_coupon_applied']) && ($_SESSION['cart_coupon_code'] ?? '') === 'NEW10') {
        $discount = round($gross * 0.10, 2);
    }
    $total_before_delivery = max(0.0, round($gross - $discount, 2));

    // Step 4: delivery threshold against GST-inclusive subtotal
    $delivery = ($gross >= 50000) ? 0.0 : 499.0;

    $final = $total_before_delivery + $delivery;

    return [
        'merch_subtotal' => round($merch, 2),
        'gst'            => $gst,
        'gross_total'    => round($gross, 2),
        'discount'       => $discount,
        'delivery'       => $delivery,
        'final_total'    => round($final, 2),
        'coupon_applied' => !empty($_SESSION['cart_coupon_applied']),
        'coupon_code'    => $_SESSION['cart_coupon_code'] ?? null,
    ];
}

function cart_sync_db_quantity(PDO $conn, ?int $userId, int $productId, int $quantity): void
{
    if ($userId === null || $userId < 1) {
        return;
    }
    try {
        $st = $conn->prepare('UPDATE cart SET quantity = ? WHERE product_id = ? AND user_id = ?');
        $st->execute([$quantity, $productId, $userId]);
    } catch (Throwable $e) {
        // ignore DB errors for guests / missing rows
    }
}

$action = $data['action'] ?? '';

if ($action === 'update_quantity') {
    $pid = (int) ($data['product_id'] ?? 0);
    $qty = (int) ($data['quantity'] ?? 0);
    if ($pid < 1 || $qty < 1) {
        cart_json_response(['ok' => false, 'message' => 'Invalid quantity'], 400);
    }

    $items = $_SESSION['cart'];
    $idx = false;
    foreach ($items as $i => $row) {
        if ((int) ($row['product_id'] ?? 0) === $pid) {
            $idx = $i;
            break;
        }
    }
    if ($idx === false) {
        cart_json_response(['ok' => false, 'message' => 'Product not in cart'], 404);
    }

    $_SESSION['cart'][$idx]['quantity'] = $qty;

    $userId = isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : null;
    if ($userId !== null && $userId > 0 && isset($conn) && $conn instanceof PDO) {
        cart_sync_db_quantity($conn, $userId, $pid, $qty);
    }

    $lines = cart_compute_lines($_SESSION['cart']);
    $totals = cart_compute_totals($_SESSION['cart']);

    cart_json_response([
        'ok' => true,
        'lines' => $lines,
        'totals' => $totals,
    ]);
}

if ($action === 'apply_coupon') {
    $code = strtoupper(trim((string) ($data['code'] ?? '')));

    if ($code === '') {
        cart_json_response(['ok' => false, 'message' => 'Please enter coupon code'], 400);
    }

    if (empty($_SESSION['cart'])) {
        cart_json_response(['ok' => false, 'message' => 'Your cart is empty'], 400);
    }

    if (!empty($_SESSION['cart_coupon_applied'])) {
        cart_json_response(['ok' => false, 'message' => 'Coupon already applied'], 400);
    }

    if ($code !== 'NEW10') {
        cart_json_response(['ok' => false, 'message' => 'Invalid coupon code'], 400);
    }

    if (!isset($_SESSION['email'])) {
        cart_json_response(['ok' => false, 'message' => 'Please login to apply this coupon'], 400);
    }

    $email = $_SESSION['email'];
    $stmt = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        $user_id = $user['user_id'];
        $stmt_orders = $conn->prepare("SELECT count(*) as count FROM orders WHERE customer_id = ?");
        $stmt_orders->execute([$user_id]);
        $order_count = $stmt_orders->fetch(PDO::FETCH_ASSOC);
        if ($order_count['count'] > 0) {
            cart_json_response(['ok' => false, 'message' => 'Coupon NEW10 is only valid for first-time purchases'], 400);
        }
    }

    $_SESSION['cart_coupon_applied'] = true;
    $_SESSION['cart_coupon_code'] = 'NEW10';

    $lines = cart_compute_lines($_SESSION['cart']);
    $totals = cart_compute_totals($_SESSION['cart']);

    cart_json_response([
        'ok' => true,
        'message' => 'Coupon applied successfully',
        'lines' => $lines,
        'totals' => $totals,
    ]);
}

if ($action === 'remove_coupon') {
    unset($_SESSION['cart_coupon_applied'], $_SESSION['cart_coupon_code']);

    $lines = cart_compute_lines($_SESSION['cart']);
    $totals = cart_compute_totals($_SESSION['cart']);

    cart_json_response([
        'ok' => true,
        'message' => 'Coupon removed',
        'lines' => $lines,
        'totals' => $totals,
    ]);
}

cart_json_response(['ok' => false, 'message' => 'Unknown action'], 400);
