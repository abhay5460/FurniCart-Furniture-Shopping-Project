<?php
session_start();

// Include database connection
include_once("db_connection.php");
$cn = mysqli_connect("localhost:3307", "root", "", "project") or die(mysqli_error($cn));
if (isset($_SESSION['cart'])) {
    if (isset($_POST['placeorderbtn'])) {
        $email = $_POST['email'];
        $fname = $_POST['fname'];
        $pn =  $_POST['pn'];
        $pin = $_POST['pin'];
        $address = $_POST['address'];
        $total = $_POST['gtotal'];


        if ($fname == "" || $email == "" || $pn == "" || $pin == "" || $address == "") {
            $_SESSION['message'] = "all fields are mendatory";
            header('Location:checkout.php');
            exit();
        }

        $query = "insert into customer(customer_name,customer_email,customer_mobileno,customer_address,pincode) values('$fname','$email',$pn,'$address',$pin)";
        $result = mysqli_query($cn, $query);

        $query1 = "select max(customer_id)as cid from customer";
        $result1 = mysqli_query($cn, $query1);
        $row = mysqli_fetch_assoc($result1);
        $cid = $row['cid'];

        $query = "insert into orders(customer_id,order_date,order_price) values($cid,CURDATE(),$total)";
        $result = mysqli_query($cn, $query);

        $order_id = mysqli_insert_id($cn);

        // Insert initial tracking record
        $query_tracking = "INSERT INTO order_tracking (order_id, customer_id, status, status_message,updated_at) VALUES (LAST_INSERT_ID(), $cid, 'Placed', 'Order placed successfully',NOW())";

        $result_tracking = mysqli_query($cn, $query_tracking);

        if (!$result_tracking) {
            die("Tracking Insert Error: " . mysqli_error($cn));
        }

        $query_payment = "INSERT INTO payment (order_id, customer_id, payment_date, payment_mode) VALUES (LAST_INSERT_ID(), $cid, NOW(), 'cash on delivery')";
        $result_payment = mysqli_query($cn, $query_payment);

        for ($i = 0; $i < count($_POST['product_quantity']); $i++) {
            $quantity = $_POST['product_quantity'][$i];
            $price = $_POST['product_price'][$i];
            $product_id = $_POST['product_id'][$i];

            $query = "insert into order_details(product_id,order_id,product_quantity) values($product_id,LAST_INSERT_ID(),$quantity)";
            $result = mysqli_query($cn, $query);
        }
    }
} else {
    header("Location:index.php");
}

?>
<?php include_once("header.php") ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>order confirm</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    <script src="jquery-3.3.1.min.js"></script>

</head>

<body>
    <form action="<?php echo PAYPAL_URL; ?>" method="POST">
        <div class="container">
            <div class="row justify-content-center mt-5">
                <div class="col-md-6">
                    <div class="alert alert-success" role="alert">
                        <h4 class="alert-heading">Your Order is confirmed!</h4>

                        <p>Thank you for your order. Your payment will be processed when your order is delivered.</p>
                        <p class="mb-0">Your order will be processed and delivered shortly.</p>
                    </div>
                </div>
            </div>
        </div>
        <input type="button" value="submit">
        <input type="button" value="submit">
    </form>
    <script type="text/javascript">
        jQuery(document).ready(function() {
            jQuery("#paypal_form").submit(function() {
                setData(jQuery("#amount").val(), jQuery("#item").val());
            });

            function setData(amount, item) {
                var xhttp = new XMLHttpRequest();
                xhttp.onreadystatechange = function() {

                };
                xhttp.open("GET", "insertData.php?amount=" + amount + "&item=" + item, true);
                xhttp.send();
            }
        });
    </script>

</html>
<?php include_once("footer.php") ?>