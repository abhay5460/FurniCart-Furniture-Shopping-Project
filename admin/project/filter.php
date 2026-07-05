<?php
// Database connection details
$servername = "localhost:3307";
$username = "root";
$password = "";
$database = "project";

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch data from the 'product' table based on the submitted filter criteria
$minPrice = isset($_GET['min-price']) ? $_GET['min-price'] : '';
$maxPrice = isset($_GET['max-price']) ? $_GET['max-price'] : '';
$filter_sql = "";
if ($minPrice !== '' && $maxPrice !== '') {
    // Construct SQL query with price range filtering
    $filter_sql = " WHERE product_price BETWEEN $minPrice AND $maxPrice";
}
$filtered_query = "SELECT * FROM product $filter_sql";
$filtered_result = $conn->query($filtered_query);

// Generate HTML for filtered products
if ($filtered_result) {
    if ($filtered_result->num_rows > 0) {
        while ($row = $filtered_result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['product_id'] . "</td>";
            echo "<td>" . $row['product_name'] . "</td>";
            echo "<td>" . $row['product_size'] . "</td>";
            echo "<td>" . $row['product_quantity'] . "</td>";
            echo "<td>" . $row['product_price'] . "</td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='5'>No products found.</td></tr>";
    }
} else {
    echo "<tr><td colspan='5'>Error: " . $conn->error . "</td></tr>";
}

// Close connection
$conn->close();
?>
