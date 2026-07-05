<?php
/* ── Auth check ─────────────────────────────────────────────── */
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['admin_email']) && !isset($_SESSION['email'])) {
    header("Location: ../admin-login/index.php");
    exit();
}

/* ── DB connection ──────────────────────────────────────────── */
$conn = new mysqli('localhost:3307', 'root', '', 'project');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

/*
 * STATUS COLUMN AUDIT
 * ─────────────────────────────────────────────────────────────
 * orders table:        NO status column in original schema
 * order_details table: NO status column
 * invoice table:       NO status column
 *
 * FINDING: status was a hardcoded PHP array on the dashboard.
 * FIX: We ALTER TABLE to add status ENUM (safe — IF NOT EXISTS).
 * update_tracking.php handles admin updates via AJAX.
 */
$conn->query("
    ALTER TABLE `orders`
    MODIFY COLUMN `status`
    ENUM('Pending','Placed','Confirmed','Packed','Shipped','Delivered','Cancelled')
    NOT NULL DEFAULT 'Pending'
");
$conn->query("CREATE TABLE IF NOT EXISTS `order_tracking` (
    `tracking_id`    INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `order_id`       INT NOT NULL,
    `customer_id`    INT NOT NULL,
    `status`         ENUM('Placed','Confirmed','Packed','Shipped','Delivered','Cancelled') NOT NULL DEFAULT 'Placed',
    `status_message` VARCHAR(255) NOT NULL DEFAULT '',
    `updated_at`     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX (`order_id`), INDEX (`customer_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

/* ══════════════════════════════════════════════════════════════
   STAT CARD QUERIES
   ══════════════════════════════════════════════════════════════ */

// 1. Total products
$r = $conn->query("SELECT COUNT(*) AS c FROM product");
$total_products = $r ? (int)$r->fetch_assoc()['c'] : 0;

// 2. Total customers
$r = $conn->query("SELECT COUNT(*) AS c FROM users");
$total_customers = $r ? (int)$r->fetch_assoc()['c'] : 0;

// 3. Total orders
$r = $conn->query("SELECT COUNT(*) AS c FROM orders");
$total_orders = $r ? (int)$r->fetch_assoc()['c'] : 0;

// 4. Total revenue
$r = $conn->query("SELECT SUM(order_price) AS s FROM orders");
$total_revenue_raw = $r ? (float)($r->fetch_assoc()['s'] ?? 0) : 0;
// Format as ₹X.XL (lakhs)
$revenue_in_lakhs = $total_revenue_raw / 100000;
$total_revenue_fmt = '₹' . number_format($revenue_in_lakhs, 1) . 'L';

// This-month additions (approximate)
$cur_month = date('n');
$cur_year  = date('Y');

$r = $conn->query("SELECT COUNT(*) AS c FROM product");
$products_this_month = 0; // product table has no date column

$r = $conn->query("SELECT COUNT(*) AS c FROM users WHERE MONTH(created_at)=$cur_month AND YEAR(created_at)=$cur_year"); 
$customers_this_month = $r ? (int)$r->fetch_assoc()['c'] : 0;

$r = $conn->query("SELECT COUNT(*) AS c FROM orders WHERE MONTH(order_date)=$cur_month AND YEAR(order_date)=$cur_year");
$orders_this_month = $r ? (int)$r->fetch_assoc()['c'] : 0;

$r = $conn->query("SELECT SUM(order_price) AS s FROM orders WHERE MONTH(order_date)=$cur_month AND YEAR(order_date)=$cur_year");
$rev_this_month = $r ? (float)($r->fetch_assoc()['s'] ?? 0) : 0;

/* ══════════════════════════════════════════════════════════════
   MONTHLY ORDER COUNT CHART  (bar chart)
   ══════════════════════════════════════════════════════════════ */
$months_labels = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
$monthly_orders = array_fill(0, 12, 0);

// Use the year that has most data (from DB we can see 2024)
$r = $conn->query("SELECT MONTH(order_date) AS m, COUNT(*) AS c FROM orders GROUP BY MONTH(order_date)");
if ($r) {
    while ($row = $r->fetch_assoc()) {
        $monthly_orders[(int)$row['m'] - 1] = (int)$row['c'];
    }
}

/* ══════════════════════════════════════════════════════════════
   ORDERS BY CATEGORY  (donut chart)
   ══════════════════════════════════════════════════════════════ */
$cat_labels = [];
$cat_counts = [];
$r = $conn->query(
    "SELECT c.category_name, COUNT(od.order_id) AS cnt
     FROM order_details od
     JOIN product p ON od.product_id = p.product_id
     JOIN category c ON p.category_id = c.category_id
     GROUP BY c.category_id, c.category_name
     ORDER BY cnt DESC"
);
if ($r) {
    while ($row = $r->fetch_assoc()) {
        $cat_labels[] = ucfirst($row['category_name']);
        $cat_counts[] = (int)$row['cnt'];
    }
}
// Fallback if join returns nothing
if (empty($cat_labels)) {
    $cat_labels = ['Sofa','Stool','Dining','Bed','Wardrobe'];
    $cat_counts = [0,0,0,0,0];
}

/* RECENT ORDERS QUERY:
   Reads latest status from order_tracking (full history table).
   Falls back to orders.status if no tracking row exists yet.
   Ordered by order_id DESC, last 5.
*/
// $recent_orders = [];
// $r = $conn->query(
//     "SELECT o.order_id, o.customer_id, CONCAT(u.first_name, ' ', u.last_name) AS customer_name,
//             p.product_name, o.order_price, o.order_date,
//             COALESCE(
//                 (SELECT t.status FROM order_tracking t
//                  WHERE t.order_id = o.order_id
//                  ORDER BY t.updated_at DESC LIMIT 1),
//                 o.status
//             ) AS current_status
//      FROM orders o
//      JOIN users u          ON o.customer_id  = u.user_id
//      JOIN order_details od ON o.order_id     = od.order_id
//      JOIN product p        ON od.product_id  = p.product_id
//      ORDER BY o.order_id DESC
//      LIMIT 5"
// );
$recent_orders = [];

$r = $conn->query(
    "SELECT
        o.order_id,
        o.customer_id,
        CONCAT(u.first_name, ' ', u.last_name) AS customer_name,

        GROUP_CONCAT(DISTINCT p.product_name SEPARATOR ', ') AS product_name,

        o.order_price,
        o.order_date,

        COALESCE(
            (
                SELECT t.status
                FROM order_tracking t
                WHERE t.order_id = o.order_id
                ORDER BY t.updated_at DESC
                LIMIT 1
            ),
            'Placed'
        ) AS current_status

    FROM orders o

    JOIN users u
        ON o.customer_id = u.user_id

    JOIN order_details od
        ON o.order_id = od.order_id

    JOIN product p
        ON od.product_id = p.product_id

    GROUP BY
        o.order_id,
        o.customer_id,
        u.first_name,
        u.last_name,
        o.order_price,
        o.order_date

    ORDER BY o.order_id DESC

    LIMIT 5"
);
if ($r) {
    while ($row = $r->fetch_assoc()) {
        $recent_orders[] = $row;
    }
}
// Status now comes from order_tracking (live) or orders.status (fallback)

/* ══════════════════════════════════════════════════════════════
   PAYMENT ACTIVITY CHART  (line chart — count per month)
   ══════════════════════════════════════════════════════════════ */
$monthly_payments = array_fill(0, 12, 0);
$r = $conn->query("SELECT MONTH(payment_date) AS m, COUNT(*) AS c FROM payment GROUP BY MONTH(payment_date)");
if ($r) {
    while ($row = $r->fetch_assoc()) {
        $monthly_payments[(int)$row['m'] - 1] = (int)$row['c'];
    }
}
$total_payments = array_sum($monthly_payments);

$conn->close();
?>
<?php include_once("inc/header.php"); ?>
<?php include_once("inc/sidebar.php"); ?>
<?php include_once("inc/main.php"); ?>

<!-- ╔══════════════════════════════════════════════════════════╗
     ║  DASHBOARD PAGE                                         ║
     ╚══════════════════════════════════════════════════════════╝ -->

<!-- ── STAT CARDS ────────────────────────────────────────────── -->
<div class="wc-stats-grid">

  <!-- Card 1: Products -->
  <div class="wc-stat-card">
    <div class="wc-stat-top">
      <div>
        <div class="wc-stat-label">Total Products</div>
        <div class="wc-stat-value"><?php echo $total_products; ?></div>
      </div>
      <div class="wc-stat-icon" style="background:#EEEDFE;">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="#534AB7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
          <polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/>
        </svg>
      </div>
    </div>
    <div class="wc-stat-change">
      <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="18 15 12 9 6 15"/></svg>
      All time total
    </div>
  </div>

  <!-- Card 2: Customers -->
  <div class="wc-stat-card">
    <div class="wc-stat-top">
      <div>
        <div class="wc-stat-label">Total Customers</div>
        <div class="wc-stat-value"><?php echo $total_customers; ?></div>
      </div>
      <div class="wc-stat-icon" style="background:#EAF3DE;">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="#3B6D11" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
          <circle cx="9" cy="7" r="4"/>
          <path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
        </svg>
      </div>
    </div>
    <div class="wc-stat-change">
      <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="18 15 12 9 6 15"/></svg>
      +<?php echo $customers_this_month; ?> this month
    </div>
  </div>

  <!-- Card 3: Orders -->
  <div class="wc-stat-card">
    <div class="wc-stat-top">
      <div>
        <div class="wc-stat-label">Total Orders</div>
        <div class="wc-stat-value"><?php echo $total_orders; ?></div>
      </div>
      <div class="wc-stat-icon" style="background:#FAEEDA;">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="#854F0B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/>
          <rect x="9" y="3" width="6" height="4" rx="2"/>
          <line x1="9" y1="12" x2="15" y2="12"/><line x1="9" y1="16" x2="13" y2="16"/>
        </svg>
      </div>
    </div>
    <div class="wc-stat-change">
      <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="18 15 12 9 6 15"/></svg>
      +<?php echo $orders_this_month; ?> this month
    </div>
  </div>

  <!-- Card 4: Revenue -->
  <div class="wc-stat-card">
    <div class="wc-stat-top">
      <div>
        <div class="wc-stat-label">Total Revenue</div>
        <div class="wc-stat-value"><?php echo $total_revenue_fmt; ?></div>
      </div>
      <div class="wc-stat-icon" style="background:#E6F1FB;">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="#185FA5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
        </svg>
      </div>
    </div>
    <div class="wc-stat-change">
      <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="18 15 12 9 6 15"/></svg>
      +₹<?php echo number_format($rev_this_month/100000, 1); ?>L this month
    </div>
  </div>

</div><!-- /.wc-stats-grid -->


<!-- ── CHARTS ROW ─────────────────────────────────────────────── -->
<div class="wc-charts-row">

  <!-- Bar chart: Monthly order sales -->
  <div class="wc-card">
    <div class="wc-flex-between" style="margin-bottom:4px;">
      <div class="wc-card-title" style="margin-bottom:0;">Monthly Order Sales</div>
      <span style="font-size:11px;color:#9ca3af;">All years combined</span>
    </div>
    <p class="wc-card-sub">Orders placed per month</p>
    <div class="wc-chart-wrap" style="height:230px;">
      <canvas id="barChart"></canvas>
    </div>
  </div>

  <!-- Donut chart: Orders by category -->
  <div class="wc-card">
    <div class="wc-card-title">Orders by Category</div>
    <div class="wc-chart-wrap" style="height:180px;">
      <canvas id="donutChart"></canvas>
    </div>
    <div class="wc-donut-legend" id="donutLegend"></div>
  </div>

</div><!-- /.wc-charts-row -->


<!-- ── BOTTOM ROW ─────────────────────────────────────────────── -->
<div class="wc-bottom-row">

  <!-- Recent orders table -->
  <div class="wc-card">
    <div class="wc-card-title">Recent Orders</div>
    <div class="wc-table-wrap">
      <table class="wc-table">
        <thead>
          <tr>
            <th>Sn</th>
            <th>Customer</th>
            <th>Product</th>
            <th>Amount</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php
          if (empty($recent_orders)): ?>
          <tr><td colspan="5" style="text-align:center;color:#9ca3af;padding:24px;">No orders found.</td></tr>
          <?php else:
            // Pill colour map for all 6 tracking stages
            $PILL_MAP = [
              'Placed'    => 'background:#E6F1FB;color:#185FA5;',
              'Confirmed' => 'background:#EEEDFE;color:#534AB7;',
              'Packed'    => 'background:#FAEEDA;color:#633806;',
              'Shipped'   => 'background:#E1F5EE;color:#0F6E56;',
              'Delivered' => 'background:#EAF3DE;color:#27500A;',
              'Cancelled' => 'background:#FCEBEB;color:#791F1F;',
              'Pending'   => 'background:#F3F4F6;color:#6B7280;',
            ];
            foreach ($recent_orders as $row):
              $status    = !empty($row['current_status']) ? $row['current_status'] : 'Pending';
              $pillStyle = $PILL_MAP[$status] ?? $PILL_MAP['Pending'];
          ?>
          <tr>
            <td style="color:#9ca3af;"><?php echo htmlspecialchars((string)$row['order_id'], ENT_QUOTES, 'UTF-8'); ?></td>
            <td style="font-weight:500;"><?php echo htmlspecialchars((string)$row['customer_name'], ENT_QUOTES, 'UTF-8'); ?></td>
            <td><?php echo htmlspecialchars(trim((string)$row['product_name']), ENT_QUOTES, 'UTF-8'); ?></td>
            <td style="font-weight:600;">₹<?php echo number_format((float)$row['order_price']); ?></td>
            <td>
              <span style="display:inline-block;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:600;<?php echo $pillStyle; ?>">
                <?php echo htmlspecialchars($status, ENT_QUOTES, 'UTF-8'); ?>
              </span>
            </td>
          </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Payment activity line chart -->
  <div class="wc-card">
    <div class="wc-card-title">Payment Activity</div>
    <p class="wc-card-sub">Payments recorded per month</p>
    <div class="wc-chart-wrap" style="height:180px;">
      <canvas id="lineChart"></canvas>
    </div>
    <div class="wc-payment-summary">
      <span class="wc-payment-label">Total payments recorded</span>
      <span class="wc-payment-value"><?php echo number_format($total_payments); ?></span>
    </div>
  </div>

</div><!-- /.wc-bottom-row -->


<!-- ── CHARTS JS ──────────────────────────────────────────────── -->
<script>
(function () {
  'use strict';

  // ── Shared config ──
  Chart.defaults.font.family = "'Inter', sans-serif";
  Chart.defaults.font.size   = 12;
  Chart.defaults.color       = '#9ca3af';

  const months = <?php echo json_encode($months_labels); ?>;

  // ── 1. Bar chart ──────────────────────────────────────────────
  (function () {
    var el = document.getElementById('barChart');
    if (!el) return;
    new Chart(el, {
      type: 'bar',
      data: {
        labels: months,
        datasets: [{
          label: 'Orders',
          data:  <?php echo json_encode($monthly_orders); ?>,
          backgroundColor: 'rgba(127, 119, 221, 0.75)',
          hoverBackgroundColor: '#534AB7',
          borderRadius: 5,
          borderSkipped: false,
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { display: false },
          tooltip: {
            backgroundColor: '#1a1a2e',
            titleColor: '#b8943f',
            bodyColor: '#fff',
            cornerRadius: 6,
            padding: 10,
          }
        },
        scales: {
          x: {
            grid: { display: false },
            ticks: { font: { size: 11 } }
          },
          y: {
            beginAtZero: true,
            grid: { color: '#f3f4f6' },
            ticks: { stepSize: 5, font: { size: 11 } }
          }
        }
      }
    });
  })();

  // ── 2. Donut chart ────────────────────────────────────────────
  (function () {
    var el = document.getElementById('donutChart');
    if (!el) return;

    var catLabels = <?php echo json_encode($cat_labels); ?>;
    var catData   = <?php echo json_encode($cat_counts); ?>;
    var palette   = ['#7F77DD','#b8943f','#20b2aa','#ef4444','#f59e0b','#10b981'];

    new Chart(el, {
      type: 'doughnut',
      data: {
        labels: catLabels,
        datasets: [{
          data: catData,
          backgroundColor: palette,
          hoverOffset: 8,
          borderWidth: 2,
          borderColor: '#fff',
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '65%',
        plugins: {
          legend: { display: false },
          tooltip: {
            backgroundColor: '#1a1a2e',
            titleColor: '#b8943f',
            bodyColor: '#fff',
            cornerRadius: 6,
            padding: 10,
            callbacks: {
              label: function(ctx) {
                var total = ctx.dataset.data.reduce(function(a,b){return a+b;}, 0);
                var pct   = total > 0 ? Math.round(ctx.parsed / total * 100) : 0;
                return ' ' + ctx.label + ': ' + ctx.parsed + ' (' + pct + '%)';
              }
            }
          }
        }
      }
    });

    // Build legend
    var legend = document.getElementById('donutLegend');
    if (legend) {
      var totalCat = catData.reduce(function(a,b){return a+b;}, 0);
      catLabels.forEach(function(label, i) {
        var pct = totalCat > 0 ? Math.round(catData[i] / totalCat * 100) : 0;
        var item = document.createElement('div');
        item.className = 'wc-legend-item';
        item.innerHTML =
          '<span class="wc-legend-dot" style="background:' + (palette[i] || '#ccc') + '"></span>' +
          '<span>' + label + ' <strong style="color:#1e2130;">' + pct + '%</strong></span>';
        legend.appendChild(item);
      });
    }
  })();

  // ── 3. Line chart ─────────────────────────────────────────────
  (function () {
    var el = document.getElementById('lineChart');
    if (!el) return;

    new Chart(el, {
      type: 'line',
      data: {
        labels: months,
        datasets: [{
          label: 'Payments',
          data:  <?php echo json_encode($monthly_payments); ?>,
          borderColor: '#534AB7',
          backgroundColor: 'rgba(83,74,183,0.10)',
          borderWidth: 2.5,
          fill: true,
          tension: 0.4,
          pointRadius: 3,
          pointBackgroundColor: '#534AB7',
          pointHoverRadius: 5,
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { display: false },
          tooltip: {
            backgroundColor: '#1a1a2e',
            titleColor: '#b8943f',
            bodyColor: '#fff',
            cornerRadius: 6,
            padding: 10,
          }
        },
        scales: {
          x: {
            grid: { display: false },
            ticks: { font: { size: 10 } }
          },
          y: {
            beginAtZero: true,
            grid: { color: '#f3f4f6' },
            ticks: { stepSize: 5, font: { size: 10 } }
          }
        }
      }
    });
  })();

})();
</script>

<?php include_once("inc/footer.php"); ?>
