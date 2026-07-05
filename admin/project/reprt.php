<?php
include_once("inc/header.php");
include_once("inc/sidebar.php");
include_once("inc/main.php");
?>
<?php
// session_start(); // Start session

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

// Fetch unique gender values from the 'customer' table
// $gender_query = "SELECT DISTINCT customer_gender FROM customer";
// $gender_result = $conn->query($gender_query);

// Set default filter values if not set in session
if (!isset($_SESSION['customer_filter'])) {
  $_SESSION['customer_filter'] = 'all';
}

// Set default price filter values if not set in session
if (!isset($_SESSION['min_price'])) {
  $_SESSION['min_price'] = '';
}

if (!isset($_SESSION['max_price'])) {
  $_SESSION['max_price'] = '';
}

// Handle product filter form submission
if (isset($_GET['filter-btn'])) {
  $_SESSION['min_price'] = isset($_GET['min-price']) ? $_GET['min-price'] : '';
  $_SESSION['max_price'] = isset($_GET['max-price']) ? $_GET['max-price'] : '';
}

// Handle customer gender filter
if (isset($_GET['gender'])) {
  $_SESSION['customer_filter'] = $_GET['gender'];
}

// Fetch data from the 'customer' table based on the gender filter
$filter = isset($_GET['gender']) ? $_GET['gender'] : $_SESSION['customer_filter'];
$customer_query = "SELECT * FROM customer";
if ($filter !== 'all' && !empty($filter)) {
  if ($filter === 'Male' || $filter === 'Female') {
    // Sanitize input to prevent SQL injection
    $filter = $conn->real_escape_string($filter);
    $customer_query .= " WHERE customer_gender = '$filter'";
  } else {
    $customer_query .= " WHERE customer_gender IN ('Male', 'Female')";
  }
}
$customer_result = $conn->query($customer_query);

// Fetch data from the 'product' table based on the price filter
$minPrice = isset($_GET['min-price']) ? $_GET['min-price'] : $_SESSION['min_price'];
$maxPrice = isset($_GET['max-price']) ? $_GET['max-price'] : $_SESSION['max_price'];
$filter_sql = "";
if ($minPrice !== '' && $maxPrice !== '') {
  // Construct SQL query with price range filtering
  $filter_sql = " WHERE product_price BETWEEN $minPrice AND $maxPrice";
}
$filtered_query = "SELECT * FROM product $filter_sql";
$filtered_result = $conn->query($filtered_query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Combined Page</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="//cdn.datatables.net/1.10.25/css/jquery.dataTables.min.css">
  <style>
    body {
      font-family: sans-serif;
      color: #333;
      padding: 20px;
    }

    .card {
      background-color: #fff;
      border-radius: 5px;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    .card-body {
      padding: 20px;
    }

    .card-title {
      font-size: 25px;
      font-weight: bold;
    }

    .gender {
      margin-bottom: 15px;
    }

    a {
      padding-left: 10px;
    }
  </style>
</head>

<body>
  <div class="main-panel">
    <div class="row">
      <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
          <div class="card-body">
            <h2 class="card-title">Customer Details</h2>
        
            <br><br>
            <div class="table1">
              <table class="table" id="customerTable">
                <thead>
                  <tr>
                    <th>Customer Name</th>
                    <th>Email</th>
                    <th>Mobile No</th>
                    <th>Address</th>
                    <!-- <th>Password</th> -->
                    <th>pincode</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  // Fetch data from the 'customer' table based on the gender filter
                  if ($customer_result->num_rows > 0) {
                    while ($row = $customer_result->fetch_assoc()) {
                      echo "<tr>";
                      echo "<td>" . $row['customer_name'] . "</td>";
                      echo "<td>" . $row['customer_email'] . "</td>";
                      echo "<td>" . $row['customer_mobileno'] . "</td>";
                      echo "<td>" . $row['customer_address'] . "</td>";
                      // echo "<td>" . $row['customer_password'] . "</td>";
                      // echo "<td>" . $row['customer_gender'] . "</td>";
                      echo "<td>" . $row['pincode'] . "</td>";
                      echo "</tr>";
                    }
                  }
                  ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="row">
      <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
          <div class="card-body">
            <h2 class="card-title">Product Details</h2>
            <div class="col-lg-12">
              <form method="GET" action="">
                <label for="min-price">Min Price:</label>
                <input type="number" id="min-price" name="min-price" min="0" value="<?php echo isset($_GET['min-price']) ? $_GET['min-price'] : ''; ?>">
                <label for="max-price">Max Price:</label>
                <input type="number" id="max-price" name="max-price" min="0" value="<?php echo isset($_GET['max-price']) ? $_GET['max-price'] : ''; ?>">
                <button type="submit" name="filter-btn">Apply Filter</button>
              </form>
            </div>
            <br><br>
            <div class="table1">
              <table class="table" id="productTable">
                <thead>
                  <tr>
                    <th>Product ID</th>
                    <th>Product Name</th>
                    <th>Size</th>
                    <th>Quantity</th>
                    <th>Price</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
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
                  ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="//cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script>
  <script>
    var table1 = $('#customerTable').DataTable();
    var table2 = $('#productTable').DataTable();

    function filterGender(gender) {
      window.location.href = "?gender=" + gender;
    }
  </script>
</body>
</html>

<?php
// Close connection
$conn->close();
?>
<?php
include_once("inc/footer.php");
?>