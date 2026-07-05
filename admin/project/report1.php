<?php
if (session_status() === PHP_SESSION_NONE) session_start();
// Redirect to the unified report page with correct tab
header("Location: report.php?tab=products");
exit();