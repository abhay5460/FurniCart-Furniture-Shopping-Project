<?php
// Storefront layout & styles: header.php + assets/css/site-editorial.css (this file only redirects to cart).
session_start();

// Include database connection (ensure proper security in `db_connection.php`)
include_once("db_connection.php");
// Validate and sanitize product ID
if (!isset($_GET['id']) || !filter_var($_GET['id'], FILTER_VALIDATE_INT)) {
    header("Location: index.php"); // Redirect to home page if ID is missing or invalid
    exit();
}
$product_id = intval($_GET['id']);
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
$selected_color = isset($_GET['color']) ? trim((string)$_GET['color']) : '';
$selected_size = isset($_GET['size']) ? trim((string)$_GET['size']) : '';
$customization_id = isset($_GET['customization_id']) ? (int)$_GET['customization_id'] : 0;
$custom_price = isset($_GET['custom_price']) ? (float)$_GET['custom_price'] : 0.0;

// Fetch product details with error handling
try {
    $stmt = $conn->prepare("SELECT * FROM product JOIN product_image ON product.product_id = product_image.product_id WHERE product.product_id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$product) {
        throw new Exception("Product not found.");
    }
    $available_qty = isset($product['product_quantity']) ? (int)$product['product_quantity'] : 0;
    if ($available_qty <= 0) {
        header("Location: product_details.php?id=$product_id&error=" . urlencode("Product is out of stock"));
        exit();
    }
} catch (Exception $e) {
    header("Location: index.php?error=" . urlencode($e->getMessage())); // Redirect with error message
    exit();
}

// Check if cart is set in session and handle potential security issues
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
} else {
    // Implement necessary sanitization and validation on existing cart items (e.g., input filtering)
}

// Check if product is already in cart and handle quantity/database updates securely
$index = false;
if ($customization_id > 0) {
    foreach ($_SESSION['cart'] as $i => $row) {
        if ((int)($row['product_id'] ?? 0) === $product_id && (int)($row['customization_id'] ?? 0) === $customization_id) {
            $index = $i;
            break;
        }
    }
} else {
    $index = array_search($product_id, array_column($_SESSION['cart'], 'product_id'));
}

if ($index !== false) {
    // Securely update quantity in cart array and database
    $_SESSION['cart'][$index]['quantity']++;
    if ($custom_price > 0) {
        $_SESSION['cart'][$index]['custom_price'] = $custom_price;
        $_SESSION['cart'][$index]['product_price'] = $custom_price;
    }
    if ($selected_color !== '') {
        $_SESSION['cart'][$index]['customization_color'] = $selected_color;
    }
    if ($selected_size !== '') {
        $_SESSION['cart'][$index]['customization_size'] = $selected_size;
    }
    if ($customization_id > 0) {
        $_SESSION['cart'][$index]['customization_id'] = $customization_id;
    }

    try {
        $stmt = $conn->prepare("UPDATE cart SET quantity = quantity + 1 WHERE product_id = ? AND user_id = ?");
        $stmt->execute([$product_id, $user_id]);
    } catch (Exception $e) {
        // Handle update error gracefully, log, and provide informative feedback
    }
} else {
    // Securely add product to cart array and database
    // Include selected color and size in the cart item
    $_SESSION['cart'][] = [
        'product_id' => $product_id,
        'quantity' => 1,
        'product_name' => htmlspecialchars($product['product_name']), // Sanitize product name
        'product_price' => $custom_price > 0 ? $custom_price : $product['product_price'],
        'product_img' => $product['product_img'], // Add product image to the cart
        'custom_price' => $custom_price > 0 ? $custom_price : null,
        'customization_id' => $customization_id > 0 ? $customization_id : null,
        'customization_color' => $selected_color,
        'customization_size' => $selected_size,
      
    ];

    try {
        $stmt = $conn->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, 1)");
        $stmt->execute([$user_id, $product_id]);
    } catch (Exception $e) {
        // Handle insert error gracefully, log, and provide informative feedback
    }
}

// Redirect to cart or product page with informative message
header("Location: cart.php?id=$product_id&success=" . urlencode("Product added to cart."));
exit();
?>
