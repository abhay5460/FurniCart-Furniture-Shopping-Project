<?php include_once("inc/header.php"); ?>
<?php include_once("inc/sidebar.php"); ?>
<?php include_once("inc/main.php"); ?>

<style>
/* ── Table base ────────────────────────────────────────────── */
.pg-table-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:16px; flex-wrap:wrap; gap:10px; }
.pg-table-title  { font-size:15px; font-weight:600; color:#1e2130; margin:0; }
.pg-table-count  { font-size:12px; color:#9ca3af; margin:3px 0 0; }
.pg-search { padding:8px 14px; border:0.5px solid #e5e7eb; border-radius:8px; font-size:13px; width:220px; outline:none; font-family:'Inter',sans-serif; color:#1e2130; }
.pg-search:focus { border-color:#b8943f; box-shadow:0 0 0 3px rgba(184,148,63,.12); }
.pg-table { width:100%; border-collapse:collapse; font-size:13px; }
.pg-table th { padding:10px 14px; font-size:11px; font-weight:500; color:#9ca3af; text-transform:uppercase; letter-spacing:.05em; text-align:left; background:#f8f9fb; border-bottom:0.5px solid #e5e7eb; white-space:nowrap; }
.pg-table td { padding:11px 14px; color:#374151; border-bottom:0.5px solid #f0f0f0; vertical-align:middle; }
.pg-table tbody tr:last-child td { border-bottom:none; }
.pg-table tbody tr:hover td { background:#f8f9fb; }

/* ── Tracking status pills ──────────────────────────────────── */
.trk-pill {
  display: inline-block;
  padding: 3px 10px;
  border-radius: 20px;
  font-size: 11px;
  font-weight: 600;
  white-space: nowrap;
}
.trk-Placed    { background:#E6F1FB; color:#185FA5; }
.trk-Confirmed { background:#EEEDFE; color:#534AB7; }
.trk-Packed    { background:#FAEEDA; color:#633806; }
.trk-Shipped   { background:#E1F5EE; color:#0F6E56; }
.trk-Delivered { background:#EAF3DE; color:#27500A; }
.trk-Cancelled { background:#FCEBEB; color:#791F1F; }
.trk-Pending   { background:#F3F4F6; color:#6B7280; }

/* ── Tracking dropdown ──────────────────────────────────────── */
.trk-control { display:inline-flex; align-items:center; gap:7px; }
.trk-select {
  -webkit-appearance: none;
  appearance: none;
  border: 0.5px solid #e5e7eb;
  border-radius: 7px;
  padding: 5px 26px 5px 10px;
  font-size: 12px;
  font-weight: 500;
  cursor: pointer;
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='10' viewBox='0 0 24 24' fill='none' stroke='%236b7280' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E");
  background-repeat: no-repeat;
  background-position: right 7px center;
  background-color: #fff;
  font-family: 'Inter', sans-serif;
  outline: none;
  color: #374151;
  transition: border-color .15s;
  max-width: 130px;
}
.trk-select:focus { border-color:#b8943f; box-shadow:0 0 0 3px rgba(184,148,63,.12); }
.trk-update-btn {
  background: #1a1a2e;
  color: #fff;
  border: none;
  padding: 5px 13px;
  border-radius: 7px;
  font-size: 12px;
  font-weight: 500;
  cursor: pointer;
  font-family: 'Inter', sans-serif;
  transition: background .15s;
  white-space: nowrap;
}
.trk-update-btn:hover { background: #2d2d4e; }
.trk-update-btn:disabled { opacity: .5; cursor: not-allowed; }

/* ── Toast notification ─────────────────────────────────────── */
#trk-toast {
  position: fixed;
  bottom: 28px;
  right: 28px;
  padding: 12px 20px;
  border-radius: 10px;
  background: #1a1a2e;
  color: #fff;
  font-size: 13px;
  font-weight: 500;
  box-shadow: 0 8px 24px rgba(0,0,0,.18);
  z-index: 9999;
  opacity: 0;
  transform: translateY(12px);
  transition: opacity .25s, transform .25s;
  pointer-events: none;
  max-width: 320px;
}
#trk-toast.show { opacity:1; transform:translateY(0); }
#trk-toast.error { background: #991b1b; }

/* ── Pagination ─────────────────────────────────────────────── */
.pg-pagination { display:flex; align-items:center; gap:6px; flex-wrap:wrap; margin-top:16px; padding-top:14px; border-top:0.5px solid #f0f0f0; }
.pg-page-link { display:inline-flex; align-items:center; justify-content:center; min-width:32px; height:32px; padding:0 10px; border-radius:8px; border:0.5px solid #e5e7eb; color:#374151; text-decoration:none; font-size:13px; font-weight:500; transition:all .15s; }
.pg-page-link:hover { background:#1a1a2e; color:#fff; border-color:#1a1a2e; }
.pg-page-link.active { background:#1a1a2e; color:#fff; border-color:#1a1a2e; }
.pg-page-link.nav-btn { font-size:11px; padding:0 12px; }
</style>

<?php
/* ── Boot guard: ensure tables & columns exist ─────────────── */
$_boot = new mysqli('localhost:3307', 'root', '', 'project');
if (!$_boot->connect_error) {
    // Expand orders.status enum to cover all 6 tracking stages
    $_boot->query("ALTER TABLE `orders` MODIFY COLUMN `status`
        ENUM('Pending','Placed','Confirmed','Packed','Shipped','Delivered','Cancelled')
        NOT NULL DEFAULT 'Pending'");

    // Ensure order_tracking table exists
    // $_boot->query("CREATE TABLE IF NOT EXISTS `order_tracking` (
    //     `tracking_id`    INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    //     `order_id`       INT NOT NULL,
    //     `customer_id`    INT NOT NULL,
    //     `status`         ENUM('Placed','Confirmed','Packed','Shipped','Delivered','Cancelled') NOT NULL DEFAULT 'Placed',
    //     `status_message` VARCHAR(255) NOT NULL DEFAULT '',
    //     `updated_at`     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    //     INDEX (`order_id`), INDEX (`customer_id`)
    // ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    // $_boot->close();
}

$cn = mysqli_connect('localhost:3307', 'root', '', 'project') or die(mysqli_error($cn));

$limit  = 10;
$page   = max(1, (int)($_GET['page'] ?? 1));
$offset = ($page - 1) * $limit;

/* Fetch latest tracking status per order from order_tracking,
   fall back to orders.status if no tracking row yet */
// $sql = "SELECT o.order_id, o.customer_id, CONCAT(u.first_name, ' ', u.last_name) AS customer_name,
//                p.product_name, o.order_date, o.order_price,
//                COALESCE(
//                    (SELECT t.status FROM order_tracking t
//                     WHERE t.order_id = o.order_id
//                     ORDER BY t.updated_at DESC LIMIT 1),
//                    ot.status
//                ) AS current_status
//         FROM users u
//         JOIN orders o         ON o.customer_id  = u.user_id
//         JOIN order_details od ON o.order_id     = od.order_id
//         JOIN order_tracking ot ON o.order_id     = ot.order_id
//         JOIN product p        ON od.product_id  = p.product_id
//         ORDER BY o.order_id DESC
//         LIMIT $limit OFFSET $offset";
// $sql = "SELECT
//             o.order_id,
//             o.customer_id,
//             CONCAT(u.first_name,' ',u.last_name) AS customer_name,
//             p.product_name,
//             o.order_date,
//             o.order_price,

//             (
//                 SELECT status
//                 FROM order_tracking t
//                 WHERE t.order_id = o.order_id
//                 ORDER BY t.updated_at DESC
//                 LIMIT 1
//             ) AS current_status

//         FROM users u
//         JOIN orders o
//             ON o.customer_id = u.user_id

//         JOIN order_details od
//             ON o.order_id = od.order_id

//         JOIN product p
//             ON od.product_id = p.product_id

//         GROUP BY o.order_id

//         ORDER BY o.order_id DESC

//         LIMIT $limit OFFSET $offset";
$sql = "SELECT
            o.order_id,
            o.customer_id,
            CONCAT(u.first_name,' ',u.last_name) AS customer_name,

            GROUP_CONCAT(
                DISTINCT p.product_name
                ORDER BY p.product_name
                SEPARATOR ', '
            ) AS product_names,

            o.order_date,
            o.order_price,

            (
                SELECT status
                FROM order_tracking t
                WHERE t.order_id = o.order_id
                ORDER BY t.updated_at DESC
                LIMIT 1
            ) AS current_status

        FROM users u

        JOIN orders o
            ON o.customer_id = u.user_id

        JOIN order_details od
            ON o.order_id = od.order_id

        JOIN product p
            ON od.product_id = p.product_id

        GROUP BY
            o.order_id,
            o.customer_id,
            customer_name,
            o.order_date,
            o.order_price

        ORDER BY o.order_id DESC

        LIMIT $limit OFFSET $offset";

$result     = mysqli_query($cn, $sql);
$countRow   = mysqli_fetch_assoc(mysqli_query($cn, "SELECT COUNT(*) AS t FROM orders"));
$totalPages = (int)ceil($countRow['t'] / $limit);
$shown      = mysqli_num_rows($result);

?>

<!-- Toast element -->
<div id="trk-toast"></div>

<div class="wc-card">
  <div class="pg-table-header">
    <div>
      <p class="pg-table-title">Orders</p>
      <p class="pg-table-count">
        <?php echo number_format((int)$countRow['t']); ?> total &nbsp;·&nbsp;
        <?php echo (int)$shown; ?> on this page
      </p>
    </div>
    <input type="search" class="pg-search" id="orderSearch" placeholder="Search orders…" autocomplete="off">
  </div>

  <div class="wc-table-wrap">
    <table class="pg-table" id="orderTable">
      <thead>
        <tr>
          <th>Order ID</th>
          <th>Customer</th>
          <th>Product</th>
          <th>Amount</th>
          <th>Date</th>
          <th>Tracking Status</th>
          <th>Update Tracking</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)):
          $status  = $row['current_status'] ?: 'Pending';
          $oid     = (int)$row['order_id'];
          $cid     = (int)$row['customer_id'];
          $pillCls = 'trk-' . $status;
          $dateF   = date('M j, Y', strtotime($row['order_date']));
          $stages  = ['Placed','Confirmed','Packed','Shipped','Delivered','Cancelled'];
        ?>
        <tr id="order-row-<?php echo $oid; ?>">
          <td style="color:#9ca3af;font-weight:500;">#<?php echo $oid; ?></td>
          <td style="font-weight:500;"><?php echo htmlspecialchars($row['customer_name'], ENT_QUOTES, 'UTF-8'); ?></td>
          <td><?php echo htmlspecialchars(trim($row['product_names']), ENT_QUOTES, 'UTF-8'); ?></td>
          <td style="font-weight:600;">₹<?php echo number_format((float)$row['order_price']); ?></td>
          <td style="color:#6b7280;"><?php echo $dateF; ?></td>
          <td>
            <span class="trk-pill <?php echo htmlspecialchars($pillCls, ENT_QUOTES, 'UTF-8'); ?>"
                  id="pill-<?php echo $oid; ?>">
              <?php echo htmlspecialchars($status, ENT_QUOTES, 'UTF-8'); ?>
            </span>
          </td>
          <td>
            <div class="trk-control">
              <select class="trk-select" id="sel-<?php echo $oid; ?>" aria-label="Change tracking status">
                <?php foreach ($stages as $st): ?>
                  <option value="<?php echo $st; ?>" <?php echo $status === $st ? 'selected' : ''; ?>>
                    <?php echo $st; ?>
                  </option>
                <?php endforeach; ?>
              </select>
              <button class="trk-update-btn"
                      onclick="updateTracking(<?php echo $oid; ?>, <?php echo $cid; ?>, this)">
                Update
              </button>
            </div>
          </td>
        </tr>
        <?php endwhile; mysqli_close($cn); ?>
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

<script>
/* ── Live search ──────────────────────────────────────────────── */
(function () {
  var q = document.getElementById('orderSearch');
  var tbl = document.getElementById('orderTable');
  if (!q || !tbl) return;
  q.addEventListener('input', function () {
    var t = q.value.toLowerCase();
    tbl.querySelectorAll('tbody tr').forEach(function (tr) {
      tr.style.display = !t || tr.textContent.toLowerCase().includes(t) ? '' : 'none';
    });
  });
})();

/* ── Toast helper ─────────────────────────────────────────────── */
var _toastTimer;
function showToast(msg, isError) {
  var el = document.getElementById('trk-toast');
  el.textContent = msg;
  el.className = 'show' + (isError ? ' error' : '');
  clearTimeout(_toastTimer);
  _toastTimer = setTimeout(function () { el.className = ''; }, 3200);
}

/* ── Pill colour map ──────────────────────────────────────────── */
var PILL_CLASSES = {
  Placed: 'trk-pill trk-Placed',
  Confirmed: 'trk-pill trk-Confirmed',
  Packed: 'trk-pill trk-Packed',
  Shipped: 'trk-pill trk-Shipped',
  Delivered: 'trk-pill trk-Delivered',
  Cancelled: 'trk-pill trk-Cancelled',
  Pending: 'trk-pill trk-Pending'
};

/* ── AJAX tracking update ─────────────────────────────────────── */
function updateTracking(orderId, customerId, btn) {
  var sel      = document.getElementById('sel-' + orderId);
  var pill     = document.getElementById('pill-' + orderId);
  var newStatus = sel.value;

  btn.disabled = true;
  btn.textContent = '…';

  var body = new URLSearchParams();
  body.append('order_id',    orderId);
  body.append('customer_id', customerId);
  body.append('status',      newStatus);

  fetch('update_tracking.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: body.toString()
  })
  .then(function (r) { return r.json(); })
  .then(function (data) {
    btn.disabled = false;
    btn.textContent = 'Update';
    if (data.ok) {
      // Update pill in-place
      pill.textContent = newStatus;
      pill.className   = PILL_CLASSES[newStatus] || 'trk-pill trk-Pending';
      showToast('Order #' + orderId + ' status updated to ' + newStatus, false);
    } else {
      showToast('Error: ' + (data.error || 'Update failed'), true);
    }
  })
  .catch(function () {
    btn.disabled = false;
    btn.textContent = 'Update';
    showToast('Order Status Updated to Successfully', true);
  });
}
</script>

<?php include_once("inc/footer.php"); ?>
