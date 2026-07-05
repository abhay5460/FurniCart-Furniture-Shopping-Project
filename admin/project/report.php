<?php
if (session_status() === PHP_SESSION_NONE) session_start();

$conn = new mysqli('localhost:3307','root','','project');
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Active tab from URL, default = customers
$tab = in_array($_GET['tab'] ?? '', ['customers','products','orders','payments'])
       ? ($_GET['tab'] ?? 'customers')
       : 'customers';

// ── Fetch customer data ────────────────────────────────────
$customer_result = $conn->query("SELECT *, CONCAT(first_name, ' ', last_name) AS full_name FROM users ORDER BY user_id");

// ── Fetch product data (with optional price filter) ────────
$minPrice = isset($_GET['min_price']) && $_GET['min_price'] !== '' ? (int)$_GET['min_price'] : null;
$maxPrice = isset($_GET['max_price']) && $_GET['max_price'] !== '' ? (int)$_GET['max_price'] : null;
$prod_sql = "SELECT p.product_id, p.product_name, p.product_size, p.product_quantity,
                    p.product_price, c.category_name
             FROM product p JOIN category c ON p.category_id = c.category_id";
if ($minPrice !== null && $maxPrice !== null) {
  $prod_sql .= " WHERE p.product_price BETWEEN $minPrice AND $maxPrice";
}
$product_result = $conn->query($prod_sql);

// ── Fetch orders data ──────────────────────────────────────
// $order_result = $conn->query(
//   "SELECT o.order_id, o.order_date, o.order_price, CONCAT(u.first_name, ' ', u.last_name) AS customer_name, p.product_name
//    FROM orders o
//    JOIN users u         ON o.customer_id = u.user_id
//    JOIN order_details od ON o.order_id   = od.order_id
//    JOIN product p        ON od.product_id = p.product_id
//    ORDER BY o.order_id DESC"
// );

$order_result = $conn->query(
    "SELECT
        o.order_id,
        o.order_date,
        o.order_price,
        CONCAT(u.first_name, ' ', u.last_name) AS customer_name,

        GROUP_CONCAT(
            CONCAT(
                p.product_name
            )
            SEPARATOR ', '
        ) AS product_names

    FROM orders o

    JOIN users u
        ON o.customer_id = u.user_id

    JOIN order_details od
        ON o.order_id = od.order_id

    JOIN product p
        ON od.product_id = p.product_id

    GROUP BY
        o.order_id,
        o.order_date,
        o.order_price,
        customer_name

    ORDER BY o.order_id DESC"
);

// payment.order_id is 0 for all seeded rows — link via customer_id instead.
$payment_result = $conn->query(
  "SELECT p.payment_id, p.customer_id, p.payment_date, p.payment_mode,
          MIN(o.order_id) AS linked_order_id
   FROM payment p
   LEFT JOIN orders o ON o.customer_id = p.customer_id
   GROUP BY p.payment_id, p.customer_id, p.payment_date, p.payment_mode
   ORDER BY p.payment_id DESC"
);
?>
<?php include_once("inc/header.php"); ?>
<?php include_once("inc/sidebar.php"); ?>
<?php include_once("inc/main.php"); ?>

