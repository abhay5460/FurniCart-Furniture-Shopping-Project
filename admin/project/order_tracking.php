<?php
if (session_status() === PHP_SESSION_NONE) session_start();
// Customer auth — adjust session key to match your customer login
if (!isset($_SESSION['customer_id']) && !isset($_SESSION['cust_id']) && !isset($_SESSION['email'])) {
    header("Location: ../admin-login/index.php");
    exit();
}

$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;
if ($order_id <= 0) {
    header("Location: ./");
    exit();
}

$conn = new mysqli('localhost:3307', 'root', '', 'project');
if ($conn->connect_error) die("DB error");

// Verify this order belongs to the customer (security check)
$customer_id_session = (int)($_SESSION['customer_id'] ?? $_SESSION['cust_id'] ?? 0);
if ($customer_id_session > 0) {
    $chk = $conn->prepare("SELECT order_id, customer_id FROM orders WHERE order_id = ? AND customer_id = ?");
    $chk->bind_param('ii', $order_id, $customer_id_session);
    $chk->execute();
    $chkResult = $chk->get_result();
    if ($chkResult->num_rows === 0) {
        header("Location: ./");
        exit();
    }
    $chk->close();
}

// Fetch order summary
$stmt = $conn->prepare(
    "SELECT o.order_id, o.order_date, o.order_price, o.status,
            CONCAT(u.first_name, ' ', u.last_name) AS customer_name, p.product_name
     FROM orders o
     JOIN users u         ON u.user_id      = o.customer_id
     JOIN order_details od ON od.order_id   = o.order_id
     JOIN product p        ON p.product_id  = od.product_id
     WHERE o.order_id = ?
     LIMIT 1"
);
$stmt->bind_param('i', $order_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$order) {
    header("Location: ./");
    exit();
}

// Fetch tracking history (full history, ascending)
$stmt2 = $conn->prepare(
    "SELECT status, status_message, updated_at
     FROM order_tracking
     WHERE order_id = ?
     ORDER BY updated_at ASC"
);
$stmt2->bind_param('i', $order_id);
$stmt2->execute();
$history = $stmt2->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt2->close();
$conn->close();

// All possible stages in order
$ALL_STAGES = ['Placed', 'Confirmed', 'Packed', 'Shipped', 'Delivered'];
$CANCELLED  = 'Cancelled';

// Find current status (latest from tracking, else from orders.status)
$currentStatus = !empty($history) ? end($history)['status'] : ($order['status'] ?? 'Pending');

// Build a map: stage => tracking row (or null if not reached)
$historyMap = [];
foreach ($history as $row) {
    $historyMap[$row['status']] = $row;
}

