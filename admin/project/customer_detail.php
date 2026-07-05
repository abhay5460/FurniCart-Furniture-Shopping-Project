<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['admin_email']) && !isset($_SESSION['email'])) {
    header("Location: ../admin-login/index.php");
    exit();
}

$user_id = (int)($_GET['id'] ?? 0);
if ($user_id <= 0) {
    header("Location: customers.php");
    exit();
}

$conn = new mysqli('localhost:3307', 'root', '', 'project');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch customer details
$stmt = $conn->prepare("SELECT user_id, first_name, last_name, email, mobile, created_at FROM users WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$customer = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$customer) {
    header("Location: customers.php");
    exit();
}

$full_name = trim($customer['first_name'] . ' ' . $customer['last_name']);
$initials = strtoupper(substr(trim($customer['first_name']), 0, 1) . substr(trim($customer['last_name']), 0, 1));

// Fetch customer's orders
// $sql = "
//     SELECT 
//         o.order_id,
//         o.order_date,
//         o.order_price,
//         p.product_name,
//         ot.status AS current_status
//     FROM orders o
//     INNER JOIN order_details od ON o.order_id = od.order_id 
//     INNER JOIN order_tracking ot ON o.order_id = ot.order_id
//     INNER JOIN product p ON od.product_id = p.product_id
//     WHERE o.customer_id = ?
//     ORDER BY o.order_id DESC
// ";
// $sql = "
//     SELECT
//         o.order_id,
//         o.order_date,
//         o.order_price,
//         p.product_name,

//         (
//             SELECT status
//             FROM order_tracking t
//             WHERE t.order_id = o.order_id
//             ORDER BY t.updated_at DESC
//             LIMIT 1
//         ) AS current_status

//     FROM orders o

//     INNER JOIN order_details od
//         ON o.order_id = od.order_id

//     INNER JOIN product p
//         ON od.product_id = p.product_id

//     WHERE o.customer_id = ?

//     GROUP BY o.order_id

//     ORDER BY o.order_id DESC
// ";
$sql = "
    SELECT
        o.order_id,
        o.order_date,
        o.order_price,

        GROUP_CONCAT(
            p.product_name
            ORDER BY p.product_name
            SEPARATOR ', '
        ) AS product_names,

        (
            SELECT status
            FROM order_tracking t
            WHERE t.order_id = o.order_id
            ORDER BY t.updated_at DESC
            LIMIT 1
        ) AS current_status

    FROM orders o

    INNER JOIN order_details od
        ON o.order_id = od.order_id

    INNER JOIN product p
        ON od.product_id = p.product_id

    WHERE o.customer_id = ?

    GROUP BY
        o.order_id,
        o.order_date,
        o.order_price

    ORDER BY o.order_id DESC
";
$stmt2 = $conn->prepare($sql);
$stmt2->bind_param("i", $user_id);
$stmt2->execute();
$orders_result = $stmt2->get_result();
$total_orders = $orders_result->num_rows;
$stmt2->close();
?>
<?php include_once("inc/header.php"); ?>
<?php include_once("inc/sidebar.php"); ?>
<?php include_once("inc/main.php"); ?>

<style>
.cust-detail-page { padding-bottom: 40px; }

.back-link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: #6b7280;
    font-size: 13px;
    text-decoration: none;
    margin-bottom: 20px;
}
.back-link:hover { color: #1e2130; }

/* Profile Header */
.profile-header {
    display: flex;
    align-items: center;
    gap: 20px;
    padding-bottom: 20px;
    border-bottom: 1px solid #f3f4f6;
    margin-bottom: 20px;
}
.profile-avatar {
    width: 64px;
    height: 64px;
    background: #E6F1FB;
    color: #185FA5;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 24px;
    flex-shrink: 0;
}
.profile-info h2 {
    font-size: 20px;
    font-weight: 600;
    margin: 0 0 4px;
    color: #1e2130;
}
.profile-info p {
    font-size: 13px;
    color: #6b7280;
    margin: 0;
}

/* Detail Grid */
.detail-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
}
.detail-item {
    display: flex;
    flex-direction: column;
    gap: 6px;
}
.detail-label {
    font-size: 11px;
    color: #9ca3af;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-weight: 600;
}
.detail-value {
    font-size: 14px;
    color: #374151;
    font-weight: 500;
}

