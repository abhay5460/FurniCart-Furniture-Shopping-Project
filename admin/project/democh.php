<?php

// Database connection (replace with your credentials)
$servername = "localhost:3307";
$username = "root";
$password = "";
$dbname = "project";

$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}

// Top-selling product
$sqlProduct = "SELECT p.product_id, p.product_name, SUM(p.product_quantity * p.product_price) AS total_sales
                FROM order_details AS od
                INNER JOIN orders AS o ON od.order_id = o.order_id
                INNER JOIN product AS p ON od.product_id = p.product_id
                GROUP BY p.product_id
                ORDER BY total_sales DESC
                LIMIT 1";

$resultProduct = mysqli_query($conn, $sqlProduct);

$topProductId = null;
$topProductName = "";
$topProductSales = 0;
if (mysqli_num_rows($resultProduct) > 0) {
  $rowProduct = mysqli_fetch_assoc($resultProduct);
  $topProductId = $rowProduct['product_id'];
  $topProductName = $rowProduct['product_name'];
  $topProductSales = $rowProduct['total_sales'];
}

mysqli_free_result($resultProduct);

// Top-selling category
$sqlCategory = "SELECT c.category_id, c.category_name, SUM(p.product_quantity * p.product_price) AS total_sales
                 FROM order_details AS od
                 INNER JOIN orders AS o ON od.order_id = o.order_id
                 INNER JOIN product AS p ON od.product_id = p.product_id
                 INNER JOIN category AS c ON p.category_id = c.category_id
                 GROUP BY c.category_id
                 ORDER BY total_sales DESC
                 LIMIT 1";

$resultCategory = mysqli_query($conn, $sqlCategory);

$topCategoryId = null;
$topCategoryName = "";
$topCategorySales = 0;
if (mysqli_num_rows($resultCategory) > 0) {
  $rowCategory = mysqli_fetch_assoc($resultCategory);
  $topCategoryId = $rowCategory['category_id'];
  $topCategoryName = $rowCategory['category_name'];
  $topCategorySales = $rowCategory['total_sales'];
}

mysqli_free_result($resultCategory);

mysqli_close($conn);

// Data for Chart.js
$productLabel = $topProductName; // Use actual product name
$categoryLabel = $topCategoryName; // Use actual category name
$productValue = $topProductSales;
$categoryValue = $topCategorySales;

?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Top Sales (Product & Category)</title>
  <script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
</head>

<body>
  <h2>Top Sales (Product & Category)</h2>
  <canvas id="topSalesChart" width="50" height="20"></canvas>

  <script>
    var ctx = document.getElementById('topSalesChart').getContext('2d');

    // Use PHP values or calculate dynamically if not loaded
    var productLabel = "Top Product";
    var categoryLabel = "Top Category";
    var productValue = 100; // Replace with actual data from PHP
    var categoryValue = 80;  // Replace with actual data from PHP

    var myChart = new Chart(ctx, {
      type: 'pie',
      data: {
        labels: [productLabel, categoryLabel],
        datasets: [{
          label: 'Top Sales',
          data: [productValue, categoryValue],
          backgroundColor: [
            'rgba(255, 99, 132, 0.2)', // Adjust red for product
            'rgba(54, 162, 235, 0.2)'  // Adjust blue for category
          ],
          borderColor: [
            'rgba(255, 99, 132, 1)',
            'rgba(54, 162, 235, 1)'
          ],
          borderWidth: 1
        }]
      },
      options: {
        // Add options for better visualization (optional)
        // responsive: true, // Maintain aspect ratio on resize
        // maintainAspectRatio: false // Allow for flexible sizing
      }
    });
  </script>
</body>
</html>
