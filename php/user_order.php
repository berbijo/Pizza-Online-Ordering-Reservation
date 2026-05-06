<?php 

include 'config.php';
session_start();


if(isset($_SESSION['user_id'])){
  $user_id = $_SESSION['user_id'];
}else{
  $user_id = '';
};

sleep(1);


if(isset($_POST['order'])) {
  $email = $_POST['email'];
  $email = filter_var($email, FILTER_SANITIZE_STRING);
  $number = $_POST['number'];
  $number = filter_var($number, FILTER_SANITIZE_STRING);
  $name = $_POST['name'];
  $name = filter_var($name, FILTER_SANITIZE_STRING);
  $method = $_POST['method'];
  $method = filter_var($method, FILTER_SANITIZE_STRING);
  $address = 'Brgy.'.$_POST['brgy'].', '.$_POST['street'];
  $address = filter_var($address, FILTER_SANITIZE_STRING);
  $products = $_POST['total_products'];
  $price = $_POST['total_price'];
  $orderID = $_GET['indv_order_id'];

  $insert_order = "INSERT INTO `orders`(user_id, name, number, method, address, total_products, total_price) VALUES('$user_id','$name','$number','$method','$address','$products','$price')";
  $insert_order_run = mysqli_query($conn, $insert_order);

  if (isset($orderID)) {
    $del_order = mysqli_query($conn, "DELETE FROM `cart` where id = '$orderID'");
  }else{
    $del_order = mysqli_query($conn, "DELETE FROM `cart` where user_id = $user_id");
  }
  
  $log_order = mysqli_query($conn, "INSERT into `logs`(user_id, customer_name, customer_email, order_info, total_price, type) VALUES('$user_id' ,'$name', '$email', '$products', '$price', 'delivery');");

  $_SESSION['stat_message'] = "Order placed successfully!";
  $_SESSION['stat_title'] = "Success";
  $_SESSION['stat_icon'] = "success";
  header("Location: index.php");
  exit(0);
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ella's Pizza > Order</title>

<!-- font awesome cdn link  -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

<!-- SweeetAlert -->
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.9.0/dist/sweetalert2.min.css" rel="stylesheet">

<!-- Icon Font Stylesheet -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

<!-- custom css file link  -->
<link rel="stylesheet" href="css/style.css">
<link rel="icon" type="image/x-icon" href="img2/lpg-cylinder-6389763-5293309.jpg">

<!-- Libraries Stylesheet -->
<link href="css/lib/animate/animate.min.css" rel="stylesheet">
<link href="css/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

<!-- Customized Bootstrap Stylesheet -->
<link href="css/bootstrap.min.css" rel="stylesheet">


<style>
  .icons a,
  .fa-user span {
  font-size: 2.4rem !important;
  color: #0a442e;
  text-transform: capitalize;
  font-weight: 600 !important;
  text-decoration: none;
  transition: all .5s ease;
  }

  .fa-user span {
    margin-left: 1.4rem;
  }

  .icons .homeU:hover {
    color:var(--red);
    transform: translateY(-0.25vh);
  }

  .fa-user span:hover {
    color: var(--red);
  }

  .icons .homeU {
    position: relative;
  }

.icons .homeU::after {
   content: '';
   position: absolute;
   left: 0;
   bottom: -5px;
   width: 100%;
   height: 3px;
   background-color: var(--red);
   border-radius: 5px;
   transform: scaleX(0);
   transition: transform .3s ease;
}

.icons .homeU:hover::after {
   transform: scaleX(1);
}

.bg-light {
  min-height: 90vh;
  max-width: 90vw;
  margin: auto;
  background-color: white !important;
}

.orderUbox {
  display: flex;
  gap: 2rem;
}

.orderUbox img {
  height: 10rem;
}

.col-md-7 h1,
.col-md-7 h2, 
.col-md-7 h3 {
  letter-spacing: 0;
  font-family: inherit !important;
  margin-bottom: 2rem !importants;
}

.col-md-5 h2 {
  letter-spacing: 0;
  margin-bottom: 0;
  margin-top: 1em;
}

.col-md-5 {
  background-color: #f6f6f6;
  font-size: 1.6em;
}

.col-md-7 {
  text-align: center;
  padding-left: 7rem !important;
}

.text-details {
  width: 100%;
}


.pflex {
  display: flex;
  justify-content: space-between;
}

.voucher {
  display: none;
}


</style>


</head>


<body>
  
<!-- header section starts  -->
<header class="header sticky-top navbar-light shadow">

<section class="flex">

   <div class="logo-wrapper">
      <img class="ellas-logo" src="Pizza Images/real_logo.jpg" alt=""><span>Ella's Pizza</span>
   </div>


   <div class="icons">
   <a class="homeU" href="index.php">home</a>
      <?php
         $select_name = "SELECT * FROM `user` WHERE id = '$user_id'";
         $sql_run = mysqli_query($conn, $select_name);
         $name = $sql_run->fetch_assoc();
         $count_cart_items = "SELECT * FROM `user` WHERE id = '$user_id'";
         $sql_run = mysqli_query($conn, $count_cart_items);
         $name = $sql_run->fetch_assoc();
      ?>
      <div class="fas fa-user"><span><?php echo $name['name'];  ?></span></div>
   </div>
</section>
</header>
<!-- header section ends -->




<div class="container-fluid">
  <div class="row">
    <div class="col-md-12 bg-light p-5">
      <div class="row">


        <div class="col-md-5 border">
          <h2 class="text-center">Order Details</h2>
          <?php 
  
            $grand_total = 0;
          
            if(isset($_GET['order_indv'])) {
              $orderID = $_GET['indv_order_id'];
              $orderQTY = $_GET['indv_order_qty'];
  
              $select_order = "SELECT * from `cart` where id = $orderID";
              $sql_run = mysqli_query($conn, $select_order);
  
              if(mysqli_num_rows($sql_run) > 0) {
                $fetch = $sql_run->fetch_assoc();
                $qty_count = $fetch['quantity'];
                $sub_total = ($fetch['price'] * $fetch['quantity']);
                if ($qty_count > 1) {
                  $color = "text-warning";
                  $elig = "Applied";
                  $shipping = 0;
                }else {
                  $color = "text-danger";
                  $elig = "Not Elligible";
                  $shipping = 50;
                }
                $grand_total = ($fetch['quantity'] * $fetch['price']) + $shipping;
                ?> 
                  <div class="orderUbox" style="margin: 2rem auto; padding: 2rem;">
                    <img src="Pizza Images/<?php echo $fetch['image']; ?>" class="img-thumbnail img-fluid" alt="">
                      <div class="text-details" style="margin-block: auto;">
                        <div class="pflex">
                          <p>Pizza:</p><span><?php echo $fetch['name']; ?></span>
                        </div>
                        <div class="pflex">
                          <p>Quantity:</p><span><?php echo $qty_count; ?></span>
                        </div>
                        <hr style="height: 1.5px;">
                        <div class="pflex">
                          <p>Price:</p><span><?php echo $fetch['price']; ?></span>
                        </div>
                        <div class="pflex">
                          <p>Shipping voucher:</p><span class="<?php echo $color ?>"><?php echo $elig; ?></span>
                        </div>
                        <hr style="height: 1.3px;">
                      <div class="pflex">
                        <p>Sub Total:</p><span><small class="text-sm text-secondary text-muted">PHP</small> ₱<?php echo $sub_total; ?></span>
                      </div>
                </div>
              </div>
                <?php
              }
              ?> 
              
              <hr style="color: #00462b; height: 2px;">
                <div class="pflex">
                  <p style="margin-left: 17rem;">Shipping Total:</p><span style="margin-right: 1.5rem;"><small class="text-sm text-secondary text-muted">PHP</small> ₱<?php echo $shipping; ?></span>
                </div>
                <div class="pflex">
                  <p style="margin-left: 17rem;">Grand Total:</p><span style="margin-right: 1.5rem;"><small class="text-sm text-secondary text-muted">PHP</small> ₱<?php echo $grand_total; ?></span>
                </div>
              
              <?php
            }
          
            if (isset($_POST['orderAll'])) {
              $select_cart = "SELECT * FROM `cart` WHERE user_id = '$user_id'";
              $qty_count = 0;
              $sql_run = mysqli_query($conn, $select_cart);
              $sql_run2 = mysqli_query($conn, $select_cart);
              while($fetch = $sql_run->fetch_assoc()) {
                $qty_count += $fetch['quantity'];
              }
              if ($qty_count > 1) {
                $color = "text-warning";
                $elig = "Applied";
                $shipping = 0;
              }else {
                $color = "text-danger";
                $elig = "Not Elligible";
                $shipping = 50;
              }
  
  
              if(mysqli_num_rows($sql_run2) > 0){
                 while($fetch_cart = $sql_run2->fetch_assoc()){
                 $sub_total = ($fetch_cart['price'] * $fetch_cart['quantity']);
                 $grand_total += $sub_total;
                 ?> 
                 
                 <div class="orderUbox" style="margin: 2rem auto; padding: 2rem;">
                  <img src="Pizza Images/<?php echo $fetch_cart['image']; ?>" class="img-thumbnail img-fluid" alt="">
                  <div class="text-details" style="margin-block: auto;">
                    <div class="pflex">
                      <p>Pizza:</p><span><?php echo $fetch_cart['name']; ?></span>
                    </div>
                    <div class="pflex">
                      <p>Quantity:</p><span><?php echo $fetch_cart['quantity']; ?></span>
                    </div>
                    <hr>
                    <div class="pflex">
                      <p>Price:</p><span><?php echo $fetch_cart['price']; ?></span>
                    </div>
                    <div class="pflex">
                      <p>Shipping voucher:</p><span class="<?php echo $color ?>"><?php echo $elig; ?></span>
                    </div>
                    <hr>
                    <div class="pflex">
                    <p>Sub Total:</p><span><small class="text-sm text-secondary text-muted">PHP</small> ₱<?php echo $sub_total; ?></span>
                  </div>
                </div>
              </div>
                 <?php
                }
                ?>
                
                <hr style="color: #00462b; height: 2px;">
                <div class="pflex">
                  <p style="margin-left: 17rem;">Shipping Total:</p><span style="margin-right: 1.5rem;"><small class="text-sm text-secondary text-muted">PHP</small> ₱0</span>
                </div>
                <div class="pflex">
                  <p style="margin-left: 17rem;">Grand Total:</p><span style="margin-right: 1.5rem;"><small class="text-sm text-secondary text-muted">PHP</small> ₱<?php echo $grand_total; ?></span>
                </div>
  
                <?php
              }
            }
          
          
          ?>
          
            </div>
        
        <div class="col-md-7 p-5">
          <h1 class="mt-3">Shipping Details</h1>
          <hr style="margin-right: 2rem;">
          <form action="" method="post">
            <h3 class="mb-3 mt-5">Contact:</h3>

              <div class="inputBox d-flex gap-5" style="margin-right: 2rem;">
                <div class="form-floating flex-fill">
                  <input type="number" name="number" id="mob" class="form-control" required placeholder="Enter your number" min="0" onkeypress="if(this.value.length == 11) return false;">
                  <label for="mob">Mobile Number</label>
                </div>
                <div class="form-floating flex-fill">
                  <input type="email" name="email" id="oEmail" required class="form-control" required placeholder="email" maxlength="50">
                  <label for="oEmail">Email Address</label>
                </div>
              </div>
              <br><br>
            <h3 class="mb-3 mt-5">Personal Info:</h3>
            <div class="form-floating mb-5" style="margin-right: 2rem;">
              <input type="text" name="name" id="oName" required class="form-control" required placeholder="name" maxlength="50">
              <label for="oName">Full Name</label>
              </div>
              <div class="inputBox d-flex gap-5" style="margin-right: 2rem;">
                <div class="form-floating flex-fill">
                  <input type="text" name="brgy" id="brgy" class="form-control" placeholder="Barangay" required maxlength="20">
                  <label for="brgy">Barangay</label>
                </div>
                <div class="form-floating flex-fill">
                  <input type="text" name="street" id="oStreet" required class="form-control" required placeholder="street" maxlength="50">
                  <label for="oStreet">Street</label>
                </div>
              </div>
              <br><br>
              <h3 class="mb-3 mt-5">Payment:</h3>
              <div class="inputBox d-flex gap-5" style="margin-right: 2rem;">
                <div class="form-floating flex-fill">
                  <select name="method" id="payment" class="form-select">
                    <option value="">Select your payment method</option>
                    <option value="gcash">Gcash</option>
                    <option value="cod">Cash On Delivery</option>
                  </select>
                </div>
              </div>
              <br><br><br>
              <div style="display: flex; justify-content: center;">
                <button type="submit" onclick="return confirm('Confirm place order?');" name="order" style="font-size: 20px; margin: 0 auto; width: 70%; height: 3em; border-radius: 50px;" class="btn btn-success">Place Order</button>
              </div>
              <?php 
              
              $grand_total = 0;
              $cart_item[] = '';

              if (isset($_GET['order_indv'])) {
                $orderID = $_GET['indv_order_id'];

                $select_order = mysqli_query($conn , "SELECT * FROM `cart` where id = $orderID");
                $fetch = $select_order->fetch_assoc();
                $cart_item[] = $fetch['name'].' (₱ '.$fetch['price'].' x '.$fetch['quantity'].' ) ';
                $total_products = implode($cart_item);
                $qty_count = $fetch['quantity'];
                if ($qty_count > 1) {
                  $shipping = 0;
                }else {
                  $shipping = 50;
                }
                $grand_total = ($fetch['quantity'] * $fetch['price']) + $shipping;
              }
              

              if (isset($_POST['orderAll'])) {
                $select_cart = "SELECT * FROM `cart` WHERE user_id = '$user_id'";
                $sql_run = mysqli_query($conn, $select_cart);
                if(mysqli_num_rows($sql_run) > 0){
                   while($fetch_cart = $sql_run->fetch_assoc()){
                   $sub_total = ($fetch_cart['price'] * $fetch_cart['quantity']);
                   $grand_total += $sub_total;
                   $cart_item[] = $fetch_cart['name'].' (₱ '.$fetch_cart['price'].' x '.$fetch_cart['quantity'].' ) ';
                   $total_products = implode($cart_item);
                   }
                  }
                }
              ?>

              <input type="hidden" name="total_products" value="<?= $total_products; ?>">
              <input type="hidden" name="total_price" value="<?= $grand_total; ?>">
          </form>
        </div>
      
        </div>
      </div>
      
    </div>
  </div>
</div>



<!-- custom js file link  -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.9.0/dist/sweetalert2.all.min.js"></script>

<!-- Bootstrap JS -->
<!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script> -->


<!-- JavaScript Libraries -->
<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="css/lib/wow/wow.min.js"></script>
<script src="css/lib/easing/easing.min.js"></script>
<script src="css/lib/waypoints/waypoints.min.js"></script>
<script src="css/lib/owlcarousel/owl.carousel.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js"></script>

<!-- Template Javascript -->
<script src="js/main.js"></script>

</body>
</html>