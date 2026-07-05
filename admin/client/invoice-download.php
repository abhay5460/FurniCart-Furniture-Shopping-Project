<?php
/**
 * One-time invoice PDF download (session-bound). Triggered from index after payment redirect.
 */
session_start();

if (empty($_SESSION['pending_invoice_download']) || !is_array($_SESSION['pending_invoice_download'])) {
    header('Location: index.php');
    exit();
}

$data = $_SESSION['pending_invoice_download'];
unset($_SESSION['pending_invoice_download']);

$order_id = (int) ($data['order_id'] ?? 0);
$cart_items = $data['cart_items'] ?? [];
$customer_display_name = (string) ($data['customer_display_name'] ?? 'Customer');

if ($order_id < 1 || !is_array($cart_items)) {
    header('Location: index.php');
    exit();
}

require_once __DIR__ . '/invoice-pdf.php';

try {
    $pdo = new PDO('mysql:host=localhost:3307;dbname=project', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    invoice_generate_pdf_download($pdo, $order_id, $cart_items, $customer_display_name);
} catch (Throwable $e) {
    header('Content-Type: text/html; charset=utf-8');
    echo 'Error: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
    exit();
}
