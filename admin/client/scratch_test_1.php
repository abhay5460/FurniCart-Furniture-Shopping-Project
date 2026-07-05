<?php
session_start();
$_SESSION['user_id'] = 17; // Assuming user 17 for order 131, or 1 for order 1
$_GET['order_id'] = 1;
require __DIR__ . '/get_order_details.php';
