<?php session_start(); ?>
<?php include_once("inc/header.php"); ?>
<?php include_once("inc/sidebar.php"); ?>
<?php include_once("inc/main.php"); ?>

<style>
/* Stat mini-cards */
.pay-stats { display:grid; grid-template-columns:repeat(3,1fr); gap:16px; margin-bottom:20px; }
@media(max-width:700px){ .pay-stats { grid-template-columns:1fr; } }
.pay-stat-card { background:#fff; border-radius:10px; border:0.5px solid #e5e7eb; padding:18px 20px; box-shadow:0 1px 3px rgba(0,0,0,.04); }
.pay-stat-label { font-size:12px; color:#6b7280; font-weight:500; margin-bottom:6px; }
.pay-stat-value { font-size:26px; font-weight:700; color:#1e2130; line-height:1; }

/* Table */
.pg-table-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:16px; flex-wrap:wrap; gap:10px; }
.pg-table-title  { font-size:15px; font-weight:600; color:#1e2130; margin:0; }
.pg-table-count  { font-size:12px; color:#9ca3af; margin:3px 0 0; }
.pg-table { width:100%; border-collapse:collapse; font-size:13px; }
.pg-table th { padding:10px 14px; font-size:11px; font-weight:500; color:#9ca3af; text-transform:uppercase; letter-spacing:.05em; text-align:left; background:#f8f9fb; border-bottom:0.5px solid #e5e7eb; white-space:nowrap; }
.pg-table td { padding:12px 14px; color:#374151; border-bottom:0.5px solid #f0f0f0; vertical-align:middle; }
.pg-table tbody tr:last-child td { border-bottom:none; }
.pg-table tbody tr:hover td { background:#f8f9fb; }

/* Payment mode pills */
.mode-razorpay { background:#FAEEDA; color:#633806; display:inline-block; padding:3px 10px; border-radius:20px; font-size:11px; font-weight:600; }
.mode-upi      { background:#dbeafe; color:#1e40af; display:inline-block; padding:3px 10px; border-radius:20px; font-size:11px; font-weight:600; }
.mode-cod      { background:#f3f4f6; color:#374151; display:inline-block; padding:3px 10px; border-radius:20px; font-size:11px; font-weight:600; }
.mode-card     { background:#ede9fe; color:#5b21b6; display:inline-block; padding:3px 10px; border-radius:20px; font-size:11px; font-weight:600; }
.mode-default  { background:#f3f4f6; color:#374151; display:inline-block; padding:3px 10px; border-radius:20px; font-size:11px; font-weight:600; }

/* Pagination */
.pg-pagination { display:flex; align-items:center; gap:6px; flex-wrap:wrap; margin-top:16px; padding-top:14px; border-top:0.5px solid #f0f0f0; }
.pg-page-link { display:inline-flex; align-items:center; justify-content:center; min-width:32px; height:32px; padding:0 10px; border-radius:8px; border:0.5px solid #e5e7eb; color:#374151; text-decoration:none; font-size:13px; font-weight:500; transition:all .15s; }
.pg-page-link:hover { background:#1a1a2e; color:#fff; border-color:#1a1a2e; }
.pg-page-link.active { background:#1a1a2e; color:#fff; border-color:#1a1a2e; }
.pg-page-link.nav-btn { font-size:11px; padding:0 12px; }
</style>

<?php
$cn = mysqli_connect("localhost:3307", "root", "", "project") or die(mysqli_connect_error());

// ── Summary stats ──────────────────────────────────────────
$r = mysqli_query($cn, "SELECT COUNT(*) AS c FROM payment");
$total_pay = (int)mysqli_fetch_assoc($r)['c'];

// Revenue: payment table stores order_id=0 for all seeded rows (no direct link).
// Use SUM(order_price) from orders table as the real total revenue figure.
$r = mysqli_query($cn, "SELECT SUM(order_price) AS s FROM orders");
$total_amt = (float)(mysqli_fetch_assoc($r)['s'] ?? 0);

$cur_month = date('n'); $cur_year = date('Y');
$r = mysqli_query($cn, "SELECT COUNT(*) AS c FROM payment WHERE MONTH(payment_date)=$cur_month AND YEAR(payment_date)=$cur_year");
$this_month = (int)mysqli_fetch_assoc($r)['c'];

// ── Pagination ─────────────────────────────────────────────
$limit = 10;
$page  = max(1, (int)($_GET['page'] ?? 1));
$offset = ($page - 1) * $limit;

// payment.order_id is 0 for all seeded rows — link via customer_id instead.
// LEFT JOIN ensures payments still show even when no matching order exists.
$result = mysqli_query($cn, "SELECT p.payment_id, p.payment_date, p.payment_mode, p.customer_id,
                                    MIN(o.order_id) AS linked_order_id
                              FROM payment p
                              LEFT JOIN orders o ON o.customer_id = p.customer_id
                              GROUP BY p.payment_id, p.payment_date, p.payment_mode, p.customer_id
                              ORDER BY p.payment_id DESC
                              LIMIT $limit OFFSET $offset");

$r2 = mysqli_fetch_assoc(mysqli_query($cn, "SELECT COUNT(*) AS t FROM payment"));
$totalPages = (int)ceil($r2['t'] / $limit);
?>

<!-- Stat mini-cards -->
<div class="pay-stats">
  <div class="pay-stat-card">
    <div class="pay-stat-label">Total Payments</div>
    <div class="pay-stat-value"><?php echo number_format($total_pay); ?></div>
  </div>
  <div class="pay-stat-card">
    <div class="pay-stat-label">Total Order Revenue</div>
    <div class="pay-stat-value"><?php
      if ($total_amt >= 100000) {
        echo '₹' . number_format($total_amt / 100000, 1) . 'L';
      } else {
        echo '₹' . number_format($total_amt);
      }
    ?></div>
  </div>
  <div class="pay-stat-card">
    <div class="pay-stat-label">This Month</div>
    <div class="pay-stat-value"><?php echo number_format($this_month); ?></div>
  </div>
</div>

<!-- Table card -->
<div class="wc-card">
  <div class="pg-table-header">
    <div>
      <p class="pg-table-title">Payment Transactions</p>
      <p class="pg-table-count"><?php echo number_format($r2['t']); ?> total records</p>
    </div>
  </div>

  <div class="wc-table-wrap">
    <table class="pg-table">
      <thead>
        <tr>
          <th>Payment ID</th>
          <th>Customer ID</th>
          <th>Order ID</th>
          <th>Date</th>
          <th>Payment Mode</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)):
          $mode = strtolower(trim((string)$row['payment_mode']));
          if (strpos($mode, 'razorpay') !== false)   $pillClass = 'mode-razorpay';
          elseif (strpos($mode, 'upi') !== false)    $pillClass = 'mode-upi';
          elseif (strpos($mode, 'card') !== false)   $pillClass = 'mode-card';
          elseif (strpos($mode, 'cod') !== false)    $pillClass = 'mode-cod';
          else                                       $pillClass = 'mode-default';
          $dateFormatted = date('M j, Y', strtotime($row['payment_date']));
        ?>
        <tr>
          <td style="color:#9ca3af;font-weight:500;">#<?php echo htmlspecialchars((string)$row['payment_id'], ENT_QUOTES, 'UTF-8'); ?></td>
          <td><?php echo htmlspecialchars((string)$row['customer_id'], ENT_QUOTES, 'UTF-8'); ?></td>
          <td><?php
            $oid = (int)($row['linked_order_id'] ?? 0);
            if ($oid > 0) {
              echo '<span style="font-weight:500;">#' . $oid . '</span>';
            } else {
              echo '<span style="color:#9ca3af;font-size:12px;">—</span>';
            }
          ?></td>
          <td style="color:#6b7280;"><?php echo htmlspecialchars($dateFormatted, ENT_QUOTES, 'UTF-8'); ?></td>
          <td><span class="<?php echo $pillClass; ?>"><?php echo htmlspecialchars((string)$row['payment_mode'], ENT_QUOTES, 'UTF-8'); ?></span></td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>

  <!-- Pagination -->
  <div class="pg-pagination">
    <?php if ($page > 1): ?>
      <a class="pg-page-link nav-btn" href="?page=<?php echo $page - 1; ?>">← Prev</a>
    <?php endif; ?>
    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
      <a class="pg-page-link<?php echo $i === $page ? ' active' : ''; ?>" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
    <?php endfor; ?>
    <?php if ($page < $totalPages): ?>
      <a class="pg-page-link nav-btn" href="?page=<?php echo $page + 1; ?>">Next →</a>
    <?php endif; ?>
  </div>
</div>

<?php mysqli_close($cn); include_once("inc/footer.php"); ?>
