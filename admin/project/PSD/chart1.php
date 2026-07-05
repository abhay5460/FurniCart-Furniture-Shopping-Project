<html>
<?php
include_once("inc/header.php")
?>
<?php
include_once("inc/sidebar.php")
?>
<?php
include_once("inc/main.php")
?>
<div class="row">
              <div class="col-md-4 stretch-card grid-margin">
                <div class="card bg-gradient-danger card-img-holder text-white">
                  <div class="card-body">
                    <img src="assets/images/dashboard/circle.svg" class="card-img-absolute" alt="circle-image" />
                    <h4 class="font-weight-normal mb-3">TotalProduct<i class="mdi mdi-chart-line mdi-24px float-right"></i>
                     <?php
                    $conn = new mysqli('localhost', 'root', '', 'project');

                    // Check connection
                    if ($conn->connect_error) {
                        die("Connection failed: " . $conn->connect_error);
                    }

                    // SQL query to count the number of records in the 'product' table
                    $sql = "SELECT COUNT(*) AS count FROM product";

                    // Execute the query
                    $result = $conn->query($sql);

                    // Check if the query executed successfully
                    if ($result) {
                        // Fetch the result
                        $row = $result->fetch_assoc();

                        // Display the count inside an <h4> tag
                        echo "<h2 mb-5>" . $row['count'] . "</h2>";

                        // Free result set
                        $result->free();
                    } else {
                        // If the query fails, display an error message
                        echo "Error: " . $sql . "<br>" . $conn->error;
                    }

                    // Close the database connection
                    $conn->close();
                ?>
                    </h4>
                    <!-- <h6 class="card-text">Increased by 60%</h6> -->
                  </div>
                </div>
              </div>
              <div class="col-md-4 stretch-card grid-margin">
                <div class="card bg-gradient-info card-img-holder text-white">
                  <div class="card-body">
                    <img src="assets/images/dashboard/circle.svg" class="card-img-absolute" alt="circle-image" />
                    <h4 class="font-weight-normal mb-3">TotalUser<i class="mdi mdi-bookmark-outline mdi-24px float-right"></i>
                    </h4>
                    <?php 
                        
                         $conn = new mysqli('localhost', 'root', '', 'project');
     
                         // Check connection
                         if ($conn->connect_error) {
                             die("Connection failed: " . $conn->connect_error);
                         }
     
                         // SQL query to count the number of records in the 'product' table
                         $sql = "SELECT COUNT(*) AS count FROM users";
                         $result = $conn->query($sql);

                         // Check if the query executed successfully
                         if ($result) {
                             // Fetch the result
                             $row = $result->fetch_assoc();
     
                             // Display the count inside an <h4> tag
                             echo "<h2 mb-5>" . $row['count'] . "</h2>";
     
                             // Free result set
                             $result->free();
                         }
                         $conn->close();
                    ?>
                    <!-- <h2 class="mb-5">45,6334</h2> -->
                    <h6 class="card-text">Decreased by 10%</h6>
                  </div>
                </div>
              </div>
              <div class="col-md-4 stretch-card grid-margin">
                <div class="card bg-gradient-success card-img-holder text-white">
                  <div class="card-body">
                    <img src="assets/images/dashboard/circle.svg" class="card-img-absolute" alt="circle-image" />
                    <h4 class="font-weight-normal mb-3">Visitors Online <i class="mdi mdi-diamond mdi-24px float-right"></i>
                    </h4>
                    <h2 class="mb-5">95,5741</h2>
                    <h6 class="card-text">Increased by 5%</h6>
                  </div>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-md-7 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <div class="clearfix">
                      <h4 class="card-title float-left">Visit And Sales Statistics</h4>
                      <div id="visit-sale-chart-legend" class="rounded-legend legend-horizontal legend-top-right float-right"></div>
                    </div>
                    <canvas id="visit-sale-chart" class="mt-4"></canvas>
                  </div>
                </div>
              </div>
              <div class="col-md-5 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">Traffic Sources</h4>
                    <canvas id="traffic-chart"></canvas>
                    <div id="traffic-chart-legend" class="rounded-legend legend-vertical legend-bottom-left pt-4"></div>
                  </div>
                </div>
              </div>
            </div>
            <?php
include_once("inc/footer.php")
?>
</html>