<?php

include 'config.php';

session_start();

$sqlAdmin = mysqli_query($conn, "SELECT * FROM `admin` where id = '1'");
$fetchAd = $sqlAdmin->fetch_assoc();
$admin_name = $fetchAd['name'];


if(isset($_GET['del_user'])){
  $delete_id = $_GET['del_user'];
  $delete_order = "DELETE FROM `user` WHERE id = '$delete_id'";
  $sql_run = mysqli_query($conn, $delete_order);
  $_SESSION['message'] = "Account removed successfully!";
  $_SESSION['status'] = "alert-success";
  header("Location: admin_accounts2.php");
  exit(0);
}

if(isset($_GET['del_admin'])){
  $delete_id = $_GET['del_admin'];
  $delete_order = "DELETE FROM `admin` WHERE id = '$delete_id'";
  $sql_run = mysqli_query($conn, $delete_order);
  $_SESSION['message'] = "Admin deleted successfully!";
  $_SESSION['status'] = "alert-success";
  header("Location: admin_accounts2.php");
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

    
    <title>Admin > Accounts</title>
    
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
              <a href="admin_orders2.php" class="nav-link px-3">
                <span class="me-2"><i class="bi bi-cart-check-fill"></i></span>
                <span>Orders</span>
              </a>
            </li>
            <li>
              <a href="#" class="nav-link px-3 active">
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
              <a href="#" style="background-color: rgba(23, 183, 98, 0.411) !important;" class="nav-link px-3 active">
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
            <h4 class="fs-2 fw-bold text-success">Manage Accounts</h4>
            <?php 

              if(isset($_SESSION['message'])) {
                ?>
                  <div class="alert <?php echo $_SESSION['status']; ?> text-center fs-4" role="alert">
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
            <div class="card">
              <div class="card-header">
                <span><i class="bi bi-table me-2"></i></span> Customer Accounts
              </div>
              <div class="card-body">
                <div class="table-responsive text-center">
                  <table
                    id="orders"
                    class="table table-striped data-table"
                    style="width: 100%; vertical-align: middle !important;"
                  >
                    <thead>
                      <tr class="text-light" style="background-color: #00935b !important;">
                        <th>Customer ID</th>
                        <th>Email Address</th>
                        <th>Username</th>
                        <th style="width: 20%;">Remove</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                        $res = mysqli_query($conn, "SELECT * from `user`");
                        while($fetch = $res->fetch_assoc()) {
                          ?>
                            <tr>
                              <td>00<?php echo $fetch['id']; ?></td>
                              <td><?php echo $fetch['email']; ?></td>
                              <td><?php echo $fetch['name']; ?></td>
                              <td><a href="admin_accounts2.php?del_user=<?= $fetch['id']; ?>" onclick="return confirm('Delete this account?')" class="btn btn-danger btn-md">Delete</a></td>
                            </tr>
                          <?php
                        }
                      ?>
                    </tbody>
                    <tfoot>
                      <tr>
                        <th>Customer ID</th>
                        <th>Email Address</th>
                        <th>Name</th>
                        <th>Remove</th>
                      </tr>
                    </tfoot>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
          <!-- <div class="col-md-12 my-5">
            <div class="card">
              <div class="card-header d-flex justify-content-between">
                <span><i class="bi bi-table me-2"></i>Admin Accounts</span>
                <a href="admin_register2.php" class="btn btn-md btn-success"><i class="fas fa-plus"></i>&nbsp;&nbsp;Add an admin</a>
              </div>
              <div class="card-body">
                <div class="table-responsive text-center">
                  <table
                    id="orders"
                    class="table table-striped data-table"
                    style="width: 100%; vertical-align: middle !important;"
                  >
                    <thead>
                      <tr class="text-light" style="background-color: #00935b !important;">
                        <th>Admin ID</th>
                        <th>Username</th>
                        <th style="width: 20%;">Manage</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                        $select_accounts = "SELECT * FROM `admin`";
                        $select_accounts_run = mysqli_query($conn, $select_accounts);
                        if(mysqli_num_rows($select_accounts_run) > 0){
                           while($fetch_accounts = $select_accounts_run-> fetch_assoc()){  
                          ?>
                            <tr>
                              <td>00<?php echo $fetch_accounts['id']; ?></td>
                              <td><?php echo $fetch_accounts['name']; ?></td>
                              <td>
                              <a href="admin_accounts2.php?del_admin=<?= $fetch_accounts['id']; ?>" onclick="return confirm('delete this account?')" class="btn btn-danger btn-md">Delete</a>
                              <?php
                                  if($fetch_accounts['id'] == $admin_id){
                                    echo '<a href="admin_acc_update.php" class="btn btn-warning btn-md">Update</a>';
                                  }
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
                        <th>Admin ID</th>
                        <th>Username</th>
                      </tr>
                    </tfoot>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div> -->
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
  </body>
</html>
