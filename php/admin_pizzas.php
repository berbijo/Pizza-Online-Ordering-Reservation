<?php

include 'config.php';

session_start();

$sqlAdmin = mysqli_query($conn, "SELECT * FROM `admin` where id = '1'");
$fetchAd = $sqlAdmin->fetch_assoc();
$admin_name = $fetchAd['name'];


if(isset($_POST['add_product'])){

  $name = $_POST['name'];
  $name = filter_var($name, FILTER_SANITIZE_STRING);
  $price = $_POST['price'];
  $price = filter_var($price, FILTER_SANITIZE_STRING);

  $image = $_FILES['image']['name'];
  $image = filter_var($image, FILTER_SANITIZE_STRING);
  $image_size = $_FILES['image']['size'];
  $image_tmp_name = $_FILES['image']['tmp_name'];
  $image_folder = 'uploaded_img/'.$image;

  $select_product = "SELECT * FROM `products` WHERE name = '$name'";
  $sql_run = mysqli_query($conn, $select_product);

  if(mysqli_num_rows($sql_run) > 0){
      $_SESSION['message'] = "Pizza name already exists!";
      $_SESSION['status'] = "alert-warning";
      header("Location: admin_pizzas.php");
      exit(0);
  }else{
     if($image_size > 9900000){
        $_SESSION['message'] = "Image size is too large!";
        $_SESSION['status'] = "alert-warning";
        header("Location: admin_pizzas.php");
        exit(0);
     }else{
        $insert_product = "INSERT INTO `products`(name, price, image) VALUES('$name','$price','$image')";
        $sql_run = mysqli_query($conn, $insert_product);
        move_uploaded_file($image_tmp_name, $image_folder);
        $_SESSION['message'] = "Pizza added successfully!";
        $_SESSION['status'] = "alert-success";
        header("Location: admin_pizzas.php");
        exit(0);
     }
  }

}

