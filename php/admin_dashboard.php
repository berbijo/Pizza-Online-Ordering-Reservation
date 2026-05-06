<?php

include 'config.php';

session_start();

$sqlAdmin = mysqli_query($conn, "SELECT * FROM `admin` where id = '1'");
$fetchAd = $sqlAdmin->fetch_assoc();
$admin_name = $fetchAd['name'];

 // Fetch Order per Product
$queryBarChartProducts = "SELECT p.name AS product_name, COUNT(*) AS order_count FROM logs l JOIN products p ON l.order_info LIKE CONCAT('%', p.name, '%') GROUP BY p.name ORDER BY order_count DESC LIMIT 7";
$dataPointsBarProducts = array();
$resultBarChartProducts = $conn->query($queryBarChartProducts);

if ($resultBarChartProducts) {
    while ($row = $resultBarChartProducts->fetch_assoc()) {
        $productName = $row['product_name'];
        $orderCount = (int)$row['order_count'];

        $dataPointsBarProducts[] = array("productName" => $productName, "orderCount" => $orderCount);
    }
}

 // Fetch "Daily Sales" 
$queryDailyData = "SELECT DATE(order_date) AS date, SUM(total_price) AS total_sales FROM logs GROUP BY DATE(order_date)";

  $dataPointsLineDaily = array();
  $resultDailyData = $conn->query($queryDailyData);

  if ($resultDailyData) {
      while ($row = $resultDailyData->fetch_assoc()) {
        $formattedDate = date('Y-m-d', strtotime($row['date'])); 
        $totalSales = (float)$row['total_sales'];
        $dataPointsLineDaily[] = array("date" => $formattedDate, "total_sales" => $totalSales);
    }
  }

  // Fetch "Weekly Sales" 
  $queryWeeklyData = "SELECT YEARWEEK(order_date) AS week, SUM(total_price) AS total_sales FROM logs GROUP BY YEARWEEK(order_date)";
  $dataPointsLineWeekly = array();
  $resultWeeklyData = $conn->query($queryWeeklyData);

  if ($resultWeeklyData) {
      while ($row = $resultWeeklyData->fetch_assoc()) {
          $week = $row['week'];
          $totalSales = (float)$row['total_sales'];
          $dataPointsLineWeekly[] = array("week" => $week, "total_sales" => $totalSales);
      }
  }

  // Fetch "Monthly Sales"
$queryMonthlyData = "SELECT DATE_FORMAT(order_date, '%Y-%m') AS month, SUM(total_price) AS total_sales FROM logs GROUP BY DATE_FORMAT(order_date, '%Y-%m')";
$dataPointsLineMonthly = array();
$resultMonthlyData = $conn->query($queryMonthlyData);

if ($resultMonthlyData) {
    while ($row = $resultMonthlyData->fetch_assoc()) {
        $month = $row['month'];
        $totalSales = (float)$row['total_sales'];
        $dataPointsLineMonthly[] = array("month" => $month, "total_sales" => $totalSales);
    }
}


?>


