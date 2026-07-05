<?php
session_start();
include_once("db_connection.php");

// Determine order ID
$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;

if (!$order_id && isset($_GET['payment_id'])) {
    // Attempt to find order_id if they used the old payment_id link
    $stmt = $conn->prepare("SELECT order_id FROM orders WHERE order_id = :pid OR customer_id = :pid LIMIT 1");
    $stmt->execute([':pid' => $_GET['payment_id']]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row) {
        $order_id = (int)$row['order_id'];
    }
}

if (!$order_id) {
    die("Invoice not found or invalid order ID.");
}

// Fetch order details
$stmtOrder = $conn->prepare(
    'SELECT o.order_id, o.order_date, o.order_price, u.first_name, u.last_name, u.email 
     FROM orders o 
     LEFT JOIN users u ON o.customer_id = u.user_id 
     WHERE o.order_id = :oid'
);
$stmtOrder->execute([':oid' => $order_id]);
$order = $stmtOrder->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    die("Invoice not found.");
}

// Fetch items
$stmtItems = $conn->prepare(
    'SELECT od.product_quantity, p.product_name, p.product_price
     FROM order_details od
     JOIN product p ON p.product_id = od.product_id
     WHERE od.order_id = :oid'
);
$stmtItems->execute([':oid' => $order_id]);
$items = $stmtItems->fetchAll(PDO::FETCH_ASSOC);

$customer_name = trim(($order['first_name'] ?? '') . ' ' . ($order['last_name'] ?? ''));
if (!$customer_name) $customer_name = "Customer";
$customer_email = $order['email'] ?? 'N/A';
$address = $_SESSION['address'] ?? 'Address not recorded';
$order_date = date('M d, Y', strtotime($order['order_date']));
$total = (float)$order['order_price'];

// Calculate totals
$merch_subtotal = 0;
foreach ($items as $item) {
    $merch_subtotal += (float)$item['product_price'] * (int)$item['product_quantity'];
}

$gst_amount = $merch_subtotal * 0.125;
$gross_subtotal = $merch_subtotal + $gst_amount;

// Infer discount if there is any coupon
$discount = 0;
// We can approximate it if we know the rules, but total order price is reliable.
$discount_amt = 0;
$total_before_delivery = $gross_subtotal;
// If the total from DB is significantly less, there might be a discount.
// Actually, let's just calculate discount like before if applicable:
// Wait, we don't have coupon info in order_details. We can deduce it from order_price.
// order_price = max(0, gross_subtotal - discount) + delivery
// So we can work backwards if needed, or just assume no discount if not known, 
// but since NEW10 is the only coupon, let's check if order_price closely matches gross_subtotal * 0.9 + delivery
$total = (float)$order['order_price'];

// Delivery logic
$possible_discount = round($gross_subtotal * 0.10, 2);
$gross_after_discount = max(0.0, round($gross_subtotal - $possible_discount, 2));
$possible_delivery = ($gross_subtotal < 50000) ? 499.0 : 0.0;

