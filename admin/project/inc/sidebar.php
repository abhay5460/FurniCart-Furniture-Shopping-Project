<?php
if (session_status() === PHP_SESSION_NONE) session_start();

$admin_display_name = isset($_SESSION['admin_name']) ? trim((string) $_SESSION['admin_name']) : '';
if ($admin_display_name === '') {
    $admin_display_name = isset($_SESSION['admin_email']) ? trim((string) $_SESSION['admin_email']) : 'Admin';
}
$admin_email_display = isset($_SESSION['admin_email']) ? trim((string) $_SESSION['admin_email']) : '';

$wc_nav = basename($_SERVER['SCRIPT_NAME'] ?? '');
$wc_is_active = function(array $files) use ($wc_nav): string {
    return in_array($wc_nav, $files, true) ? ' active' : '';
};

// Build initials for avatar
$parts = preg_split('/\s+/', $admin_display_name);
$initials = strtoupper(
    (isset($parts[0]) ? substr($parts[0], 0, 1) : 'A') .
    (isset($parts[1]) ? substr($parts[1], 0, 1) : 'D')
);

// Current page title for topbar
$page_titles = [
    'chart.php'           => 'Dashboard',
    'index.php'           => 'Dashboard',
    'product.php'         => 'Products',
    'view_order.php'      => 'Orders',
    'feedbackviewpage.php'=> 'Feedback',
    'category.php'        => 'Categories',
    'viewpayment.php'     => 'Payments',
    'report.php'          => 'Reports',
    'report1.php'         => 'Reports',
    'report2.php'         => 'Reports',
    'report3.php'         => 'Reports',
    'reprt.php'           => 'Reports',
    'customers.php'       => 'Customers',
    'registration.php'    => 'Customers',
];
$topbar_title = $page_titles[$wc_nav] ?? 'Dashboard';
?>
<body class="wc-new-shell">
<div class="wc-shell">

  <!-- ── SIDEBAR ──────────────────────────────────────────── -->
  <aside class="wc-sidebar">

    <!-- Logo -->
    <div class="wc-sidebar-logo">
      <span class="brand-name">FurniCart</span>
      <span class="brand-sub">Admin Module</span>
    </div>

    <!-- Navigation -->
    <nav class="wc-sidebar-nav">

      <!-- MAIN section -->
      <div class="wc-nav-section">
        <span class="wc-nav-section-label">Main</span>

        <a href="chart.php" class="wc-nav-item<?php echo $wc_is_active(['chart.php','index.php']); ?>">
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/>
            <rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>
          </svg>
          Dashboard
        </a>

        <a href="product.php" class="wc-nav-item<?php echo $wc_is_active(['product.php','edit_product.php','ins_product.php']); ?>">
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
          </svg>
          Products
        </a>

        <a href="view_order.php" class="wc-nav-item<?php echo $wc_is_active(['view_order.php']); ?>">
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/>
            <rect x="9" y="3" width="6" height="4" rx="2"/><line x1="9" y1="12" x2="15" y2="12"/><line x1="9" y1="16" x2="13" y2="16"/>
          </svg>
          Orders
        </a>

        <a href="customers.php" class="wc-nav-item<?php echo $wc_is_active(['customers.php', 'registration.php']); ?>">
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>
            <path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
          </svg>
          Customers
        </a>
      </div>

      <!-- MANAGE section -->
      <div class="wc-nav-section">
        <span class="wc-nav-section-label">Manage</span>

        <a href="category.php" class="wc-nav-item<?php echo $wc_is_active(['category.php','edit_category.php','ins_category.php']); ?>">
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/>
            <line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/>
          </svg>
          Category
        </a>

        <a href="feedbackviewpage.php" class="wc-nav-item<?php echo $wc_is_active(['feedbackviewpage.php']); ?>">
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
          </svg>
          Feedback
        </a>

        <a href="viewpayment.php" class="wc-nav-item<?php echo $wc_is_active(['viewpayment.php']); ?>">
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/>
          </svg>
          Payments
        </a>

        <a href="report.php" class="wc-nav-item<?php echo $wc_is_active(['report.php','report1.php','report2.php','report3.php','reprt.php']); ?>">
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/>
            <line x1="6" y1="20" x2="6" y2="14"/><line x1="2" y1="20" x2="22" y2="20"/>
          </svg>
          Reports
        </a>
      </div>

    </nav>
  </aside>
  <!-- ── END SIDEBAR ────────────────────────────────────────── -->

  <!-- ── MAIN ──────────────────────────────────────────────── -->
  <div class="wc-main">

    <!-- Top Bar -->
    <header class="wc-topbar">
      <span class="wc-topbar-title"><?php echo htmlspecialchars($topbar_title, ENT_QUOTES, 'UTF-8'); ?></span>
      <div class="wc-topbar-right">
        <!-- Bell -->
     
        <!-- Avatar with logout dropdown -->
        <div style="position:relative;" id="wc-avatar-wrap">
          <div class="wc-avatar" id="wc-avatar-btn"><?php echo htmlspecialchars($initials, ENT_QUOTES, 'UTF-8'); ?></div>
          <div id="wc-avatar-dropdown" style="display:none;position:absolute;right:0;top:42px;background:#fff;border:1px solid #e5e7eb;border-radius:8px;min-width:160px;box-shadow:0 8px 24px rgba(0,0,0,0.1);z-index:200;overflow:hidden;">
            <div style="padding:12px 14px;border-bottom:1px solid #f3f4f6;">
              <div style="font-size:13px;font-weight:600;color:#1e2130;"><?php echo htmlspecialchars($admin_display_name, ENT_QUOTES, 'UTF-8'); ?></div>
              <div style="font-size:11px;color:#9ca3af;margin-top:2px;"><?php echo htmlspecialchars($admin_email_display, ENT_QUOTES, 'UTF-8'); ?></div>
            </div>
            <a href="../admin-login/index.php?logout=1" style="display:flex;align-items:center;gap:8px;padding:11px 14px;font-size:13px;color:#ef4444;text-decoration:none;font-weight:500;">
              <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                <polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/>
              </svg>
              Sign out
            </a>
          </div>
        </div>
      </div>
    </header>
    <!-- End Top Bar -->

    <!-- Content -->
    <div class="wc-content">