if(isset($_GET['delete'])){

  $delete_id = $_GET['delete'];
  $delete_product_image = "SELECT image FROM `products` WHERE id = '$delete_id'";
  $sql_run = mysqli_query($conn, $delete_product_image);
  $fetch_delete_image = $sql_run->fetch_assoc();
  unlink('uploaded_img/'.$fetch_delete_image['image']);
  $delete_product = "DELETE FROM `products` WHERE id = '$delete_id'";
  $sql_run1 = mysqli_query($conn, $delete_product);
  $delete_cart = "DELETE FROM `cart` WHERE pid = '$delete_id'";
  $sql_run2 = mysqli_query($conn, $delete_cart);
  $_SESSION['message'] = "Pizza deleted successfully!";
  $_SESSION['status'] = "alert-success";
  header("Location: admin_pizzas.php");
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

    
    <title>Admin > Pizzas</title>
    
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
      
      .gridCon {
        display: grid;
        grid-template-columns: repeat(auto-fit, 20rem);
        gap:1.5rem;
        align-items: flex-start;
        justify-content: center;
      }
      
      .pizzaCon {
        padding:2rem;
        text-align: center;
        border-radius: .5rem;
        position: relative;
      }
      
      .pizzaCon img {
        width: 100%;
      }
      .pizzaCon .name {
        margin:1rem 0;
        font-size: 1.3rem;
        color: rgb(18, 18, 18);
      }

      .pizzaCon .price {
        position: absolute;
        top:1rem; left:1rem;
        border-radius: .5rem;
        padding:.4rem 0.5rem;
        font-size: 1rem;
        color: white;
        background-color: rgb(18, 18, 18);
      }

      .pizzaCon .price span {
        font-size: 1.5rem;
      }

      .actions a {
        font-size: 1.3rem;
        width: 40% !important;
      }


      form .form-control {
        font-size: 1.3rem !important;
        width: 100% !important;
        align-items: center !important;
        margin-block: 1.4rem !important;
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
              <a href="admin_reservations.php" class="nav-link px-3">
              <span class="me-2"><i class="bi bi-journal-bookmark-fill"></i></span>
                <span>Reservations</span>
              </a>
            </li>
            <li>
              <a href="#" class="nav-link px-3 active"  style="background-color: rgba(23, 183, 98, 0.411) !important;">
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


    <!-- Add pizza modal -->

    <div class="modal fade" id="addPizza" tabindex="-1" style="z-index: 9999999999999999999 !important;" role="dialog" aria-labelledby="myModalLabel"
          aria-hidden="true">

          <!-- Change class .modal-sm to change the size of the modal -->
          <div class="modal-dialog modal-md" role="document">

          <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title w-100 text-center text-success" id="myModalLabel">Add new Pizza</h4>
              <span aria-hidden="true" data-dismiss="modal"><i style="background-color: white !important; cursor: pointer;" class="fas fa-close"></i></span>
          </div>
          <div class="modal-body" style="max-height: 45vh; overflow: auto;">
            <div class="card">
              <div class="card-header bg-success text-light fw-bold">
                <span><i class="fas fa-border-all me-2"></i>Please provide all the details</span>
              </div>
              <div class="card-body">
                <form action="" method="post" class="text-center" enctype="multipart/form-data">
                  <input type="text" class="form-control" required maxlength="100" placeholder="enter product name" name="name">
                  <input type="number" min="0" class="form-control" required max="9999999999" placeholder="enter product price" onkeypress="if(this.value.length == 10) return false;" name="price">
                  <input type="file" name="image" accept="image/jpg, image/jpeg, image/png" class="form-control" required>
                  <input type="submit" value="Add Pizza" class="btn btn-md btn-success" name="add_product">
                </form>
              </div>
            </div>
        </div>
    </div>
  </div>
  </div>

<!-- add pizza modal end -->

    <main class="mt-5 pt-3" style="margin-top: 11vh !important;">

      <div class="container-fluid">
        <div class="row">
          <div class="col-md-12 text-center my-2">
            <h4 class="fs-2 fw-bold text-success">Manage Pizzas</h4>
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
              <div class="card-header d-flex justify-content-between bg-success text-light">
                <span><i class="fas fa-border-all me-2"></i>Pizzas on Availability</span>
                <button data-toggle="modal" data-target="#addPizza" class="btn btn-sm btn-warning"><i class="fas fa-plus"></i>&nbsp;&nbsp;Add Pizza</button>
              </div>
              <div class="card-body">
                <div class="gridCon">
                  <?php
                    $loadPizza = mysqli_query($conn, "SELECT * from `products`");
                    while($get = $loadPizza->fetch_assoc()) {
                      ?>
                      <div class="pizzaCon shadow">
                        <div class="price shadow">₱<span><?= $get['price']; ?></span>.00</div>
                        <img src="uploaded_img/<?= $get['image']; ?>" alt="">
                        <div class="name"><?= $get['name']; ?></div>
                        <div class="actions d-flex justify-content-around">
                          <a class="btn btn-outline-success" href="admin_pizzas_update.php?update=<?= $get['id']; ?>">Update</a>
                          <a class="btn btn-success" onclick="return confirm('delete this product?');" href="admin_pizzas.php?delete=<?= $get['id']; ?>">Delete</a>
                        </div>
                      </div>
                      <?php
                    }
                  ?>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-md-12 mb-3">
            <div class="card">
              <div class="card-header">
                <span><i class="bi bi-table me-2"></i></span> All Pizza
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
                        <th>Pizza Name</th>
                        <th>Pizza Price</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                        $res = mysqli_query($conn, "SELECT * from `products`");
                        while($fetch = $res->fetch_assoc()) {
                          ?>
                            <tr>
                              <td><?php echo $fetch['name']; ?></td>
                              <td><?php echo $fetch['price']; ?></td>
                            </tr>
                          <?php
                        }
                      ?>
                    </tbody>
                    <tfoot>
                      <tr>
                        <th>Pizza Name</th>
                        <th>Pizza Price</th>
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
    </script>
  </body>
</html>
