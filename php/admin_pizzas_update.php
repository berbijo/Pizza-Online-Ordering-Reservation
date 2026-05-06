<?php

include 'config.php';

session_start();

$sqlAdmin = mysqli_query($conn, "SELECT * FROM `admin` where id = '1'");
$fetchAd = $sqlAdmin->fetch_assoc();
$admin_name = $fetchAd['name'];

if(isset($_POST['update_product'])){

  $pid = $_POST['pid'];
  $name = $_POST['name'];
  $name = filter_var($name, FILTER_SANITIZE_STRING);
  $price = $_POST['price'];
  $price = filter_var($price, FILTER_SANITIZE_STRING);

  $old_image = $_POST['old_image'];
  $image = $_FILES['image']['name'];
  $image = filter_var($image, FILTER_SANITIZE_STRING);
  $image_size = $_FILES['image']['size'];
  $image_tmp_name = $_FILES['image']['tmp_name'];
  $image_folder = 'uploaded_img/'.$image;

  $update_product = "UPDATE `products` SET name = '$name', price = '$price' WHERE id = '$pid'";
  $sql_run = mysqli_query($conn, $update_product);
  $_SESSION['message'] = "Pizza info updated!";
  $_SESSION['status'] = "alert-success";
  header("Location: admin_pizzas.php");
  exit(0);

  if(!empty($image)){
     if($image_size > 9900000){
      $_SESSION['message'] = "Image size is too large!";
      $_SESSION['status'] = "alert-warning";
      header("Location: admin_pizzas_update.php");
      exit(0);
     }else{
        $update_image = "UPDATE `products` SET image = '$image' WHERE id = '$pid'";
        $sql_run = mysqli_query($conn, $update_image);
        move_uploaded_file($image_tmp_name, $image_folder);
        unlink('uploaded_img/'.$old_image);
        $_SESSION['message'] = "Image uploaded successfully!";
        $_SESSION['status'] = "alert-success";
        header("Location: admin_pizzas_update.php");
        exit(0);
     }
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

      .imgto {
        width: 60% !important;
        margin-inline: auto !important;
      }

      form .form-control {
        font-size: 1.7rem !important;
        width: 80% !important;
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
            <div class="card p-5">
              <div class="d-flex p-5 mx-auto shadow" style="max-width: 55% !important;">
                <?php
                  $update_id = $_GET['update'];
                  $select_products = "SELECT * FROM `products` WHERE id = '$update_id'";
                  $sql_run = mysqli_query($conn, $select_products);
                  if(mysqli_num_rows($sql_run) > 0){
                    while($fetch_products = $sql_run->fetch_assoc()){ 
                ?>
                <form action="" class="d-flex flex-column" enctype="multipart/form-data" method="post">
                    <input type="hidden" name="pid" value="<?= $fetch_products['id']; ?>">
                    <input type="hidden" name="old_image" value="<?= $fetch_products['image']; ?>">
                    <img class="imgto mb-3" src="uploaded_img/<?= $fetch_products['image']; ?>" alt="">
                    <input type="text" class="form-control mx-auto" required maxlength="100" placeholder="enter product name" name="name" value="<?= $fetch_products['name']; ?>">
                    <input type="number" min="0" class="form-control mx-auto" required max="9999999999" placeholder="enter product price" onkeypress="if(this.value.length == 10) return false;" name="price" value="<?= $fetch_products['price']; ?>">
                    <input type="file" name="image" accept="image/jpg, image/jpeg, image/png" class="mx-auto form-control">
                    <div class="d-flex justify-content-center gap-5 my-3">
                      <input type="submit" value="Update Product" class="btn btn-success btn-lg" name="update_product">
                      <a href="admin_pizzas.php" class="btn btn-danger btn-lg">Cancel</a>
                    </div>
                </form>
      
                <?php
                      }
                    }
                ?>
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
