<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['email'])) {
    // If not logged in, redirect to the login page
    header("Location: ../admin-login/index.php");
   
    exit();
}

// Specify the filename you want to open by default
$defaultFile = 'chart.php'; // This assumes that chart.php is the default file

// Redirect to the default file
header("Location: $defaultFile");
exit();
?>
<?php
include_once("inc/header.php")
?>
<?php
include_once("inc/sidebar.php")
?>
<?php
include_once("inc/main.php")
?>
<?php
include_once("inc/footer.php")
?>