<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="css/bootstrap.min.css" />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css"
    />
    <link rel="stylesheet" href="css/dataTables.bootstrap5.min.css" />
    <link rel="stylesheet" href="css/admin.css" />



    <!-- Imported links -->
    <!-- font awesome cdn link  -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

    <!-- SweeetAlert -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.9.0/dist/sweetalert2.min.css" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- custom css file link  -->
    <link rel="icon" type="image/x-icon" href="img2/lpg-cylinder-6389763-5293309.jpg">

    <!-- Libraries Stylesheet -->
    <link href="css/lib/animate/animate.min.css" rel="stylesheet">
    <link href="css/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    
    <title>Admin > Dashboard</title>
    
    <style>
      .navTo .navbar-nav{
        width: 100% !important;
      }

      .navTo .navbar-nav a{
        margin: 0 !important;
        width: 100% !important;
        transition: all .3s ease;
      }

      .navTo .navbar-nav a:hover{
        background-color: rgba(23, 183, 98, 0.411) !important;
      }

      .hid {
        transition: all 0.3s ease;
        background-color: #000000a4 !important;
        cursor: pointer;
      }

      .hid:hover {
        background-color: rgba(34, 177, 148, 0.6)!important;
      }

      .grid-con {
        display: grid;
        grid-template-columns: repeat(auto-fit, 10rem);
        gap: 0.2rem;
        align-items: flex-start;
        justify-content: center;
        width: 100%;
        height: 600px;
        border: 2px solid green;
        margin: auto;
        overflow: auto;
        background-color : inherit;
        gap: 1.5rem;
        border: none;
      }

    .grid-con::-webkit-scrollbar{
      width: 0.5rem !important;
    }

    .menu-box > div {
      border: none;
      font-size: 15px !important;
      text-align: center;
      color: black;
      background-color: inherit !important;
    }

    .menu-box img {
      width: 100%;
      aspect-ratio: 1;
      object-fit: cover;
      object-position: left;
      border-radius: 2rem;
    }
    
    #btnDaily, #btnWeekly, #btnMonthly {
        background-color: #007BFF; 
        color: #FFFFFF; 
        padding: 0px 5px; 
        margin-left: 5px; 
        border: none; 
        border-radius: 5px; 
        cursor: pointer; 
    
        
    }

    /* Align buttons to the right */
    .button-container {
        text-align: right;
    }



    </style>


  </head>
  <body>
    <!-- top navigation bar -->
    <nav class="navbar navbar-expand-lg px-3 bg-white fixed-top shadow text-success" style="height: 12vh; z-index: 10000 !important;">
      <div class="container-fluid">
        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="offcanvas"
          data-bs-target="#sidebar"
          aria-controls="offcanvasExample"
        >
          <span class="navbar-toggler-icon" data-bs-target="#sidebar"></span>
        </button>
        <img src="Pizza Images/real_logo.jpg" style="width: 65px;" class="mx-3 img rounded-circle" alt="">
        <a
          class="navbar-brand me-auto ms-lg-0 ms-3 text-capitalize fs-2 text-success fw-bold"
          href="#"
          >Ella's Pizza</a>
        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#topNavBar"
          aria-controls="topNavBar"
          aria-expanded="false"
          aria-label="Toggle navigation"
        >
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="topNavBar">
          <form class="d-flex ms-auto my-3 my-lg-0">
            <div class="input-group">
            </div>
          </form>
          <div class="dropdown show">
            <a class="dropdown-toggle fw-bold" style="margin-right: 5vh !important; color: darkolivegreen;" href="#" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              <?php echo $admin_name; ?>
            </a>

            <div class="dropdown-menu" style="margin-right: 5vh !important;" aria-labelledby="dropdownMenuLink">
              <a class="dropdown-item" href="admin_acc_update.php">Update Account</a>
              <a class="dropdown-item" href="logout.php">Logout</a>
            </div>
          </div>
        </div>
      </div>
    </nav>
    <!-- top navigation bar -->
    <!-- offcanvas -->
    <div
      class="offcanvas offcanvas-start text-center sidebar-nav bg-white"
      tabindex="-1" style="padding-top: 13vh; color: darkgreen !important;"
      id="sidebar"
    >
      <div class="offcanvas-body p-0">
        <nav class="navbar navbar-light navTo text-center fs-5">
          <ul class="navbar-nav mx-auto">
            <li>
              <div class="text-muted small fw-bold text-uppercase">
                Insights
              </div>
            </li>
            <li>
              <a href="#" class="nav-link px-3 active" style="background-color: rgba(23, 183, 98, 0.411) !important;">
                <span class="me-2"><i class="bi bi-speedometer2"></i></span>
                <span>Dashboard</span>
              </a>
            </li>
            <li class="my-4"><hr class="dropdown-divider bg-light" /></li>
            <li>
              <div class="text-muted small fw-bold text-uppercase px-3 mb-3">
                Management
              </div>
            </li>
            <li>
              <a href="admin_orders2.php" class="nav-link px-3">
                <span class="me-2"><i class="bi bi-cart-check-fill"></i></span>
                <span>Orders</span>
              </a>
            </li>
            <li>
              <a href="admin_reservations.php" class="nav-link px-3">
                <span class="me-2"><i class="bi bi-journal-bookmark-fill"></i></span>
                <span>Reservations</span>
              </a>
            </li>
            <li>
              <a href="admin_pizzas.php" class="nav-link px-3">
              <span class="me-2"><i class="fas fa-pizza-slice"></i></span>
                <span>Pizzas</span>
              </a>
            </li>
            <li class="my-4"><hr class="dropdown-divider bg-light" /></li>
            <li>
              <div class="text-muted small fw-bold text-uppercase px-3 mb-3">
                Manage Users
              </div>
            </li>
            <li>
              <a href="admin_accounts2.php" class="nav-link px-3">
                <span class="me-2"><i class="bi bi-graph-up"></i></span>
                <span>Accounts</span>
              </a>
            </li>
          </ul>
        </nav>
      </div>
    </div>
    <!-- offcanvas -->

    <main class="mt-5 pt-3" style="margin-top: 11vh !important;">

      <!-- Modals -->
        <!-- Pending Orders modal -->
        <div class="modal fade" id="orderModal" tabindex="-1" style="z-index: 9999999999999999999 !important;" role="dialog" aria-labelledby="myModalLabel"
          aria-hidden="true">

          <!-- Change class .modal-sm to change the size of the modal -->
          <div class="modal-dialog modal-xl" role="document">

          <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title w-100 text-center text-success" id="myModalLabel">Order Details</h4>
              <span aria-hidden="true" data-dismiss="modal"><i style="background-color: white !important; cursor: pointer;" class="fas fa-close"></i></span>
          </div>
          <div class="modal-body">
          <table class="table table-bordered table-striped text-center table-responsive" style="max-height: 45vh !important; display: block !important; overflow: auto;">
            <thead class="bg-dark text-light">
              <td style="width: 10%;">Order ID</td>
              <td>Order</td>
              <td>Price</td>
              <td>Status</td>
            </thead>
            <tbody>
              
              <?php
                $orders = mysqli_query($conn, "SELECT * FROM `orders` where payment_status = 'pending' order by `id` desc");

                while($getOD = $orders->fetch_assoc()) {
                  ?><tr>
                      <td>00<?php echo $getOD['id']; ?></td>
                      <td><?php echo $getOD['total_products']; ?></td>
                      <td>₱ <?php echo $getOD['total_price']; ?>.00</td>
                      <td class="text-success"><?php echo $getOD['payment_status']; ?></td>
                      </tr>
                    <?php
                }
              ?>
            </tbody>
          </table>
        </div>
    </div>
  </div>
  </div>
  <!-- Pending Reservations modal -->
  <div class="modal fade" id="resModal" tabindex="-1" style="z-index: 9999999999999999999 !important;" role="dialog" aria-labelledby="myModalLabel"
    aria-hidden="true">

    <!-- Change class .modal-sm to change the size of the modal -->
    <div class="modal-dialog modal-xl" role="document">


          <div class="modal-content">
          <div class="modal-header">
          <h4 class="modal-title w-100 text-center text-success" id="myModalLabel">Reservation Details</h4>
              <span aria-hidden="true" data-dismiss="modal"><i style="background-color: white !important; cursor: pointer;" class="fas fa-close"></i></span>
          </div>
          <div class="modal-body" style="max-height: 45vh !important; display: block; overflow-y: scroll !important;">
          <table class="table table-bordered table-striped text-center table-responsive">
            <thead class="bg-dark text-light">
              <td>Reservation ID</td>
              <td>Orders</td>
              <td>Date & Time</td>
              <td>Price</td>
              <td>Status</td>
            </thead>
            <tbody>
              
              <?php
                $res = mysqli_query($conn, "SELECT * FROM `reservation_details` where status = 'pending' order by `reservation_id` desc");
                  while($getRes = $res->fetch_assoc()) {
                    ?><tr>
                        <td>00<?php echo $getRes['reservation_id']; ?></td>
                        <td><?php echo $getRes['reserved_order']; ?></td>
                        <td><?php echo $getRes['reservation_datetime']; ?></td>
                        <td>₱ <?php echo $getRes['total_price']; ?>.00</td>
                        <td class="text-success"><?php echo $getRes['status']; ?></td>
                        </tr>
                      <?php
                  }
                ?>
            </tbody>
          </table>
        </div>
    </div>
  </div>