/* Orders Table */
.cust-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}
.cust-header h3 {
    font-size: 16px;
    font-weight: 600;
    color: #1e2130;
    margin: 0;
}

.cust-table-wrap { overflow-x: auto; }
.cust-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
}
.cust-table th {
    text-align: left;
    padding: 10px 14px;
    font-size: 11px;
    font-weight: 500;
    color: #9ca3af;
    text-transform: uppercase;
    letter-spacing: .05em;
    background: #f8f9fb;
    border-bottom: 0.5px solid #e5e7eb;
}
.cust-table td {
    padding: 11px 14px;
    color: #374151;
    border-bottom: 0.5px solid #f0f0f0;
    vertical-align: middle;
}
.cust-table tbody tr:last-child td { border-bottom: none; }
.cust-table tbody tr:hover td { background: #f8f9fb; }

/* Status Pill */
.status-pill {
    display: inline-block;
    padding: 3px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
    white-space: nowrap;
}
.spl-Placed    { background:#E6F1FB; color:#185FA5; }
.spl-Confirmed { background:#EEEDFE; color:#534AB7; }
.spl-Packed    { background:#FAEEDA; color:#633806; }
.spl-Shipped   { background:#E1F5EE; color:#0F6E56; }
.spl-Delivered { background:#EAF3DE; color:#27500A; }
.spl-Cancelled { background:#FCEBEB; color:#791F1F; }
.spl-Pending   { background:#F3F4F6; color:#6B7280; }
</style>

<div class="cust-detail-page">
    
    <a href="customers.php" class="back-link">&larr; Back to Customers</a>

    <!-- Customer Details Card -->
    <div class="wc-card" style="margin-bottom: 24px;">
        <div class="profile-header">
            <div class="profile-avatar"><?php echo htmlspecialchars($initials, ENT_QUOTES, 'UTF-8'); ?></div>
            <div class="profile-info">
                <h2><?php echo htmlspecialchars($full_name, ENT_QUOTES, 'UTF-8'); ?></h2>
                <p>Customer ID: #<?php echo $user_id; ?></p>
            </div>
        </div>
        <div class="detail-grid">
            <div class="detail-item">
                <span class="detail-label">Email Address</span>
                <span class="detail-value"><?php echo htmlspecialchars($customer['email'], ENT_QUOTES, 'UTF-8'); ?></span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Mobile Number</span>
                <span class="detail-value"><?php echo htmlspecialchars($customer['mobile'], ENT_QUOTES, 'UTF-8'); ?></span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Registered Since</span>
                <span class="detail-value">
                    <?php 
                    echo !empty($customer['created_at']) 
                        ? date('M j, Y', strtotime($customer['created_at'])) 
                        : 'Unknown'; 
                    ?>
                </span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Total Orders</span>
                <span class="detail-value"><?php echo $total_orders; ?></span>
            </div>
        </div>
    </div>

    <!-- Order History Card -->
    <div class="wc-card">
        <div class="cust-header">
            <h3>Order History</h3>
        </div>
        
        <div class="cust-table-wrap">
            <table class="cust-table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Product</th>
                        <th>Date</th>
                        <th>Amount</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($orders_result && $orders_result->num_rows > 0): ?>
                        <?php 
                        while ($order = $orders_result->fetch_assoc()): 
                            $status = $order['current_status'] ?: 'Pending';
                            $pill_class = 'spl-' . $status;
                        ?>
                        <tr>
                            <td style="color: #9ca3af; font-weight: 500;">#<?php echo (int)$order['order_id']; ?></td>
                            <td style="font-weight: 500; color: #1e2130;"><?php echo htmlspecialchars($order['product_names'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td style="color: #6b7280;"><?php echo date('M j, Y', strtotime($order['order_date'])); ?></td>
                            <td style="font-weight: 600; color: #1e2130;">₹<?php echo number_format((float)$order['order_price']); ?></td>
                            <td>
                                <span class="status-pill <?php echo htmlspecialchars($pill_class, ENT_QUOTES, 'UTF-8'); ?>">
                                    <?php echo htmlspecialchars($status, ENT_QUOTES, 'UTF-8'); ?>
                                </span>
                            </td>
                        
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="6" style="text-align:center; padding: 40px; color: #9ca3af;">This customer hasn't placed any orders yet.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<?php 
if (isset($conn)) $conn->close();
include_once("inc/footer.php"); 
?>
