<?php
// Include your database connection file here
$conn=mysqli_connect("localhost:3307","root","","project"); 

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $orderId = $_POST['order_id'];
    $customerId = $_POST['customer_id'];
    $paymentId = $_POST['payment_id'];
    $paymentDate = $_POST['payment_date'];
    $paymentMode = $_POST['payment_mode'];

    // Insert into payment table
    $sql = "INSERT INTO payment (order_id, customer_id, payment_id, payment_date, payment_mode) VALUES ('$orderId', '$customerId', '$paymentId', '$paymentDate', '$paymentMode')";
    if (mysqli_query($conn, $sql)) {
        echo "Payment successfully recorded.";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
}

// Retrieve order details from database
$sql_orders = "SELECT * FROM orders";
$result_orders = mysqli_query($conn, $sql_orders);

// Retrieve customer details from database
$sql_customers = "SELECT * FROM customer";
$result_customers = mysqli_query($conn, $sql_customers);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Page</title>
</head>
<body>
    <h2>Make Payment</h2>
    <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>">
        <label for="order_id">Order ID:</label><br>
        <select name="order_id" id="order_id">
            <?php while($row_orders = mysqli_fetch_assoc($result_orders)) { ?>
                <option value="<?php echo $row_orders['order_id']; ?>"><?php echo $row_orders['order_id']; ?></option>
            <?php } ?>
        </select><br>
        <label for="customer_id">Customer ID:</label><br>
        <select name="customer_id" id="customer_id">
            <?php while($row_customers = mysqli_fetch_assoc($result_customers)) { ?>
                <option value="<?php echo $row_customers['customer_id']; ?>"><?php echo $row_customers['customer_id']; ?></option>
            <?php } ?>
        </select><br>
        <label for="payment_id">Payment ID:</label><br>
        <input type="text" name="payment_id" id="payment_id"><br>
        <label for="payment_date">Payment Date:</label><br>
        <input type="date" name="payment_date" id="payment_date"><br>
        <label for="payment_mode">Payment Mode:</label><br>
        <input type="text" name="payment_mode" id="payment_mode"><br><br>
        <input type="submit" value="Submit">
    </form>
</body>
</html>
