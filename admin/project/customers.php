<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['admin_email']) && !isset($_SESSION['email'])) {
    header("Location: ../admin-login/index.php");
    exit();
}

$conn = new mysqli('localhost:3307', 'root', '', 'project');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Ensure users table has a created_at column for the "New This Month" metric (ignore error if exists)
try {
    @$conn->query("ALTER TABLE users ADD COLUMN created_at DATETIME DEFAULT CURRENT_TIMESTAMP");
} catch (Exception $e) {
    // Column already exists, ignore
}

// Stats queries
$total_customers_q = $conn->query("SELECT COUNT(*) as c FROM users");
$total_customers = $total_customers_q ? (int)$total_customers_q->fetch_assoc()['c'] : 0;

$new_this_month_q = $conn->query("SELECT COUNT(*) as c FROM users WHERE MONTH(created_at) = MONTH(CURRENT_DATE()) AND YEAR(created_at) = YEAR(CURRENT_DATE())");
$new_this_month = $new_this_month_q ? (int)$new_this_month_q->fetch_assoc()['c'] : 0;

$with_orders_q = $conn->query("SELECT COUNT(DISTINCT customer_id) as c FROM orders");
$with_orders = $with_orders_q ? (int)$with_orders_q->fetch_assoc()['c'] : 0;

// Pagination
$limit = 25;
$page = max(1, (int)($_GET['page'] ?? 1));
$offset = ($page - 1) * $limit;

$search = $_GET['search'] ?? '';
$where_clause = "";
if ($search) {
    $safe_search = $conn->real_escape_string($search);
    $where_clause = " WHERE u.first_name LIKE '%$safe_search%' OR u.last_name LIKE '%$safe_search%' OR u.email LIKE '%$safe_search%' ";
}

$count_q = $conn->query("SELECT COUNT(*) as c FROM users u $where_clause");
$total_filtered = $count_q ? (int)$count_q->fetch_assoc()['c'] : 0;
$total_pages = ceil($total_filtered / $limit);

$sql = "
    SELECT u.user_id, u.first_name, u.last_name, u.email, u.mobile, 
           COUNT(o.order_id) as order_count
    FROM users u
    LEFT JOIN orders o ON u.user_id = o.customer_id
    $where_clause
    GROUP BY u.user_id, u.first_name, u.last_name, u.email, u.mobile
    ORDER BY u.user_id DESC
    LIMIT $limit OFFSET $offset
";
$customers_result = $conn->query($sql);
$shown = $customers_result ? $customers_result->num_rows : 0;

function getInitials($first, $last) {
    $f = strtoupper(substr(trim($first), 0, 1));
    $l = strtoupper(substr(trim($last), 0, 1));
    return $f . $l;
}
?>
<?php include_once("inc/header.php"); ?>
<?php include_once("inc/sidebar.php"); ?>
<?php include_once("inc/main.php"); ?>

