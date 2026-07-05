<?php
session_start();

// Require login before adding to wishlist
if (empty($_SESSION['user_id'])) {
    header("Location: login/login-user.php");
    exit;
}

$user_id = (int) $_SESSION['user_id'];

if (isset($_GET['id'])) {
    $product_id = (int) $_GET['id'];

    $conn = mysqli_connect("localhost:3307", "root", "", "project");
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    // Only insert if this user hasn't already liked this product
    $check = mysqli_query($conn, "SELECT like_id FROM liked_pro WHERE user_id = $user_id AND product_id = $product_id LIMIT 1");
    if ($check && mysqli_num_rows($check) === 0) {
        $sql = "INSERT INTO liked_pro (user_id, product_id) VALUES ($user_id, $product_id)";
        mysqli_query($conn, $sql);
    }

    mysqli_close($conn);
    header("Location: favorites.php");
    exit;
} else {
    echo "Product ID not provided.";
}
?>