if (abs($total - ($gross_after_discount + $possible_delivery)) < 1.0) {
    $discount_amt = $possible_discount;
    $delivery_charge = $possible_delivery;
} else {
    $discount_amt = 0;
    $delivery_charge = ($gross_subtotal < 50000) ? 499.0 : 0.0;
    if (abs($total - $gross_subtotal) < 1.0) {
        $delivery_charge = 0;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #INV-<?php echo str_pad((string)$order_id, 5, '0', STR_PAD_LEFT); ?></title>
    <style>
        body {
            font-family: system-ui, -apple-system, sans-serif;
            background-color: #e5e5e5;
            margin: 0;
            padding: 40px 20px;
            color: #333;
        }
        .print-btn-container {
            max-width: 640px;
            margin: 0 auto 10px auto;
            text-align: right;
        }
        .print-btn {
            background-color: #2C2C2A;
            color: #fff;
            border: none;
            padding: 10px 16px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
        }
        .print-btn:hover {
            background-color: #1a1a19;
        }
        .invoice-card {
            background-color: #ffffff;
            max-width: 640px;
            margin: 0 auto;
            border-radius: 12px;
            border: 1px solid #e0e0e0;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }
        .invoice-header {
            background-color: #2C2C2A;
            color: #ffffff;
            padding: 30px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }
        .company-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .company-icon {
            background-color: #EF9F27;
            color: #2C2C2A;
            width: 36px;
            height: 36px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .company-icon svg {
            width: 20px;
            height: 20px;
        }
        .company-name {
            color: #FAC775;
            font-size: 20px;
            font-weight: 700;
            margin: 0;
        }
        .company-tagline {
            color: #999;
            font-size: 12px;
            margin: 4px 0 0 0;
        }
        .header-right {
            text-align: right;
        }
        .invoice-badge {
            background-color: #EF9F27;
            color: #2C2C2A;
            font-size: 12px;
            font-weight: 700;
            padding: 4px 12px;
            border-radius: 20px;
            display: inline-block;
            margin-bottom: 10px;
            text-transform: uppercase;
        }
        .invoice-number {
            font-size: 16px;
            font-weight: 700;
            margin: 0 0 4px 0;
            color: #ffffff;
        }
        .invoice-date-top {
            font-size: 13px;
            color: #999;
            margin: 0;
        }
        
        .invoice-body {
            padding: 30px;
        }
        .info-section {
            display: flex;
            justify-content: space-between;
            margin-bottom: 40px;
        }
        .info-col {
            flex: 1;
        }
        .info-col-right {
            text-align: right;
        }
        .info-label {
            font-size: 11px;
            font-weight: 700;
            color: #888;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin: 0 0 10px 0;
        }
        .info-value {
            font-size: 14px;
            margin: 0 0 4px 0;
            color: #333;
        }
        .info-value.bold {
            font-weight: 700;
            font-size: 15px;
            color: #111;
        }
        .status-badge {
            background-color: #EAF3DE;
            color: #3B6D11;
            padding: 3px 10px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        .items-table th {
            font-size: 11px;
            font-weight: 700;
            color: #888;
            text-transform: uppercase;
            text-align: left;
            padding-bottom: 12px;
            border-bottom: 0.5px solid #eaeaea;
        }
        .items-table th.text-right {
            text-align: right;
        }
        .items-table th.text-center {
            text-align: center;
        }
        .items-table td {
            padding: 16px 0;
            font-size: 14px;
            border-bottom: 0.5px solid #eaeaea;
            color: #333;
        }
        .items-table td.text-right {
            text-align: right;
        }
        .items-table td.text-center {
            text-align: center;
        }
        .item-name {
            font-weight: 600;
            color: #111;
            margin: 0 0 4px 0;
        }
        .item-desc {
            font-size: 12px;
            color: #888;
            margin: 0;
        }

        .totals-section {
            width: 250px;
            margin-left: auto;
        }
        .total-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            font-size: 14px;
            color: #555;
        }
        .total-row.grand-total {
            border-top: 0.5px solid #eaeaea;
            margin-top: 8px;
            padding-top: 12px;
            font-weight: 700;
            font-size: 16px;
            color: #111;
        }
        .grand-total .amount {
            color: #EF9F27;
        }

        .invoice-footer {
            background-color: #f5f5f3;
            padding: 20px 30px;
            text-align: center;
            border-top: 1px solid #eaeaea;
        }
        .footer-msg {
            font-weight: 600;
            font-size: 14px;
            color: #333;
            margin: 0 0 6px 0;
        }
        .footer-contact {
            font-size: 13px;
            color: #777;
            margin: 0;
        }

        @media print {
            body {
                background-color: #ffffff;
                padding: 0;
            }
            .print-btn-container {
                display: none;
            }
            .invoice-card {
                border: none;
                box-shadow: none;
            }
            .invoice-header {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .status-badge, .company-icon, .invoice-badge {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>
<body>

    <div class="print-btn-container">
        <button class="print-btn" onclick="window.print()">Print Invoice</button>
    </div>

    <div class="invoice-card">
        <!-- Header -->
        <div class="invoice-header">
            <div class="header-left">
                <div class="company-info">
                    <div class="company-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                        </svg>
                    </div>
                    <div>
                        <h1 class="company-name">Woodcraft Furniture</h1>
                        <p class="company-tagline">Premium handcrafted furniture</p>
                    </div>
                </div>
            </div>
            <div class="header-right">
                <div class="invoice-badge">Invoice</div>
                <p class="invoice-number">#INV-<?php echo str_pad((string)$order_id, 5, '0', STR_PAD_LEFT); ?></p>
                <p class="invoice-date-top"><?php echo htmlspecialchars($order_date); ?></p>
            </div>
        </div>

        <!-- Body -->
        <div class="invoice-body">
            <!-- Info Section -->
            <div class="info-section">
                <div class="info-col">
                    <h2 class="info-label">Billed To</h2>
                    <p class="info-value bold"><?php echo htmlspecialchars($customer_name); ?></p>
                    <p class="info-value"><?php echo htmlspecialchars($customer_email); ?></p>
                    <p class="info-value"><?php echo nl2br(htmlspecialchars($address)); ?></p>
                </div>
                <div class="info-col info-col-right">
                    <h2 class="info-label">Order Details</h2>
                    <p class="info-value">Order ID: <strong>#<?php echo htmlspecialchars((string)$order_id); ?></strong></p>
                    <p class="info-value">Status: <span class="status-badge"><?php echo htmlspecialchars($status); ?></span></p>
                    <p class="info-value">Date: <strong><?php echo htmlspecialchars($order_date); ?></strong></p>
                </div>
            </div>

            <!-- Items Table -->
            <table class="items-table">
                <thead>
                    <tr>
                        <th>Item</th>
                        <th class="text-center">Qty</th>
                        <th class="text-right">Price</th>
                        <th class="text-right">Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($items)): ?>
                    <tr>
                        <td colspan="4" class="text-center" style="color: #999;">No items found for this order.</td>
                    </tr>
                    <?php endif; ?>
                    
                    <?php foreach ($items as $item): 
                        $qty = (int)$item['product_quantity'];
                        $price = (float)$item['product_price'];
                        $line_total = $qty * $price;
                    ?>
                    <tr>
                        <td>
                            <p class="item-name"><?php echo htmlspecialchars($item['product_name']); ?></p>
                            <p class="item-desc">Furniture</p>
                        </td>
                        <td class="text-center"><?php echo $qty; ?></td>
                        <td class="text-right"><?php echo format_inr($price); ?></td>
                        <td class="text-right bold"><?php echo format_inr($line_total); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <!-- Totals Section -->
            <div class="totals-section">
                <div class="total-row">
                    <span>Price <span style="font-size:0.85em;color:#888;">(excl. GST)</span></span>
                    <span><?php echo format_inr($merch_subtotal); ?></span>
                </div>
                <div class="total-row">
                    <span>GST <span style="font-size:0.85em;color:#888;">(12.5%)</span></span>
                    <span><?php echo format_inr($gst_amount); ?></span>
                </div>
                <div class="total-row" style="border-top: 0.5px solid #eaeaea; margin-top: 4px; padding-top: 8px;">
                    <span>Subtotal <span style="font-size:0.85em;color:#888;">(incl. GST)</span></span>
                    <span><?php echo format_inr($gross_subtotal); ?></span>
                </div>
                <?php if ($discount_amt > 0): ?>
                <div class="total-row">
                    <span>Discount (10%)</span>
                    <span>-<?php echo format_inr($discount_amt); ?></span>
                </div>
                <?php endif; ?>
                <div class="total-row">
                    <span>Delivery Charges</span>
                    <span>
                        <?php if ($delivery_charge == 0): ?>
                          <span style="color: green; font-weight: 500;">FREE</span>
                        <?php else: ?>
                          <?php echo format_inr($delivery_charge); ?>
                        <?php endif; ?>
                    </span>
                </div>
                <div class="total-row grand-total">
                    <span>Total</span>
                    <span class="amount"><?php echo format_inr($total); ?></span>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="invoice-footer">
            <p class="footer-msg">Thank you for shopping with FurniCart Furniture!</p>
            <p class="footer-contact">For any queries, contact us at support@FurniCart.com</p>
        </div>
    </div>

</body>
</html>
