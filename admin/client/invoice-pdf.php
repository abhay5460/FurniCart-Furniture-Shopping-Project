<?php

declare(strict_types=1);

require_once __DIR__ . '/vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

function invoice_pdf_escape(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * @param array<int, array<string, mixed>> $cart_items
 */
function invoice_generate_pdf_download(PDO $pdo, int $order_id, array $cart_items, string $customer_display_name): void
{
    $query_order_details = 'SELECT * FROM orders WHERE order_id = :order_id';
    $stmt_order_details = $pdo->prepare($query_order_details);
    $stmt_order_details->execute(['order_id' => $order_id]);
    $order_details = $stmt_order_details->fetch(PDO::FETCH_ASSOC);

    $order_id_display = $order_details['order_id'] ?? $order_id;
    $total = (float)($order_details['order_price'] ?? 0);

    $email = (string) ($_SESSION['email'] ?? '');
    $address = (string) ($_SESSION['address'] ?? '');

    $customer_name = $customer_display_name;
    $customer_email = $email;

    $merch_subtotal = 0;
    $items = [];
    foreach ($cart_items as $item) {
        $qty = (int) ($item['quantity'] ?? 0);
        $price = (float) ($item['product_price'] ?? 0);
        $merch_subtotal += $qty * $price;
        $items[] = [
            'name' => (string) ($item['product_name'] ?? ''),
            'quantity' => $qty,
            'price' => $price,
        ];
    }
    
    $gst_amount = $merch_subtotal * 0.125;
    $gross_subtotal = $merch_subtotal + $gst_amount;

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

    ob_start();
    ?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
  body { font-family: DejaVu Sans, sans-serif; font-size: 13px; color: #2C2C2A; margin: 0; padding: 0; }
  .invoice-box { max-width: 600px; margin: auto; }
  .header { background-color: #2C2C2A; padding: 28px 32px; }
  .header .brand { color: #FAC775; font-size: 20px; font-weight: bold; }
  .header .inv-meta { color: #D3D1C7; font-size: 12px; margin-top: 4px; }
  .badge { background: #EF9F27; color: #2C2C2A; font-size: 11px; padding: 3px 12px; 
           border-radius: 20px; display: inline-block; margin-bottom: 6px; }
  .info-row { display: flex; border-bottom: 1px solid #e0e0e0; }
  .info-col { flex: 1; padding: 20px 32px; }
  .info-col + .info-col { border-left: 1px solid #e0e0e0; }
  .label { font-size: 10px; color: #888; text-transform: uppercase; 
           letter-spacing: 1px; margin-bottom: 10px; }
  .customer-name { font-size: 15px; font-weight: bold; margin-bottom: 4px; }
  .customer-detail { font-size: 12px; color: #555; margin-bottom: 2px; }
  .meta-row { display: flex; justify-content: space-between; margin-bottom: 6px; 
              font-size: 12px; }
  .meta-key { color: #888; }
  .paid-badge { background: #EAF3DE; color: #3B6D11; font-size: 11px; 
                padding: 2px 10px; border-radius: 20px; }
  .items { padding: 20px 32px; }
  table { width: 100%; border-collapse: collapse; }
  th { font-size: 10px; color: #888; text-transform: uppercase; letter-spacing: 0.8px;
       padding-bottom: 10px; border-bottom: 1px solid #e0e0e0; text-align: left; }
  th.right, td.right { text-align: right; }
  th.center, td.center { text-align: center; }
  td { padding: 12px 0; border-bottom: 1px solid #f0f0f0; color: #2C2C2A; }
  td .sub { font-size: 11px; color: #888; }
  .totals { padding: 0 32px 20px; }
  .totals-inner { margin-left: auto; width: 220px; }
  .totals-row { display: flex; justify-content: space-between; 
                font-size: 13px; margin-bottom: 8px; }
  .totals-row.grand { border-top: 1px solid #e0e0e0; padding-top: 10px; 
                       font-size: 15px; font-weight: bold; margin-top: 6px; }
  .total-amount { color: #EF9F27; }
  .footer { background: #f5f5f3; border-top: 1px solid #e0e0e0; 
            padding: 14px 32px; text-align: center; }
  .footer p { font-size: 12px; color: #666; margin: 0 0 4px; }
  .footer small { font-size: 11px; color: #999; }
</style>
</head>
<body>
<div class="invoice-box">
  <div class="header">
    <div style="display:flex; justify-content:space-between; align-items:flex-start;">
      <div>
        <div class="brand">Woodcraft Furniture</div>
        <div class="inv-meta">Premium handcrafted furniture</div>
      </div>
      <div style="text-align:right;">
        <div class="badge">Invoice</div>
        <div class="inv-meta">#INV-<?= str_pad((string)$order_id_display, 5, '0', STR_PAD_LEFT) ?></div>
        <div class="inv-meta"><?= date('M d, Y') ?></div>
      </div>
    </div>
  </div>

  <div class="info-row">
    <div class="info-col">
      <div class="label">Billed to</div>
      <div class="customer-name"><?= htmlspecialchars($customer_name) ?></div>
      <div class="customer-detail"><?= htmlspecialchars($customer_email) ?></div>
      <div class="customer-detail"><?= htmlspecialchars($address) ?></div>
    </div>
    <div class="info-col">
      <div class="label">Order details</div>
      <div class="meta-row"><span class="meta-key">Order ID</span><span>#<?= $order_id_display ?></span></div>
      <div class="meta-row"><span class="meta-key">Status</span><span class="paid-badge">Paid</span></div>
      <div class="meta-row"><span class="meta-key">Date</span><span><?= date('M d, Y') ?></span></div>
    </div>
  </div>

  <div class="items">
    <table>
      <thead>
        <tr>
          <th>Item</th>
          <th class="center">Qty</th>
          <th class="right">Price</th>
          <th class="right">Total</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($items as $item): ?>
        <tr>
          <td><?= htmlspecialchars($item['name']) ?><br><span class="sub">Furniture</span></td>
          <td class="center"><?= $item['quantity'] ?></td>
          <td class="right">₹<?= number_format($item['price'], 2) ?></td>
          <td class="right">₹<?= number_format($item['price'] * $item['quantity'], 2) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <div class="totals">
    <div class="totals-inner">
      <div class="totals-row"><span>Price (excl. GST)</span><span>₹<?= number_format($merch_subtotal, 2) ?></span></div>
      <div class="totals-row"><span>GST (12.5%)</span><span>₹<?= number_format($gst_amount, 2) ?></span></div>
      <div class="totals-row" style="border-top:1px solid #e0e0e0; padding-top:6px; margin-top:6px;">
        <span>Subtotal (incl. GST)</span><span>₹<?= number_format($gross_subtotal, 2) ?></span>
      </div>
      <?php if ($discount_amt > 0): ?>
      <div class="totals-row"><span>Discount</span><span>−₹<?= number_format($discount_amt, 2) ?></span></div>
      <?php endif; ?>
      <div class="totals-row">
        <span>Delivery</span>
        <span>
          <?php if ($delivery_charge == 0): ?>
            <span style="color: green; font-weight: 500;">FREE</span>
          <?php else: ?>
            ₹<?= number_format($delivery_charge, 2) ?>
          <?php endif; ?>
        </span>
      </div>
      <div class="totals-row grand"><span>Total</span><span class="total-amount">₹<?= number_format($total, 2) ?></span></div>
    </div>
  </div>

  <div class="footer">
    <p>Thank you for shopping with Woodcraft Furniture!</p>
    <small>For queries, contact us at support@woodcraft.com</small>
  </div>
</div>
</body>
</html>
    <?php
    $html = ob_get_clean();

    $options = new Options();
    $options->set('isRemoteEnabled', true);
    $options->set('defaultFont', 'DejaVu Sans');
    $dompdf = new Dompdf($options);
    
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();
    
    $dompdf->stream('invoice_' . $order_id . '.pdf', ["Attachment" => true]);
    exit();
}
