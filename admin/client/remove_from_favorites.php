<?php
session_start();

// Require login
if (empty($_SESSION['user_id'])) {
    header("Location: login/login-user.php");
    exit;
}

$user_id = (int) $_SESSION['user_id'];
$cn = mysqli_connect("localhost:3307", "root", "", "project") or die(mysqli_error($cn));

if (isset($_GET['id'])) {
    $product_id = (int) $_GET['id'];

    // Delete ONLY this user's wishlist entry for this product
    $sql = "DELETE FROM liked_pro WHERE user_id = $user_id AND product_id = $product_id";
    $result = mysqli_query($cn, $sql);

    if ($result) {
        header("Location: favorites.php");
        exit();
    } else {
        echo "Failed to remove item from favorites.";
    }
} else {
    echo "Product ID not specified.";
}
?>