<style>
/* ── Top Bar & Structure ──────────────────────────────────── */
.pg-table-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:16px; flex-wrap:wrap; gap:10px; }
.pg-table-title  { font-size:15px; font-weight:600; color:#1e2130; margin:0; }
.pg-table-count  { font-size:12px; color:#9ca3af; margin:3px 0 0; }
.pg-search { padding:8px 14px; border:0.5px solid #e5e7eb; border-radius:8px; font-size:13px; width:220px; outline:none; font-family:'Inter',sans-serif; color:#1e2130; }
.pg-search:focus { border-color:#b8943f; box-shadow:0 0 0 3px rgba(184,148,63,.12); }

/* ── Table base ────────────────────────────────────────────── */
.pg-table { width:100%; border-collapse:collapse; font-size:13px; }
.pg-table th { padding:10px 14px; font-size:11px; font-weight:500; color:#9ca3af; text-transform:uppercase; letter-spacing:.05em; text-align:left; background:#f8f9fb; border-bottom:0.5px solid #e5e7eb; white-space:nowrap; }
.pg-table td { padding:11px 14px; color:#374151; border-bottom:0.5px solid #f0f0f0; vertical-align:middle; }
.pg-table tbody tr:last-child td { border-bottom:none; }
.pg-table tbody tr:hover td { background:#f8f9fb; }

/* ── Customer Specific ─────────────────────────────────────── */
.cust-name-col { display: flex; align-items: center; gap: 14px; }
.cust-avatar {
    width: 34px; height: 34px;
    background: #E6F1FB; color: #185FA5;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-weight: 700; font-size: 13px; flex-shrink: 0;
}
.cust-avatar.gray { background: #FAEEDA; color: #633806; }
.cust-name-text { font-weight: 600; color: #1e2130; }

/* Badges */
.order-badge {
    display: inline-block; padding: 3px 10px; border-radius: 20px;
    font-size: 11px; font-weight: 600; white-space: nowrap;
}
.order-badge.has-orders { background: #EAF3DE; color: #27500A; }
.order-badge.zero-orders { background: #F3F4F6; color: #6B7280; }

/* Action Button */
.btn-view {
    background: #1a1a2e; color: #fff;
    border: none; padding: 5px 13px;
    border-radius: 7px; font-size: 12px; font-weight: 500;
    cursor: pointer; text-decoration: none; font-family: 'Inter', sans-serif;
    transition: background 0.15s; white-space: nowrap; display: inline-block;
}
.btn-view:hover { background: #2d2d4e; color: #fff; }

/* Pagination */
.pg-pagination { display:flex; align-items:center; gap:6px; flex-wrap:wrap; margin-top:16px; padding-top:14px; border-top:0.5px solid #f0f0f0; }
.pg-page-link { display:inline-flex; align-items:center; justify-content:center; min-width:32px; height:32px; padding:0 10px; border-radius:8px; border:0.5px solid #e5e7eb; color:#374151; text-decoration:none; font-size:13px; font-weight:500; transition:all .15s; }
.pg-page-link:hover { background:#1a1a2e; color:#fff; border-color:#1a1a2e; }
.pg-page-link.active { background:#1a1a2e; color:#fff; border-color:#1a1a2e; }
.pg-page-link.nav-btn { font-size:11px; padding:0 12px; }
</style>

<div class="cust-page">
    
    <!-- Stat Cards -->
    <div class="wc-stats-grid">
        <div class="wc-stat-card">
            <div class="wc-stat-top">
                <div>
                    <div class="wc-stat-label">Total customers</div>
                    <div class="wc-stat-value"><?php echo number_format($total_customers); ?></div>
                </div>
                <div class="wc-stat-icon" style="background:#EAF3DE;">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="#3B6D11" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                </div>
            </div>
            <div class="wc-stat-change" style="color: #6b7280;">All time total</div>
        </div>

        <div class="wc-stat-card">
            <div class="wc-stat-top">
                <div>
                    <div class="wc-stat-label">New this month</div>
                    <div class="wc-stat-value"><?php echo number_format($new_this_month); ?></div>
                </div>
                <div class="wc-stat-icon" style="background:#E6F1FB;">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="#185FA5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
                    </svg>
                </div>
            </div>
            <div class="wc-stat-change">+<?php echo number_format($new_this_month); ?> this month</div>
        </div>

        <div class="wc-stat-card">
            <div class="wc-stat-top">
                <div>
                    <div class="wc-stat-label">With orders</div>
                    <div class="wc-stat-value"><?php echo number_format($with_orders); ?></div>
                </div>
                <div class="wc-stat-icon" style="background:#FAEEDA;">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="#854F0B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/>
                        <rect x="9" y="3" width="6" height="4" rx="2"/>
                        <line x1="9" y1="12" x2="15" y2="12"/><line x1="9" y1="16" x2="13" y2="16"/>
                    </svg>
                </div>
            </div>
            <div class="wc-stat-change" style="color: #6b7280;">Placed at least 1 order</div>
        </div>
    </div>

    <!-- Main Customer Table Card -->
    <div class="wc-card">
        <div class="pg-table-header">
            <div>
                <p class="pg-table-title">Customers</p>
                <p class="pg-table-count"><?php echo number_format($total_filtered); ?> total &middot; <?php echo $shown; ?> on this page</p>
            </div>
            <form method="GET">
                <input type="search" name="search" class="pg-search" placeholder="Search customers..." value="<?php echo htmlspecialchars($search, ENT_QUOTES, 'UTF-8'); ?>" autocomplete="off">
            </form>
        </div>

        <div class="wc-table-wrap">
            <table class="pg-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Mobile</th>
                        <th>Orders</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($customers_result && $customers_result->num_rows > 0): ?>
                        <?php 
                        $i = 0;
                        while ($row = $customers_result->fetch_assoc()): 
                            $orders = (int)$row['order_count'];
                            $badge_class = $orders > 0 ? 'has-orders' : 'zero-orders';
                            $badge_text = $orders === 1 ? '1 order' : $orders . ' orders';
                            $initials = getInitials($row['first_name'], $row['last_name']);
                            $avatar_class = ($i % 2 === 0) ? 'cust-avatar' : 'cust-avatar gray';
                            $i++;
                        ?>
                        <tr>
                            <td>
                                <div class="cust-name-col">
                                    <div class="<?php echo $avatar_class; ?>"><?php echo htmlspecialchars($initials, ENT_QUOTES, 'UTF-8'); ?></div>
                                    <span class="cust-name-text"><?php echo htmlspecialchars(trim($row['first_name'] . ' ' . $row['last_name']), ENT_QUOTES, 'UTF-8'); ?></span>
                                </div>
                            </td>
                            <td style="color:#6b7280;"><?php echo htmlspecialchars($row['email'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo htmlspecialchars($row['mobile'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td>
                                <span class="order-badge <?php echo $badge_class; ?>"><?php echo $badge_text; ?></span>
                            </td>
                            <td>
                                <a href="customer_detail.php?id=<?php echo (int)$row['user_id']; ?>" class="btn-view">View</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="5" style="text-align:center; padding: 40px; color: #9ca3af;">No customers found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
        <div class="pg-pagination">
            <?php 
            $q = $search ? "&search=" . urlencode($search) : "";
            if ($page > 1): 
            ?>
                <a href="?page=<?php echo $page - 1 . $q; ?>" class="pg-page-link nav-btn">&larr; Prev</a>
            <?php endif; ?>
            
            <?php for ($p = 1; $p <= $total_pages; $p++): ?>
                <a href="?page=<?php echo $p . $q; ?>" class="pg-page-link <?php echo $p === $page ? 'active' : ''; ?>"><?php echo $p; ?></a>
            <?php endfor; ?>

            <?php if ($page < $total_pages): ?>
                <a href="?page=<?php echo $page + 1 . $q; ?>" class="pg-page-link nav-btn">Next &rarr;</a>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php 
if (isset($conn)) $conn->close();
include_once("inc/footer.php"); 
?>