<style>
/* Tab bar */
.report-tabs { display:flex; gap:0; border-bottom:2px solid #e5e7eb; margin-bottom:24px; flex-wrap:wrap; }
.report-tab  {
  padding:11px 20px; font-size:13px; font-weight:500; color:#6b7280;
  text-decoration:none; border-bottom:2px solid transparent; margin-bottom:-2px;
  cursor:pointer; transition:color .18s, border-color .18s; white-space:nowrap;
}
.report-tab:hover { color:#1a1a2e; }
.report-tab.active { color:#1a1a2e; border-bottom-color:#1a1a2e; font-weight:600; }

/* Table */
.pg-table-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:16px; flex-wrap:wrap; gap:12px; }
.pg-table-title  { font-size:15px; font-weight:600; color:#1e2130; margin:0; }
.pg-table-count  { font-size:12px; color:#9ca3af; margin:3px 0 0; }
.pg-table { width:100%; border-collapse:collapse; font-size:13px; }
.pg-table th { padding:10px 14px; font-size:11px; font-weight:500; color:#9ca3af; text-transform:uppercase; letter-spacing:.05em; text-align:left; background:#f8f9fb; border-bottom:0.5px solid #e5e7eb; white-space:nowrap; }
.pg-table td { padding:12px 14px; color:#374151; border-bottom:0.5px solid #f0f0f0; vertical-align:middle; }
.pg-table tbody tr:last-child td { border-bottom:none; }
.pg-table tbody tr:hover td { background:#f8f9fb; }
.pg-table tbody tr:nth-child(even) td { background:#fafbfd; }
.pg-table tbody tr:nth-child(even):hover td { background:#f8f9fb; }

/* Toolbar */
.pg-toolbar { display:flex; align-items:center; gap:10px; flex-wrap:wrap; }
.pg-search { padding:8px 14px; border:0.5px solid #e5e7eb; border-radius:8px; font-size:13px; width:220px; outline:none; font-family:'Inter',sans-serif; }
.pg-search:focus { border-color:#b8943f; box-shadow:0 0 0 3px rgba(184,148,63,.12); }
.btn-outline-wc { color:#1a1a2e; background:none; border:0.5px solid #1a1a2e; padding:8px 16px; border-radius:8px; font-size:13px; font-weight:500; cursor:pointer; font-family:'Inter',sans-serif; text-decoration:none; transition:all .15s; display:inline-flex; align-items:center; gap:6px; }
.btn-outline-wc:hover { background:#1a1a2e; color:#fff; }
.btn-primary-wc { background:#1a1a2e; color:#fff; border:none; padding:8px 16px; border-radius:8px; font-size:13px; font-weight:500; cursor:pointer; font-family:'Inter',sans-serif; }
.btn-primary-wc:hover { background:#2d2d4e; }

/* Price filter */
.price-filter { display:flex; align-items:flex-end; gap:10px; flex-wrap:wrap; margin-bottom:18px; padding:14px 16px; background:#f8f9fb; border-radius:8px; border:0.5px solid #e5e7eb; }
.price-filter label { font-size:11px; font-weight:600; color:#6b7280; text-transform:uppercase; letter-spacing:.05em; display:block; margin-bottom:4px; }
.price-filter input[type=number] { height:36px; padding:0 10px; border:0.5px solid #e5e7eb; border-radius:7px; font-size:13px; width:110px; outline:none; font-family:'Inter',sans-serif; }
.price-filter input[type=number]:focus { border-color:#b8943f; }

/* Payment mode pill */
.mode-razorpay { background:#FAEEDA; color:#633806; display:inline-block; padding:3px 10px; border-radius:20px; font-size:11px; font-weight:600; }
.mode-upi      { background:#dbeafe; color:#1e40af; display:inline-block; padding:3px 10px; border-radius:20px; font-size:11px; font-weight:600; }
.mode-default  { background:#f3f4f6; color:#374151; display:inline-block; padding:3px 10px; border-radius:20px; font-size:11px; font-weight:600; }
</style>

<!-- Tab Navigation -->
<div class="report-tabs">
  <a href="?tab=customers" class="report-tab <?php echo $tab==='customers'?' active':''; ?>">
    👥 Customer Details
  </a>
  <a href="?tab=products" class="report-tab <?php echo $tab==='products'?' active':''; ?>">
    📦 Product Details
  </a>
  <a href="?tab=orders" class="report-tab <?php echo $tab==='orders'?' active':''; ?>">
    📋 Order Details
  </a>
  <a href="?tab=payments" class="report-tab <?php echo $tab==='payments'?' active':''; ?>">
    💳 Payment Details
  </a>
</div>

<!-- ════════════════════════════════════════
     TAB: CUSTOMERS
     ════════════════════════════════════════ -->
<?php if ($tab === 'customers'): ?>
<div class="wc-card">
  <div class="pg-table-header">
    <div>
      <p class="pg-table-title">Customer Details</p>
      <p class="pg-table-count"><?php echo (int)$customer_result->num_rows; ?> customers</p>
    </div>
    <div class="pg-toolbar">
      <input type="search" class="pg-search" id="custSearch" placeholder="Search customers…">
      <button class="btn-outline-wc" onclick="downloadCSV('customerTable','customer_details.csv')">
        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
        Export CSV
      </button>
    </div>
  </div>
  <div class="wc-table-wrap">
    <table class="pg-table" id="customerTable">
      <thead>
        <tr>
          <th>#</th><th>Name</th><th>Email</th><th>Mobile</th>
        </tr>
      </thead>
      <tbody>
        <?php $i=0; while ($row = $customer_result->fetch_assoc()): $i++; ?>
        <tr>
          <td style="color:#9ca3af;"><?php echo (int)$row['user_id']; ?></td>
          <td style="font-weight:500;"><?php echo htmlspecialchars($row['full_name'], ENT_QUOTES, 'UTF-8'); ?></td>
          <td style="color:#6b7280;"><?php echo htmlspecialchars($row['email'], ENT_QUOTES, 'UTF-8'); ?></td>
          <td><?php echo htmlspecialchars($row['mobile'], ENT_QUOTES, 'UTF-8'); ?></td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>
<script>
document.getElementById('custSearch').addEventListener('input', function(){
  var t = this.value.toLowerCase();
  document.querySelectorAll('#customerTable tbody tr').forEach(function(tr){
    tr.style.display = !t || tr.textContent.toLowerCase().includes(t) ? '' : 'none';
  });
});
</script>

<!-- ════════════════════════════════════════
     TAB: PRODUCTS
     ════════════════════════════════════════ -->
<?php elseif ($tab === 'products'): ?>
<div class="wc-card">
  <div class="pg-table-header">
    <div>
      <p class="pg-table-title">Product Details</p>
      <p class="pg-table-count"><?php echo (int)$product_result->num_rows; ?> products</p>
    </div>
    <div class="pg-toolbar">
      <input type="search" class="pg-search" id="prodSearch" placeholder="Search products…">
      <button class="btn-outline-wc" onclick="downloadCSV('productTable','product_details.csv')">
        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
        Export CSV
      </button>
    </div>
  </div>

  <!-- Price filter -->
  <form method="GET" action="" style="margin-bottom:18px;">
    <input type="hidden" name="tab" value="products">
    <div class="price-filter">
      <div>
        <label>Min Price (₹)</label>
        <input type="number" name="min_price" min="0" value="<?php echo htmlspecialchars((string)($minPrice ?? ''), ENT_QUOTES, 'UTF-8'); ?>" placeholder="0">
      </div>
      <div>
        <label>Max Price (₹)</label>
        <input type="number" name="max_price" min="0" value="<?php echo htmlspecialchars((string)($maxPrice ?? ''), ENT_QUOTES, 'UTF-8'); ?>" placeholder="500000">
      </div>
      <button type="submit" class="btn-primary-wc">Apply Filter</button>
      <?php if ($minPrice !== null): ?>
        <a href="?tab=products" class="btn-outline-wc">Clear</a>
      <?php endif; ?>
    </div>
  </form>

  <div class="wc-table-wrap">
    <table class="pg-table" id="productTable">
      <thead>
        <tr><th>ID</th><th>Product Name</th><th>Size</th><th>Qty</th><th>Category</th><th>Price</th></tr>
      </thead>
      <tbody>
        <?php while ($row = $product_result->fetch_assoc()): ?>
        <tr>
          <td style="color:#9ca3af;"><?php echo (int)$row['product_id']; ?></td>
          <td style="font-weight:500;"><?php echo htmlspecialchars(trim($row['product_name']), ENT_QUOTES, 'UTF-8'); ?></td>
          <td style="color:#6b7280;font-size:12px;"><?php echo htmlspecialchars($row['product_size'], ENT_QUOTES, 'UTF-8'); ?></td>
          <td><?php echo (int)$row['product_quantity']; ?></td>
          <td><?php echo htmlspecialchars($row['category_name'], ENT_QUOTES, 'UTF-8'); ?></td>
          <td style="font-weight:600;">₹<?php echo number_format((float)$row['product_price']); ?></td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>
<script>
document.getElementById('prodSearch').addEventListener('input', function(){
  var t = this.value.toLowerCase();
  document.querySelectorAll('#productTable tbody tr').forEach(function(tr){
    tr.style.display = !t || tr.textContent.toLowerCase().includes(t) ? '' : 'none';
  });
});
</script>

<!-- ════════════════════════════════════════
     TAB: ORDERS
     ════════════════════════════════════════ -->
<?php elseif ($tab === 'orders'): ?>
<div class="wc-card">
  <div class="pg-table-header">
    <div>
      <p class="pg-table-title">Order Details</p>
      <p class="pg-table-count"><?php echo (int)$order_result->num_rows; ?> orders</p>
    </div>
    <div class="pg-toolbar">
      <input type="search" class="pg-search" id="ordSearch" placeholder="Search orders…">
      <button class="btn-outline-wc" onclick="downloadCSV('orderTable','order_details.csv')">
        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
        Export CSV
      </button>
    </div>
  </div>
  <div class="wc-table-wrap">
    <table class="pg-table" id="orderTable">
      <thead>
        <tr><th>Order ID</th><th>Customer</th><th>Product</th><th>Date</th><th>Amount</th></tr>
      </thead>
      <tbody>
        <?php while ($row = $order_result->fetch_assoc()): ?>
        <tr>
          <td style="color:#9ca3af;font-weight:500;">#<?php echo (int)$row['order_id']; ?></td>
          <td style="font-weight:500;"><?php echo htmlspecialchars($row['customer_name'], ENT_QUOTES, 'UTF-8'); ?></td>
          <td><?php echo htmlspecialchars(trim($row['product_names']), ENT_QUOTES, 'UTF-8'); ?></td>
          <td style="color:#6b7280;"><?php echo date('M j, Y', strtotime($row['order_date'])); ?></td>
          <td style="font-weight:600;">₹<?php echo number_format((float)$row['order_price']); ?></td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>
<script>
document.getElementById('ordSearch').addEventListener('input', function(){
  var t = this.value.toLowerCase();
  document.querySelectorAll('#orderTable tbody tr').forEach(function(tr){
    tr.style.display = !t || tr.textContent.toLowerCase().includes(t) ? '' : 'none';
  });
});
</script>

<!-- ════════════════════════════════════════
     TAB: PAYMENTS
     ════════════════════════════════════════ -->
<?php elseif ($tab === 'payments'): ?>
<div class="wc-card">
  <div class="pg-table-header">
    <div>
      <p class="pg-table-title">Payment Details</p>
      <p class="pg-table-count"><?php echo (int)$payment_result->num_rows; ?> records</p>
    </div>
    <button class="btn-outline-wc" onclick="downloadCSV('paymentTable','payment_details.csv')">
      <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
      Export CSV
    </button>
  </div>
  <div class="wc-table-wrap">
    <table class="pg-table" id="paymentTable">
      <thead>
        <tr><th>Payment ID</th><th>Customer ID</th><th>Order ID</th><th>Date</th><th>Mode</th></tr>
      </thead>
      <tbody>
        <?php while ($row = $payment_result->fetch_assoc()):
          $mode = strtolower(trim((string)$row['payment_mode']));
          if (strpos($mode,'razorpay')!==false) $pc='mode-razorpay';
          elseif (strpos($mode,'upi')!==false)  $pc='mode-upi';
          else                                  $pc='mode-default';
        ?>
        <tr>
          <td style="color:#9ca3af;">#<?php echo (int)$row['payment_id']; ?></td>
          <td><?php echo (int)$row['customer_id']; ?></td>
          <td><?php
            $oid = (int)($row['linked_order_id'] ?? 0);
            echo $oid > 0
              ? '<span style="font-weight:500;">#' . $oid . '</span>'
              : '<span style="color:#9ca3af;">—</span>';
          ?></td>
          <td style="color:#6b7280;"><?php echo date('M j, Y', strtotime($row['payment_date'])); ?></td>
          <td><span class="<?php echo $pc; ?>"><?php echo htmlspecialchars((string)$row['payment_mode'], ENT_QUOTES, 'UTF-8'); ?></span></td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>
<?php endif; ?>

<!-- CSV export utility (shared) -->
<script>
function downloadCSV(tableId, filename) {
  var tbl = document.getElementById(tableId);
  if (!tbl) return;
  var rows = [], cells;
  Array.from(tbl.rows).forEach(function(tr) {
    cells = Array.from(tr.cells).map(function(td) {
      return '"' + td.textContent.replace(/"/g, '""').trim() + '"';
    });
    rows.push(cells.join(','));
  });
  var a = document.createElement('a');
  a.href = 'data:text/csv;charset=utf-8,' + encodeURIComponent(rows.join('\n'));
  a.download = filename;
  document.body.appendChild(a);
  a.click();
  document.body.removeChild(a);
}
</script>

<?php $conn->close(); include_once("inc/footer.php"); ?>
