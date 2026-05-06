<?php

include 'config.php';

session_start();

$sqlAdmin = mysqli_query($conn, "SELECT * FROM `admin` where id = '1'");
$fetchAd = $sqlAdmin->fetch_assoc();
$admin_name = $fetchAd['name'];

if (isset($_GET['decline'])) {
  $order_id = $_GET['decline'];
  $_SESSION['message'] = "Order declined!";
  $_SESSION['status'] = "alert-warning";
  $decline_order = mysqli_query($conn, "UPDATE `orders` SET payment_status = 'declined' where id = $order_id");
  header("Location: admin_orders2.php");
  exit(0);
}


if (isset($_GET['accept'])) {
  $order_id = $_GET['accept'];
  $_SESSION['message'] = "Order accepted and is set for delivery!";
  $_SESSION['status'] = "alert-info";
  $decline_order = mysqli_query($conn, "UPDATE `orders` SET payment_status = 'for delivery' where id = $order_id");
  header("Location: admin_orders2.php");
  exit(0);
}


if (isset($_GET['complete'])) {
  $order_id = $_GET['complete'];
  $_SESSION['message'] = "Order Completed!";
  $_SESSION['status'] = "alert-success";
  $decline_order = mysqli_query($conn, "UPDATE `orders` SET payment_status = 'completed' where id = $order_id");
  header("Location: admin_orders2.php");
  exit(0);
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



    
    <title>Admin > Orders</title>
    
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

      .imgTO {
        width: 40px;
        transition: all .5s ease;
        cursor: pointer;
      }


      .cardTO {
        min-height: 40vh !important;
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
              <a href="admin_dashboard.php" class="nav-link px-3">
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
              <a href="#" class="nav-link px-3 active" style="background-color: rgba(23, 183, 98, 0.411) !important;">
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
                <span class="me-2"><i class="fas fa-user"></i></span>
                <span>Accounts</span>
              </a>
            </li>
          </ul>
        </nav>
      </div>
    </div>
    <!-- offcanvas -->

    <main class="mt-5 pt-3" style="margin-top: 11vh !important;">

      <div class="container-fluid">
        <div class="row">
          <div class="col-md-12 text-center my-2 mr-3">
            <h4 class="fs-2 fw-bold text-success">Manage Orders</h4>
            <?php 

              if(isset($_SESSION['message'])) {
                ?>
                  <div class="alert <?php echo $_SESSION['status']; ?> text-center fs-3" role="alert">
                    <?=$_SESSION['message']?>
                    <span class="float-end fw-bolder"><a href="#" class="close text-end" data-dismiss="alert" aria-label="close">&times;</a></span>
                  </div>
                <?php
                unset($_SESSION['message']);
                unset($_SESSION['status']);
              }

            ?>
          </div>
        </div>
        <div class="row">
          <div class="col-md-12 mb-3">
            <div class="card cardTO">
              <div class="card-header">
                <span><i class="bi bi-table me-2"></i></span> Pending Orders
              </div>
              <div class="card-body">
                <div class="table-responsive text-center">
                  <table
                    id="orders"
                    class="table table-striped data-table table-bordered"
                    style="width: 100%; vertical-align: middle !important;"
                  >
                    <thead>
                      <tr class="text-light" style="background-color: #00935b !important;">
                        <th style="width: 9%;">Order ID</th>
                        <th style="width: 15%;">Customer</th>
                        <th style="width: 15%;">Mobile Number</th>
                        <th>Payment</th>
                        <th>Proof</th>
                        <th>Address</th>
                        <th style="width: 35% !important;">Orders</th>
                        <th>Price</th>
                        <th style="width: 20% !important;">Actions</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                        $order = mysqli_query($conn, "SELECT * from `orders` where payment_status = 'pending' OR payment_status = 'for delivery' order by id DESC");
                        while($fetch = $order->fetch_assoc()) {
                          $orderID = $fetch['id'];
                          $userID = $fetch['user_id'];
                          ?>
                            <tr>
                              <td>00<?php echo $fetch['id']; ?></td>
                              <td><?php echo $fetch['name']; ?></td>
                              <td><?php echo $fetch['number']; ?></td>
                              <td><?php echo $fetch['method']; ?></td>
                              <td><?php 
                                $proof = mysqli_query($conn, "SELECT * FROM `proof` where user_id = '$userID' and order_id = '$orderID'");
                                $get = $proof->fetch_assoc();

                                if (mysqli_num_rows($proof) > 0) {
                                  ?>
                                    <!-- Pending Orders modal -->
                                        <div class="modal fade" id="proofModal" tabindex="-1" style="z-index: 9999999999999999999 !important;" role="dialog" aria-labelledby="myModalLabel"
                                          aria-hidden="true">

                                          <!-- Change class .modal-sm to change the size of the modal -->
                                          <div class="modal-dialog modal-md" role="document">

                                          <div class="modal-content">
                                          <div class="modal-header">
                                            <h4 class="modal-title w-100 text-center text-success" id="myModalLabel">Proof of Payment</h4>
                                              <span aria-hidden="true" data-dismiss="modal"><i style="background-color: white !important; cursor: pointer;" class="fas fa-close"></i></span>
                                          </div>
                                          <div class="modal-body" style="max-height: 85vh; overflow: auto;">
                                          <img class="img-thumbnail img-responsive" width="100%;" src="proofs/<?php echo $get['image']; ?>" alt="">
                                        </div>
                                    </div>
                                  </div>
                                  </div>
                                  <!-- Pending Reservations modal -->
                                    <img class="img-thumbnail imgTO img-responsive" data-toggle="modal" data-target="#proofModal" src="proofs/<?php echo $get['image']; ?>" alt="">
                                  <?php
                                }
                              ?></td>
                              <td><?php echo $fetch['address']; ?></td>
                              <td><?php echo $fetch['total_products']; ?></td>
                              <td><?php echo $fetch['total_price']; ?></td>
                              <td><?php 
                                if ($fetch['payment_status'] == 'pending') {
                                  ?>
                                    <a href="admin_orders2.php?accept=<?= $fetch['id']; ?>" onclick="return confirm('Accept Order?');"  class="btn btn-success btn-md ">Accept</a>
                                    &nbsp;&nbsp;
                                    <a href="admin_orders2.php?decline=<?= $fetch['id']; ?>" onclick="return confirm('Decline Order?');"  class="btn btn-danger btn-md">Decline</a>
                                  <?php
                                }else {
                                  ?>
                                    <a href="admin_orders2.php?complete=<?= $fetch['id']; ?>" onclick="return confirm('Complete Order?');"  class="btn btn-warning btn-md">Complete</a>
                                  <?php
                                }
                              ?>
                              </td>
                            </tr>
                          <?php
                        }
                      ?>
                    </tbody>
                    <tfoot>
                      <tr>
                        <th>Customer</th>
                        <th>Mobile Number</th>
                        <th>Payment</th>
                        <th>Address</th>
                        <th>Orders</th>
                        <th>Price</th>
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
    <script src="./js/admin_script.js"></script>
    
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
  </body>
</html>
