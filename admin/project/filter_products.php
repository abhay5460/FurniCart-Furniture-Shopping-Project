<?php
session_start();
include_once("db.php"); // Include database connection

// Fetch data from the 'product' table based on the price filter
$minPrice = $_GET['minPrice'];
$maxPrice = $_GET['maxPrice'];
$filter_sql = "";
if ($minPrice !== '' && $maxPrice !== '') {
  $filter_sql = " WHERE product_price BETWEEN $minPrice AND $maxPrice";
}
$filtered_query = "SELECT * FROM product $filter_sql";
$filtered_result = $conn->query($filtered_query);

// Generate HTML table rows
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
?>
