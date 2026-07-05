<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['email'] = $_POST['email'] ?? ($_SESSION['email'] ?? '');
    $_SESSION['phone'] = $_POST['pn'] ?? ($_SESSION['phone'] ?? '');
    $_SESSION['address'] = $_POST['address'] ?? ($_SESSION['address'] ?? '');
    if (!empty($_POST['fname'])) {
        $_SESSION['first_name'] = $_POST['fname'];
    }
}

$cart_items = isset($_SESSION['cart']) && is_array($_SESSION['cart']) ? $_SESSION['cart'] : [];

if (!isset($_GET['payment_id'])) {
    header('Location: index.php');
    exit();
}

$payment_id = $_GET['payment_id'];
$user_id = isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : 0;
$order_price = isset($_SESSION['order_price']) ? $_SESSION['order_price'] : 0;

function success_resolve_customer_name(PDO $pdo, int $userId): string
{
    $fromSession = trim((string) ($_SESSION['first_name'] ?? $_SESSION['fname'] ?? ''));
    if ($fromSession !== '') {
        return $fromSession;
    }
    if ($userId > 0) {
        try {
            $st = $pdo->prepare('SELECT first_name, last_name FROM users WHERE user_id = ? LIMIT 1');
            $st->execute([$userId]);
            $row = $st->fetch(PDO::FETCH_ASSOC);
            if ($row) {
                $name = trim((string) ($row['first_name'] ?? '') . ' ' . trim((string) ($row['last_name'] ?? '')));
                $name = trim(preg_replace('/\s+/', ' ', $name));
                if ($name !== '') {
                    return $name;
                }
            }
        } catch (Throwable $e) {
            // fall through
        }
    }
    return 'Customer';
}

try {
    $pdo = new PDO('mysql:host=localhost:3307;dbname=project', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $query_payment = 'INSERT INTO payment (order_id, customer_id, payment_date, payment_mode) VALUES (:order_id, :user_id, NOW(), \'Razorpay\')';
    $stmt_payment = $pdo->prepare($query_payment);
    $stmt_payment->execute(['order_id' => $payment_id, 'user_id' => $user_id]);

    $query_order = 'INSERT INTO orders (order_id, customer_id, order_date, order_price) VALUES (:order_id, :user_id, NOW(), :order_price)';
    $stmt_order = $pdo->prepare($query_order);
    $stmt_order->execute([
        'order_id' => $payment_id,
        'user_id' => $user_id,
        'order_price' => $order_price,
    ]);
    
    $order_id = (int) $pdo->lastInsertId();
    $customer_display_name = success_resolve_customer_name($pdo, $user_id);

    // Insert initial tracking record
    $query_tracking = 'INSERT INTO order_tracking (order_id, customer_id, status, status_message, updated_at) VALUES (:order_id, :user_id, \'Placed\', \'Order placed successfully\', NOW())';
    $result_tracking = $pdo->prepare($query_tracking);

     $result_tracking->execute([
                    'order_id' => $order_id,
                    'user_id' => $user_id
                ]);

    if (!empty($cart_items)) {
        $stockUpdateStmt = $pdo->prepare(
            'UPDATE product SET product_quantity = product_quantity - :qty WHERE product_id = :pid AND product_quantity >= :qty'
        );
        $orderDetailStmt = $pdo->prepare(
            'INSERT INTO order_details (order_id, product_id, product_quantity) VALUES (:oid, :pid, :qty)'
        );
        foreach ($cart_items as $item) {
            $pid = isset($item['product_id']) ? (int)$item['product_id'] : 0;
            $qty = isset($item['quantity']) ? max(1, (int)$item['quantity']) : 1;
            if ($pid > 0) {
                $stockUpdateStmt->execute([
                    'qty' => $qty,
                    'pid' => $pid
                ]);
                $orderDetailStmt->execute([
                    'oid' => $order_id,
                    'pid' => $pid,
                    'qty' => $qty
                ]);
            }
        }
    }

    $_SESSION['pending_invoice_download'] = [
        'order_id' => $order_id,
        'cart_items' => $cart_items,
        'customer_display_name' => $customer_display_name,
    ];

    unset($_SESSION['cart']);

    header('Location: index.php?payment_success=1');
    exit();
} catch (PDOException $e) {
    header('Content-Type: text/html; charset=utf-8');
    echo 'Error: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
    exit();
}