</div>
  <!-- Pending Orders modal -->
  <div class="modal fade" id="pizzaModal" tabindex="-1" style="z-index: 9999999999999999999 !important;" role="dialog" aria-labelledby="myModalLabel"
    aria-hidden="true">

    <!-- Change class .modal-sm to change the size of the modal -->
    <div class="modal-dialog modal-lg" role="document">


          <div class="modal-content">
          <div class="modal-header">
          <h4 class="modal-title w-100 text-center text-success" id="myModalLabel">Pizzas on Availability</h4>
              <span aria-hidden="true" data-dismiss="modal"><i style="background-color: white !important; cursor: pointer;" class="fas fa-close"></i></span>
          </div>
          <div class="modal-body">
          <div class="grid-con">
          <?php 

          $sql = "SELECT * FROM `products`";
          $sql_run = mysqli_query($conn, $sql);

          while ($get = $sql_run->fetch_assoc()) {  
            ?>
            <div class="menu-box">
              <img src="./uploaded_img/<?php echo $get['image']; ?>" alt="">
              <div class="pizza-name img-thumbnail img-fluid"><?php echo $get['name']; ?></div>
            </div>
            <?php
          }
          ?>
      </div>
        </div>
    </div>
  </div>
</div>
<!-- Central Modal Small -->

      <div class="container-fluid">
        <div class="row">
          <?php
            
            $pend_cnt = mysqli_query($conn, "SELECT * from `orders` where payment_status = 'pending'");
            $pend_order = mysqli_num_rows($pend_cnt);
            $pendres_cnt = mysqli_query($conn, "SELECT * from `reservation_details` where status = 'pending'");
            $pend_res = mysqli_num_rows($pendres_cnt);
            $prod = mysqli_query($conn, "SELECT * from `products`");
            $prod_cnt = mysqli_num_rows($prod);

          ?>
          <div class="col-md-12 text-center my-2 mr-3">
            <h4 class="fs-2 fw-bold text-success">Dashboard</h4>
          </div>
        </div>
        <div class="row">
          <div class="col-md-4 mb-4 fs-5 fw-bold">
            <div class="card text-success shadow h-100" style="border-radius: 15px !important; overflow: hidden;">
              <div class="card-header hid text-white d-flex" data-toggle="modal" data-target="#orderModal" style="background-color: rgb(30, 122, 25);">
                View Details
                <span class="ms-auto">
                  <i class="bi bi-chevron-right"></i>
                </span>
              </div>
              <div class="card-body py-4 d-flex justify-content-around align-items-center">Pending Orders: <span class="fs-1 fw-bold"><?php echo $pend_order; ?></span></div>
            </div>
          </div>
          <div class="col-md-4 mb-4 fs-5 fw-bold">
            <div class="card text-success shadow h-100" style="border-radius: 15px !important; overflow: hidden;">
              <div class="card-header hid text-white d-flex" data-toggle="modal" data-target="#resModal" style="background-color: rgb(30, 122, 25);">
                View Details
                <span class="ms-auto">
                  <i class="bi bi-chevron-right"></i>
                </span>
              </div>
              <div class="card-body py-4 d-flex justify-content-around align-items-center">Pending Reservations: <span class="fs-1 fw-bold"><?php echo $pend_res; ?></span></div>
            </div>
          </div>
          <div class="col-md-4 mb-4 fs-5 fw-bold">
            <div class="card text-success shadow h-100" style="border-radius: 15px !important; overflow: hidden;">
              <div class="card-header hid text-white d-flex" data-toggle="modal" data-target="#pizzaModal" style="background-color: rgb(30, 122, 25);">
                View Details
                <span class="ms-auto">
                  <i class="bi bi-chevron-right"></i>
                </span>
              </div>
              <div class="card-body py-4 d-flex justify-content-around align-items-center">Pizzas Available: <span class="fs-1 fw-bold"><?php echo $prod_cnt; ?></span></div>
            </div>
          </div>
        </div>
        <div class="row">
        <div class="col-md-6 mb-3">
          <div class="card h-100">
            <div class="card-header bg-success text-light">
              <span class="me-2"><i class="fas fa-chart-line"></i></span>
              Ella's Pizza Sales Report
              
                <button class="btn btn-sm float-end btn-outline-success" style="background-color: transparent !important; border: 1.5px solid white; border-radius: 5px;" id="btnDaily">Daily</button>
                <button class="btn btn-sm float-end btn-outline-success" style="background-color: transparent !important; border: 1.5px solid white; border-radius: 5px;" id="btnWeekly">Weekly</button>
                <button class="btn btn-sm float-end btn-outline-success" style="background-color: transparent !important; border: 1.5px solid white; border-radius: 5px;" id="btnMonthly">Monthly</button>

                <style>
                  #btnDaily:focus {
                    background-color: yellow !important;
                  }
                </style>
          
            </div>
            <div class="card-body">
            <div id="lineChartContainer" style="height: 350px;">
              <canvas id="lineContainer" style="height: 100%; width: 100%;"></canvas>
            </div>
            </div>
          </div>
        </div>
        <div class="col-md-6 mb-3">
          <div class="card h-100">
            <div class="card-header bg-success text-light">
              <span class="me-2"><i class="bi bi-bar-chart-fill"></i></span>
              Best Selling Pizzas
            </div>
            <div class="card-body">
              <canvas id="barContainerProducts" style="height: 350px; width: 100%; margin-top: 20px;"></canvas>
            </div>
          </div>
        </div>
      </div>
        <div class="row">
          <div class="col-md-12 mb-3">
            <div class="card">
              <div class="card-header">
                <span><i class="bi bi-table me-2"></i></span> Transaction Logs
              </div>
              <div class="card-body">
                <div class="table-responsive text-center">
                  <table
                    id="example"
                    class="table table-striped data-table"
                    style="width: 100%"
                  >
                    <thead>
                      <tr class="text-light" style="background-color: #00935b !important;">
                        <th>Invoice ID</th>
                        <th>Customer</th>
                        <th>Order Price</th>
                        <th>Transaction Date</th>
                        <th>Invoice Type</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                        $logs = mysqli_query($conn, "SELECT * from `logs`");
                        while($fetch = $logs->fetch_assoc()) {
                          ?>
                            <tr>
                              <td>000<?php echo $fetch['logs_id']; ?></td>
                              <td><?php echo $fetch['customer_name']; ?></td>
                              <td><?php echo $fetch['total_price']; ?></td>
                              <td><?php echo $fetch['order_date']; ?></td>
                              <td><?php echo $fetch['type']; ?></td>
                            </tr>
                          <?php
                        }
                      ?>
                    </tbody>
                    <tfoot>
                      <tr>
                        <th>Invoice ID</th>
                        <th>Customer</th>
                        <th>Order Price</th>
                        <th>Transaction Date</th>
                        <th>Invoice Type</th>
                      </tr>
                    </tfoot>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </main>
    <script src="./js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.0.2/dist/chart.min.js"></script>
    <script src="./js/jquery-3.5.1.js"></script>
    <script src="./js/jquery.dataTables.min.js"></script>
    <script src="./js/dataTables.bootstrap5.min.js"></script>
    <script src="./js/admin.js"></script>
    
    <!-- custom js file link  -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.9.0/dist/sweetalert2.all.min.js"></script>



    <!-- JavaScript Libraries -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="css/lib/wow/wow.min.js"></script>
    <script src="css/lib/easing/easing.min.js"></script>
    <script src="css/lib/waypoints/waypoints.min.js"></script>
    <script src="css/lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js"></script>


    <!-- flatpickr -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
          var ctxBarProducts = document.getElementById('barContainerProducts').getContext('2d');
                var barChartProducts = new Chart(ctxBarProducts, {
                    type: 'bar',
                    data: {
                        labels: <?php echo json_encode(array_map(function ($data) {
                            return $data['productName'];
                        }, $dataPointsBarProducts)); ?>,
                        datasets: [{
                            label: 'Order Count',
                            backgroundColor: ['rgb(255, 99, 132)', 'rgb(54, 162, 235)', 'rgb(255, 205, 86)', 'rgb(75, 192, 192)', 'rgb(153, 102, 255)', 'rgb(255, 159, 64)', 'rgb(23, 183, 98)'],
                            data: <?php echo json_encode(array_map(function ($data) {
                                return $data['orderCount'];
                            }, $dataPointsBarProducts)); ?>,
                        }]
                    },
                    options: {
                        responsive: true,
                    }
                });
    var ctx = document.getElementById('lineContainer').getContext('2d');
    var lineChart;

    var dataPointsLineDaily = <?php echo json_encode($dataPointsLineDaily, JSON_NUMERIC_CHECK); ?>;
    var dataPointsLineWeekly = <?php echo json_encode($dataPointsLineWeekly, JSON_NUMERIC_CHECK); ?>;
    var dataPointsLineMonthly = <?php echo json_encode($dataPointsLineMonthly, JSON_NUMERIC_CHECK); ?>;

    function createLineChart(labels, datasetLabel, dataPoints, color) {
        
        if (lineChart) {
            lineChart.destroy();
        }

        lineChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: datasetLabel,
                    borderColor: color,
                    data: dataPoints,
                    fill: false,
                    hidden: false,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: [{
                        title: {
                            display: true,
                            text: 'Time'
                        }
                    }],
                    y: [{
                        title: {
                            display: true,
                            text: 'Sales'
                        },
                        beginAtZero: true
                    }]
                },
                plugins: {
                    title: {
                        display: true,
                        text: 'Sales Chart'
                    }
                }
            }
        });
    }

    function updateLineChart(mode) {
        var labels, datasetLabel, dataPoints, color;

        if (mode === 'daily') {
            labels = <?php echo json_encode(array_column($dataPointsLineDaily, 'date')); ?>;
            datasetLabel = 'Daily Sales';
            dataPoints = <?php echo json_encode(array_column($dataPointsLineDaily, 'total_sales')); ?>;
            color = 'rgb(75, 192, 192)';
        } else if (mode === 'weekly') {
            labels = <?php echo json_encode(array_column($dataPointsLineWeekly, 'week')); ?>;
            datasetLabel = 'Weekly Sales';
            dataPoints = <?php echo json_encode(array_column($dataPointsLineWeekly, 'total_sales')); ?>;
            color = 'rgb(255, 99, 132)';
        } else if (mode === 'monthly') {
            labels = <?php echo json_encode(array_column($dataPointsLineMonthly, 'month')); ?>;
            datasetLabel = 'Monthly Sales';
            dataPoints = <?php echo json_encode(array_column($dataPointsLineMonthly, 'total_sales')); ?>;
            color = 'rgb(255, 205, 86)';
        }

        createLineChart(labels, datasetLabel, dataPoints, color);
    }

        // Button click event handlers
        document.getElementById('btnDaily').addEventListener('click', function () {
            updateLineChart('daily');
        });

        document.getElementById('btnWeekly').addEventListener('click', function () {
            updateLineChart('weekly');
        });

        document.getElementById('btnMonthly').addEventListener('click', function () {
            updateLineChart('monthly');
        });

        // Initial chart creation with default data
        createLineChart(
            <?php echo json_encode(array_column($dataPointsLineDaily, 'date')); ?>,
            'Daily Sales',
            <?php echo json_encode(array_column($dataPointsLineDaily, 'total_sales')); ?>,
            'rgb(75, 192, 192)'
        );

            });
        </script>
  </body>
</html>