// Is cancelled?
$isCancelled = $currentStatus === 'Cancelled';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Order Tracking — #<?php echo $order_id; ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: 'Inter', sans-serif;
      background: #f4f6fb;
      min-height: 100vh;
      display: flex;
      align-items: flex-start;
      justify-content: center;
      padding: 32px 16px 60px;
    }

    .track-container {
      width: 100%;
      max-width: 620px;
    }

    /* Back link */
    .back-link {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      color: #6b7280;
      font-size: 13px;
      text-decoration: none;
      margin-bottom: 20px;
    }
    .back-link:hover { color: #1a1a2e; }

    /* Order summary card */
    .order-card {
      background: #fff;
      border-radius: 12px;
      border: 0.5px solid #e5e7eb;
      padding: 20px 24px;
      margin-bottom: 20px;
      box-shadow: 0 1px 4px rgba(0,0,0,.04);
    }
    .order-card-head {
      display: flex;
      align-items: flex-start;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 8px;
      margin-bottom: 12px;
    }
    .order-card-id {
      font-size: 18px;
      font-weight: 700;
      color: #1e2130;
    }
    .order-card-id span { color: #9ca3af; font-weight: 400; }
    .order-card-meta {
      display: flex;
      flex-wrap: wrap;
      gap: 16px;
      font-size: 13px;
      color: #6b7280;
    }
    .order-card-meta strong { color: #1e2130; font-weight: 600; }

    /* Status pill */
    .status-pill {
      display: inline-block;
      padding: 4px 12px;
      border-radius: 20px;
      font-size: 12px;
      font-weight: 600;
    }
    .spl-Placed    { background:#E6F1FB; color:#185FA5; }
    .spl-Confirmed { background:#EEEDFE; color:#534AB7; }
    .spl-Packed    { background:#FAEEDA; color:#633806; }
    .spl-Shipped   { background:#E1F5EE; color:#0F6E56; }
    .spl-Delivered { background:#EAF3DE; color:#27500A; }
    .spl-Cancelled { background:#FCEBEB; color:#791F1F; }
    .spl-Pending   { background:#F3F4F6; color:#6B7280; }

    /* Timeline card */
    .timeline-card {
      background: #fff;
      border-radius: 12px;
      border: 0.5px solid #e5e7eb;
      padding: 24px 28px;
      box-shadow: 0 1px 4px rgba(0,0,0,.04);
    }
    .timeline-card-title {
      font-size: 15px;
      font-weight: 600;
      color: #1e2130;
      margin-bottom: 24px;
    }

    /* Timeline */
    .timeline { position: relative; }
    .timeline::before {
      content: '';
      position: absolute;
      left: 17px;
      top: 0;
      bottom: 0;
      width: 2px;
      background: #e5e7eb;
    }

    .tl-item {
      display: flex;
      gap: 18px;
      position: relative;
      padding-bottom: 28px;
    }
    .tl-item:last-child { padding-bottom: 0; }

    /* Circle */
    .tl-circle {
      width: 36px;
      height: 36px;
      border-radius: 50%;
      flex-shrink: 0;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 15px;
      position: relative;
      z-index: 1;
    }
    .tl-circle.done {
      background: #1a1a2e;
      border: 2px solid #1a1a2e;
      color: #fff;
    }
    .tl-circle.current {
      background: #b8943f;
      border: 2px solid #b8943f;
      color: #fff;
      animation: pulse-gold 1.8s infinite;
    }
    .tl-circle.pending {
      background: #fff;
      border: 2px solid #e5e7eb;
      color: #d1d5db;
    }
    .tl-circle.cancelled {
      background: #FCEBEB;
      border: 2px solid #f5b8b8;
      color: #791F1F;
    }

    @keyframes pulse-gold {
      0%, 100% { box-shadow: 0 0 0 0 rgba(184,148,63,.4); }
      50%       { box-shadow: 0 0 0 8px rgba(184,148,63,0); }
    }

    /* Content */
    .tl-content { flex: 1; padding-top: 4px; }
    .tl-label {
      font-size: 14px;
      font-weight: 600;
      color: #1e2130;
      margin-bottom: 2px;
    }
    .tl-label.pending { color: #9ca3af; font-weight: 500; }
    .tl-label.current { color: #b8943f; }

    .tl-date {
      font-size: 12px;
      color: #9ca3af;
      margin-bottom: 4px;
    }
    .tl-message {
      font-size: 12px;
      color: #6b7280;
      line-height: 1.5;
    }
    .tl-message.pending { color: #d1d5db; font-style: italic; }
  </style>
</head>
<body>
<div class="track-container">

  <a class="back-link" href="javascript:history.back()">
    ← Back to orders
  </a>

  <!-- Order summary -->
  <div class="order-card">
    <div class="order-card-head">
      <p class="order-card-id">Order <span>#<?php echo $order_id; ?></span></p>
      <?php
        $spClass = 'spl-' . ($currentStatus ?: 'Pending');
        echo '<span class="status-pill ' . htmlspecialchars($spClass, ENT_QUOTES, 'UTF-8') . '">'
             . htmlspecialchars($currentStatus, ENT_QUOTES, 'UTF-8') . '</span>';
      ?>
    </div>
    <div class="order-card-meta">
      <div><strong><?php echo htmlspecialchars($order['product_name'], ENT_QUOTES, 'UTF-8'); ?></strong></div>
      <div>Placed on <strong><?php echo date('M j, Y', strtotime($order['order_date'])); ?></strong></div>
      <div>Amount <strong>₹<?php echo number_format((float)$order['order_price']); ?></strong></div>
    </div>
  </div>

  <!-- Timeline -->
  <div class="timeline-card">
    <p class="timeline-card-title">Delivery Timeline</p>
    <div class="timeline">
      <?php
      // Determine which stages to show
      $displayStages = $isCancelled
          ? array_merge($ALL_STAGES, ['Cancelled'])
          : $ALL_STAGES;

      // Find index of current stage
      $currentIdx = array_search($currentStatus, $displayStages);

      foreach ($displayStages as $idx => $stage):
        $isDone      = isset($historyMap[$stage]);
        $isCurrent   = ($stage === $currentStatus);
        $isPending   = !$isDone && !$isCurrent;

        if ($stage === 'Cancelled' && !$isCancelled) continue;

        // Circle state
        if ($stage === 'Cancelled') {
          $circleClass = $isCancelled ? 'cancelled' : 'pending';
          $icon        = $isCancelled ? '✕' : '○';
        } elseif ($isDone && !$isCurrent) {
          $circleClass = 'done';
          $icon        = '✓';
        } elseif ($isCurrent) {
          $circleClass = 'current';
          $icon        = '●';
        } else {
          $circleClass = 'pending';
          $icon        = '○';
        }

        // Label class
        $labelClass = $isPending ? 'pending' : ($isCurrent ? 'current' : '');

        // Date and message
        $trkRow = $historyMap[$stage] ?? null;
        $dateStr = $trkRow
            ? date('M j, Y  g:i A', strtotime($trkRow['updated_at']))
            : '';
        $msgStr  = $trkRow ? $trkRow['status_message'] : 'Pending';
      ?>
      <div class="tl-item">
        <div class="tl-circle <?php echo $circleClass; ?>"><?php echo $icon; ?></div>
        <div class="tl-content">
          <p class="tl-label <?php echo $labelClass; ?>"><?php echo $stage; ?></p>
          <?php if ($dateStr): ?>
            <p class="tl-date"><?php echo htmlspecialchars($dateStr, ENT_QUOTES, 'UTF-8'); ?></p>
            <p class="tl-message"><?php echo htmlspecialchars($msgStr, ENT_QUOTES, 'UTF-8'); ?></p>
          <?php else: ?>
            <p class="tl-message pending">Not yet updated</p>
          <?php endif; ?>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>

</div>
</body>
</html>
