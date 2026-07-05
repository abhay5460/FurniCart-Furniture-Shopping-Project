<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monthly Payment Statistics</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
    <style>
        #payment-chart-container {
            width: 800px;
            height: 400px;
            margin: 0 auto;
        }
    </style>
</head>
<body>
    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h3 class="card-title float-left">Monthly Payment Statistics</h3>
                    <div id="payment-chart-container">
                        <canvas id="paymentChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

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

    // Prepare data for chart
    $months = array(
        "Jan", "Feb", "Mar", "Apr", "May", "Jun",
        "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"
    );
    $monthlyPayments = array_fill(0, 12, 0); // Initialize with zeros

    // Fetch monthly payments
    $sql = "SELECT MONTH(payment_date) AS month, COUNT(*) AS payment_count
            FROM payment
            GROUP BY MONTH(payment_date)";

    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $monthIndex = $row['month'] - 1; // Adjust index for array (0-based)
            $monthlyPayments[$monthIndex] = $row['payment_count'];
        }
    }

    mysqli_close($conn);
    ?>

    <script>
        var months = <?php echo json_encode($months); ?>;
        var paymentData = <?php echo json_encode($monthlyPayments); ?>;

        var paymentCtx = document.getElementById('paymentChart').getContext('2d');
        var paymentChart = new Chart(paymentCtx, {
            type: 'bar',
            data: {
                labels: months,
                datasets: [{
                    label: 'Number of Payments',
                    data: paymentData,
                    backgroundColor: 'rgba(54, 162, 235, 0.2)', // Adjust color as desired
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
</body>
</html>
