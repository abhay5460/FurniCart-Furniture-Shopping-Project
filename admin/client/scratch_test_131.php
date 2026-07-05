<?php
session_start();
$_SESSION['user_id'] = 17;
$_GET['order_id'] = 131;
require __DIR__ . '/get_order_details.php';
