<?php

include 'config.php';
session_start();

sleep(0.5);

if(isset($_POST['login'])){

   $email = $_POST['email'];
   $email = filter_var($email, FILTER_SANITIZE_STRING);
   unset($_SESSION['email']);
   $_SESSION['email'] = $email;
   $pass = sha1($_POST['pass']);
   $pass = filter_var($pass, FILTER_SANITIZE_STRING);

   $select_admin = "SELECT * FROM `admin`";
   $sql1_run = mysqli_query($conn, $select_admin);
   $data = $sql1_run->fetch_assoc();
   $_SESSION['admin_id'] = $data['id'];

   if ($email == 'admin') {
      if(mysqli_num_rows($sql1_run) > 0){
         header('location:admin_dashboard.php');
         exit(0);
      }else{
         header('location:index.php');
      }
   }else {
      $select_user = "SELECT * FROM `user` WHERE email = '$email' AND password = '$pass'";
      $sql_run = mysqli_query($conn, $select_user);
      $data = $sql_run->fetch_assoc();

      if(mysqli_num_rows($sql_run) > 0){
         $name = $data['name'];
         $_SESSION['user_id'] = $data['id'];
         unset($_SESSION['name']);
         $_SESSION['name'] = $name;
         $_SESSION['stat_title'] = "Logged In Successfully!";
         $_SESSION['stat_icon'] = "success";
         $_SESSION['stat_message'] = " ";
         header('location:index.php');
         exit(0);
      }else{
         $_SESSION['stat_title'] = "Error";
         $_SESSION['stat_icon'] = "error";
         $_SESSION['stat_message'] = "Invalid username or password!";
         header('location:index.php');
         exit(0);
      }
   }  

}

if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
   $user_id = '';
};

if(isset($_POST['register'])){

   $name = $_POST['name'];
   $name = filter_var($name, FILTER_SANITIZE_STRING);
   $email = $_POST['email'];
   $email = filter_var($email, FILTER_SANITIZE_STRING);
   $pass = sha1($_POST['pass']);
   $pass = filter_var($pass, FILTER_SANITIZE_STRING);
   $cpass = sha1($_POST['cpass'] );
   $cpass = filter_var($cpass, FILTER_SANITIZE_STRING);

   $select_user = "SELECT * FROM `user` WHERE name = '$name'";
   $sql_run = mysqli_query($conn, $select_user);

   if(mysqli_num_rows($sql_run) > 0){
      $_SESSION['stat_title'] = "Error!";
      $_SESSION['stat_icon'] = "warning";
      $_SESSION['stat_message'] = "Username is already taken.";
      header('location:index.php');
      exit(0);
   }else{
      if($pass != $cpass){
         $_SESSION['stat_title'] = "Error!";
         $_SESSION['stat_icon'] = "error";
         $_SESSION['stat_message'] = "Password confirmation do not matched!";
         header('location:index.php');
         exit(0);
      }else{
         $insert_user = "INSERT INTO `user`(name, email, password) VALUES('$name','$email','$cpass')";
         $sql_run = mysqli_query($conn, $insert_user);
         $_SESSION['stat_title'] = "Registered Successfully!";
         $_SESSION['stat_icon'] = "success";
         $_SESSION['stat_message'] = "Kindly login to your newly created account.";
         header('location:index.php');
         exit(0);
      }
   }

}

if(isset($_POST['update'])){

   $name = $_POST['Uname'];
   $name = filter_var($name, FILTER_SANITIZE_STRING);
 
   $update_profile_name = "UPDATE `user` SET name = '$name' WHERE id = '$user_id'";
   $sql_run = mysqli_query($conn, $update_profile_name);
 
   $prev_pass = $_POST['prev_pass'];
   $old_pass = sha1($_POST['old_pass']);
   $old_pass = filter_var($old_pass, FILTER_SANITIZE_STRING);
   $new_pass = sha1($_POST['new_pass']);
   $new_pass = filter_var($new_pass, FILTER_SANITIZE_STRING);
   $confirm_pass = sha1($_POST['confirm_pass']);
   $confirm_pass = filter_var($confirm_pass, FILTER_SANITIZE_STRING);
   $empty_pass = 'da39a3ee5e6b4b0d3255bfef95601890afd80709';
 
   if($old_pass != $empty_pass){
      if($old_pass != $prev_pass){
         $_SESSION['message'] = "old password do not match!";
         $_SESSION['status'] = "alert-warning";
         header('location:index.php');
         exit(0);
      }elseif($new_pass != $confirm_pass){
         $_SESSION['message'] = " Confirm passwords do not match!";
         $_SESSION['status'] = "alert-warning";
         header('location:index.php');
         exit(0);
      }else{
         if($new_pass != $empty_pass){
            $update_user_pass = "UPDATE `user` SET password = '$confirm_pass' WHERE id = '$user_id'";
            $sql_run = mysqli_query($conn, $update_user_pass);
            $_SESSION['stat_title'] = "Success";
            $_SESSION['stat_icon'] = "success";
            $_SESSION['stat_message'] = "Password Updated Successfully!";
            header('location:index.php');
            exit(0);
         }else{
            $_SESSION['message'] = "Please enter a new password!";
            $_SESSION['status'] = "alert-warning";
            header('location:index.php');
            exit(0);
         }
      }
   }else{
      $_SESSION['message'] = "Please enter your oold password!";
      $_SESSION['status'] = "alert-warning";
      header('location:index.php');
      exit(0);
   }
 
 }

if(isset($_POST['update_qty'])){
   $cart_id = $_POST['cart_id'];
   $qty = $_POST['qty'];
   $qty = filter_var($qty, FILTER_SANITIZE_STRING);
   $update_qty = "UPDATE `cart` SET quantity = '$qty' WHERE id = '$cart_id'";
   $sql_run = mysqli_query($conn, $update_qty);
   $_SESSION['stat_message'] = "Item qty updated successfully!";
   header('location:index.php');
   exit(0);
}


if(isset($_POST['del_item'])){
   $delete_cart_id = $_POST['del_cart_id'];
   $delete_cart_item = "DELETE FROM `cart` WHERE id = '$delete_cart_id'";
   $sql_run = mysqli_query($conn, $delete_cart_item);
   $_SESSION['stat_title'] = "Deleted Successfully!";
   $_SESSION['stat_icon'] = "info";
   $_SESSION['stat_message'] = "Item was successfully deleted from your cart.";
   header('location:index.php');
   exit(0);
}



if(isset($_GET['logout'])){
   $_SESSION['stat_title'] = "Logged out Successfully.";
   $_SESSION['stat_icon'] = "info";
   $_SESSION['stat_message'] = " ";
   session_unset();
   session_destroy();
   header('location:index.php');
   exit(0);
}

if(isset($_POST['add_to_cart'])){

   if($user_id == ''){
      $_SESSION['stat_title'] = "Login required";
      $_SESSION['stat_icon'] = "warning";
      $_SESSION['stat_message'] = "To add items to your cart, you need to login or create an account first.";
      header("Location: index.php");
      exit(0);
   }else{

      $pid = $_POST['pid'];
      $name = $_POST['name'];
      $price = $_POST['price'];
      $image = $_POST['image'];
      $qty = $_POST['qty'];
      $qty = filter_var($qty, FILTER_SANITIZE_STRING);

      $select_cart = "SELECT * FROM `cart` WHERE user_id = '$user_id' AND name = '$name'";
      $sql_run = mysqli_query($conn, $select_cart);

      if(mysqli_num_rows($sql_run) > 0){
         $_SESSION['stat_title'] = "Repetetive actions";
         $_SESSION['stat_icon'] = "info";
         $_SESSION['stat_message'] = "Product is already in your cart.";
         header("Location: index.php");
         exit(0);
      }else{
         $insert_cart = "INSERT INTO `cart`(user_id, pid, name, price, quantity, image) VALUES('$user_id','$pid','$name','$price','$qty','$image')";
         $sql_run  =mysqli_query($conn, $insert_cart);
         $_SESSION['stat_title'] = "Added Successfully!";
         $_SESSION['stat_icon'] = "success";
         $_SESSION['stat_message'] = "Product successfully added to your cart!";
         header("Location: index.php");
         exit(0);
      }

   }

}


if (isset($_GET['cancel'])) {
   $order_id = $_GET['cancel'];
   $_SESSION['stat_message'] = "Order Cancelled Successfully!";
   $_SESSION['stat_title'] = "Cancelled";
   $_SESSION['stat_icon'] = "info";
   $cancel_order = mysqli_query($conn, "UPDATE `orders` set payment_status = 'cancelled' where id = $order_id");
   header("Location: index.php");
   exit(0);
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Ella's Pizza</title>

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

      .changePass{
         padding:3rem 2rem !important;
         display: none !important;
         text-align: center !important;
         background-color: var(--light-bg) !important;
         border-radius: .5rem !important;
         margin:2rem 0 !important;
         gap:3rem !important;
         flex-wrap: wrap !important;
         transition: all .5s ease;
      }

      .changePass.active {
         display: block !important;
      }

      .changePass form {
         width: 70%;
         margin: 0 auto !important;
      }

      .changePass form input {
         margin-block: 1.2rem;
         height: 5rem;
         font-size: 2rem !important;
         text-align: center;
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

      <nav class="navbar">
         <a href="#home">home</a>
         <a href="#about">about</a>
         <a href="#menu">menu</a>
         <a href="user_reserve.php">Reservation</a>
         <a href="#faq">faq</a>
      </nav>

      <div class="icons">
         <div id="menu-btn" class="fas fa-bars"></div>
         <div class="fas fa-user" style="display: none;"></div>
         <div id="order-btn" class="fas fa-box"></div>
         <?php
            $count_cart_items = "SELECT * FROM `cart` WHERE user_id = '$user_id'";
            $sql_run = mysqli_query($conn, $count_cart_items);
            $total_cart_items = mysqli_num_rows($sql_run);
         
            $name = mysqli_query($conn, "SELECT * from `user` where id = '$user_id'");
            $eto = $name->fetch_assoc();
            
            if ($total_cart_items > 0) {
               ?>
                  <div id="cart-btn" class="fas fa-shopping-cart position-relative"><span class="fs-5 position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"><?= $total_cart_items; ?></span></div>
               <?php
            }else {
               ?>
                  <div id="cart-btn" class="fas fa-shopping-cart position-relative"></div>
               <?php
            }
         ?>
         
         <?php
         $select_name = "SELECT * FROM `user` WHERE id = '$user_id'";
         $sql_run = mysqli_query($conn, $select_name);
         $name = $sql_run->fetch_assoc();

         if (isset($name)){?>
          <div id="user-btn" class="fas fa-user"><span class="fs1 mx-4"><?php echo $name['name'];  ?></span></div>
          <?php
         }else {?>
         <div id="user-btn" class="fas fa-user"><span class="fs1 mx-4"></span></div>
          <?php
         }
      ?>  
      </div>

   </section>

</header>
<!-- header section ends -->



<!-- User portal Start -->
<div class="user-account">

   <section>

      <div id="close-account"><span><i class="fas fa-times"></i></span></div>

      <div class="user">
         <?php
            $select_user = "SELECT * FROM `user` WHERE id = '$user_id'";
            $sql_run = mysqli_query($conn, $select_user);
            if(mysqli_num_rows($sql_run) > 0){
               while($fetch_user = $sql_run->fetch_assoc()){
                  echo '<p>Good day! <span>'.$fetch_user['name'].'</span></p>';
                  echo '<a href="index.php?logout" class="butt">logout</a>';
                  echo '<div class = "mt-4"><button id="changePass" style="text-decoration: underline;" class="fs-3">Change Password</button></div>';
               }
            }else{
               echo "<p><span>You're currently not logged in.</span></p>";
            }
         ?>
      </div>
      
      <div class="changePass" id="cPass" style="border: 1px solid green;">
         <form action="" class="fw-bold fs-3 formTo" method="post">
            <i class="fas float-end fa-times fw-bold text-success fs-2" id="closeChange"></i>
                <h3 class="fw-bold fs-2 text-success">Change Account Info</h3>
                <?php
                  $select_profile = "SELECT * FROM `user` WHERE id = '$user_id'";
                  $sql_run = mysqli_query($conn, $select_profile);
                  $fetch_profile = $sql_run->fetch_assoc();
                ?>
                <?php 

                  if(isset($_SESSION['message'])) {
                  ?>
                     <div class="alert <?php echo $_SESSION['status']; ?> text-center fs-4 mt-3" role="alert">
                        <?=$_SESSION['message']?>
                        <span class="float-end fw-bolder"><a href="#" class="close text-end" data-dismiss="alert" aria-label="close">&times;</a></span>
                     </div>
                  <?php
                  unset($_SESSION['message']);
                  unset($_SESSION['status']);
                  }

                ?>
                <input type="hidden" name="prev_pass" value="<?= $fetch_profile['password']; ?>">
                <input type="text" name="Uname" value="<?= $fetch_profile['name']; ?>" required placeholder="enter your username" maxlength="20"  class="form-control" oninput="this.value = this.value.replace(/\s/g, '')">
                <input type="password" name="old_pass" placeholder="enter old password" maxlength="20"  class="form-control" oninput="this.value = this.value.replace(/\s/g, '')">
                <input type="password" name="new_pass" placeholder="enter new password" maxlength="20"  class="form-control" oninput="this.value = this.value.replace(/\s/g, '')">
                <input type="password" name="confirm_pass" placeholder="confirm new password" maxlength="20"  class="form-control" oninput="this.value = this.value.replace(/\s/g, '')">
                <input type="submit" style="width: 40% !important;" value="Update" class="btn btn-lg btn-success mx-auto" name="update">
         </form> 
      </div>

      <div class="display-orders">
         <?php
            $select_cart = "SELECT * FROM `cart` WHERE user_id = '$user_id'";
            $sql_run = mysqli_query($conn, $select_cart);
            if(mysqli_num_rows($sql_run) > 0){
               while($fetch_cart = $sql_run->fetch_assoc()){
                  echo '<p>'.$fetch_cart['name'].' <span>(₱'.$fetch_cart['price'].' x '.$fetch_cart['quantity'].')</span></p>';
               }
            }else{
               echo "<p style='text-align:center;'><span>your cart is empty.</span></p>";
            }
         ?>
      </div>

      <div class="flex panel">

         <form class="loginPanel" id="login-form" action="" method="post" autocomplete="off">
            <h3>login</h3>
            <div id="message-div"></div>
            <input type="texts" id="Aemail" name="email" required class="box" placeholder="email" maxlength="50">
            <input type="password" id="Apass" name="pass" required class="box" placeholder="password" maxlength="20">
            <input type="submit" value="login now" name="login" class="butt">
         </form>

         <form class="registerPanel" action="" method="post" autocomplete = "off">
            <h3>register</h3>
            <input type="text" name="name" oninput="this.value = this.value.replace(/\s/g, '')" required class="box" placeholder="username" maxlength="20">
            <input type="text" name="email" required class="box" placeholder="new email" maxlength="50">
            <input type="password" name="pass" required class="box" placeholder="new password" maxlength="20" oninput="this.value = this.value.replace(/\s/g, '')">
            <input type="password" name="cpass" required class="box" placeholder="confirm new password" maxlength="20" oninput="this.value = this.value.replace(/\s/g, '')">
            <input type="submit" value="register now" name="register" class="butt">
         </form>

      </div>

   </section>

</div>
<!-- User Portal Ends -->



<!-- Orders Side section Start -->
<div class="backdrop">

   <div class="my-orders">

   <section>

      <div id="close-orders"><span><i class="fas fa-times"></i></span></div>

      <h3 class="title"> Orders </h3>

      <?php
         $select_orders = "SELECT * FROM `orders` WHERE user_id = '$user_id' ORDER BY id DESC";
         $sql_run = mysqli_query($conn, $select_orders);
         

         if(mysqli_num_rows($sql_run) > 0){
            while($fetch_orders =  $sql_run->fetch_assoc()){
               $orderID = $fetch_orders['id'];
               $checkProof = mysqli_query($conn, "SELECT * FROM `proof` where user_id = '$user_id' AND order_id = '$orderID'");
      ?>
      <div class="box">
         <p> Placed on : <span><?= $fetch_orders['placed_on']; ?></span> </p>
         <p> Name : <span><?= $fetch_orders['name']; ?></span> </p>
         <p> Number : <span><?= $fetch_orders['number']; ?></span> </p>
         <p> Address : <span><?= $fetch_orders['address']; ?></span> </p>
         <p> Payment Method : <span><?= $fetch_orders['method']; ?></span> </p>
         <p> Orders : <span><?= $fetch_orders['total_products']; ?></span> </p>
         <p> Total Price : <span>₱<?= $fetch_orders['total_price']; ?></span> </p>
         <p> Order Status : <span style="color:<?php if($fetch_orders['payment_status'] == 'pending'|| $fetch_orders['payment_status'] == 'for delivery'){ echo 'orange'; }elseif($fetch_orders['payment_status'] == 'declined' || $fetch_orders['payment_status'] == 'cancelled'){ echo 'red'; }else{ echo 'green'; }; ?>"><?= $fetch_orders['payment_status']; ?></span> </p>
         <?php 
         if ($fetch_orders['payment_status'] == 'completed' || $fetch_orders['payment_status'] == 'for delivery' || $fetch_orders['payment_status'] == 'declined' || $fetch_orders['payment_status'] == 'cancelled') {
            ?>
               <a href="index.php?cancel=<?= $fetch_orders['id']; ?>" onclick="return confirm('Cancel this order?');" id="cancelTO" class="btn btn-danger none btn-lg cancelBtn">Cancel Order</a>
            <?php
         }else if ($fetch_orders['payment_status'] == 'pending' && mysqli_num_rows($checkProof) > 0) {
            ?>
               <a href="#"><button disabled class="btn text-light fw-bold btn-lg cancelBtn" style="background-color: #087cf4 !important;">Order Paid</button></a>
            <?php
         }
         else { ?>
            <a href="index.php?cancel=<?= $fetch_orders['id']; ?>" onclick="return confirm('Cancel this order?');" id="cancelTO" class="btn btn-danger btn-lg cancelBtn">Cancel Order</a>
            <?php
            if ($fetch_orders['method'] == 'gcash') {
               $orderID = $fetch_orders['id'];
               $check = mysqli_query($conn, "SELECT * from `proof` where user_id = '$user_id' AND order_id = '$orderID'");
   
               if (mysqli_num_rows($check)) {
                  ?>
                     <a href="#"><button disabled class="btn float-end text-light fw-bold btn-lg cancelBtn" style="background-color: #087cf4 !important;">Order Paid</button></a>
                  <?php
               }else {
                  ?>
                     <a href="user_payment.php?pay=<?= $fetch_orders['id']; ?>" onclick="return confirm('Proceed to payment page?');"><button class="btn float-end text-light fw-bold btn-lg cancelBtn" style="background-color: #087cf4 !important;">Pay Now</button></a>
                  <?php
                  }
            }
         }
         ?>
      </div>
      <?php
         }
      }else{
         echo '<p class="empty">nothing ordered yet!</p>';
      }
      ?>

   </section>

   </div>

</div>
<!-- Orders Side Section Ends -->



<!-- Cart Section Start -->
<div class="backdrop2">
   
   <div class="shopping-cart">

      <section>

         <div id="close-cart"><span><i class="fas fa-times"></i></span></div>

         <h3 class="title"> Cart </h3>

         <?php
            $grand_total = 0;
            $select_cart = "SELECT * FROM `cart` WHERE user_id = '$user_id'";
            $sql_run = mysqli_query($conn, $select_cart);
            if(mysqli_num_rows($sql_run) > 0){
               while($fetch_cart = $sql_run->fetch_assoc()){
               $sub_total = ($fetch_cart['price'] * $fetch_cart['quantity']);
               $grand_total += $sub_total; 
         ?>
         <div class="box px-0 g-0">
            <form action="index.php" method="post">
               <input type="hidden" name="del_cart_id" value="<?= $fetch_cart['id']; ?>">
               <button type="submit" name="del_item" class="fas fa-trash" onclick="return confirm('delete this cart item?');"></button>
            </form>
            <div class="order_name my-0">
            <p class="inis"> <?= $fetch_cart['name']; ?> <span>(<?= $fetch_cart['price']; ?> * <?= $fetch_cart['quantity']; ?>)</span></p>
            </div>
            <div class="content">
            <img class="img-fluid img-thumbnail" src="uploaded_img/<?= $fetch_cart['image']; ?>" alt="">
            <div class="cart-forms">
            <form action="index.php" method="post">
               <input type="hidden" name="cart_id" value="<?= $fetch_cart['id']; ?>">
               <input type="number" name="qty" class="qty" min="1" max="99" value="<?= $fetch_cart['quantity']; ?>" onkeypress="if(this.value.length == 2) return false;">
                  <button type="submit" class="fas fa-edit" name="update_qty"></button>
            </form>
            <form action="user_order.php" id="indv_order" method="get">
               <input type="hidden" name="indv_order_id" value="<?= $fetch_cart['id']; ?>">
               <input type="hidden" name="indv_order_qty" value="<?= $fetch_cart['quantity']; ?>">
                  <button type="submit" id="order_Ibtn" class="btn btn-warning" style="width: 125%; height: 100%; font-size: 1.5rem;" name="order_indv">place order</button>
            </form>
            </div>
            </div>
         </div>
         <?php
            }
         }else{
            echo '<p class="empty"><span>your cart is empty!</span></p>';
         }
         ?>

         <div class = "cart_bottom">
            <div class="cart-total"> grand total : <span>₱ <?= $grand_total; ?></span></div>
            <form action="user_order.php" method="post">
               <button type="submit" id="orderAll" name="orderAll" class="butt">Order All</button>
            </form>
         </div>

      </section>

   </div>

</div>
<!-- Cart Section End -->

<div class="container-xxl bg-white p-0" id="home">
<!-- Home Section Start -->
<!-- Carousel Start -->
<div class="container-fluid p-0">
            <div class="owl-carousel header-carousel flexTo position-relative">
                <div class="owl-carousel-item position-relative">
                    <img class="img-fluid" src="./Pizza Images/bg-pizza.jpg" alt="">
                    <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center" style="background: rgba(43, 57, 64, .5);">
                        <div class="container">
                            <div class="row justify-content-around align-items-center">
                                <div class="col-md-6 col-lg-5 text-center">
                                    <h1 class="display-3 text-white animated slideInDown mb-4" style="letter-spacing: -2px; text-shadow: -1px -1px 3px #020202, 
                                       2px 2px 4px #1b1b1b;">Ella's Best</h1>
                                    <a href="#menu" id="astig" class="btn btn-primary py-md-3 px-md-5 me-3 animated slideInLeft">Order now</a>
                                </div>
                                <div class="col-md-6 col-lg-7 justify-content-end">
                                    <img src="Pizza Images/ellas-best_clipdrop-background-removal.png" class="img-fluid pizzaI animated slideInUp" style="height: 100% !important;" alt="">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="owl-carousel-item position-relative">
                  <img class="img-fluid" src="./Pizza Images/bg-pizza.jpg" alt="">
                    <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center" style="background: rgba(43, 57, 64, .5);">
                        <div class="container">
                           <div class="row justify-content-around align-items-center">
                              <div class="col-md-6 col-lg-5 text-center">
                                  <h1 class="display-3 text-white animated slideInDown mb-4" style="letter-spacing: -2px;">Bacon Overload</h1>
                                  <a href="#menu" id="astig" class="btn btn-primary py-md-3 px-md-5 me-3 animated slideInLeft">Order now</a>
                              </div>
                              <div class="col-md-6 col-lg-7 justify-content-end">
                                  <img src="Pizza Images/bacon-overload_clipdrop-background-removal.png" class="img-fluid" style="height: 100% !important;" alt="">
                              </div>
                          </div>
                        </div>
                    </div>
                </div>
                <div class="owl-carousel-item position-relative">
                  <img class="img-fluid" src="./Pizza Images/bg-pizza.jpg" alt="">
                    <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center" style="background: rgba(43, 57, 64, .5);">
                        <div class="container">
                           <div class="row justify-content-around align-items-center">
                              <div class="col-md-6 col-lg-5 text-center">
                                  <h1 class="display-3 text-white animated slideInDown mb-4" style="letter-spacing: -2px;">Beef & Mushroom</h1>
                                  <a href="#menu" id="astig" class="btn btn-primary py-md-3 px-md-5 me-3 animated slideInLeft">Order now</a>
                              </div>
                              <div class="col-md-6 col-lg-7 justify-content-end">
                                  <img src="Pizza Images/beef-withmushroom_clipdrop-background-removal.png" class="img-fluid" style="height: 100% !important;" alt="">
                              </div>
                          </div>
                        </div>
                    </div>
                </div>
                <div class="owl-carousel-item position-relative">
                    <img class="img-fluid" src="./Pizza Images/bg-pizza.jpg" alt="">
                    <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center" style="background: rgba(43, 57, 64, .5);">
                        <div class="container">
                           <div class="row justify-content-around align-items-center">
                              <div class="col-md-6 col-lg-5 text-center">
                                  <h1 class="display-3 text-white animated slideInDown mb-4" style="letter-spacing: -2px;">Cheesy Beef & Ham</h1>
                                  <a href="#menu" id="astig" class="btn btn-primary py-md-3 px-md-5 me-3 animated slideInLeft">Order now</a>
                              </div>
                              <div class="col-md-6 col-lg-7 justify-content-end">
                                  <img src="Pizza Images/cheesy-beef-ham_clipdrop-background-removal.png" class="img-fluid" style="height: 100% !important;" alt="">
                              </div>
                          </div>
                        </div>
                    </div>
                </div>
                <div class="owl-carousel-item position-relative">
                  <img class="img-fluid" src="./Pizza Images/bg-pizza.jpg" alt="">
                    <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center" style="background: rgba(43, 57, 64, .5);">
                        <div class="container">
                           <div class="row justify-content-around align-items-center">
                              <div class="col-md-6 col-lg-5 text-center">
                                  <h1 class="display-3 text-white animated slideInDown mb-4" style="letter-spacing: -2px;">Hawaiian Delight</h1>
                                  <a href="#menu" id="astig" class="btn btn-primary py-md-3 px-md-5 me-3 animated slideInLeft">Order now</a>
                              </div>
                              <div class="col-md-6 col-lg-7 justify-content-end">
                                  <img src="Pizza Images/hawaiian-delight_clipdrop-background-removal.png" class="img-fluid" style="height: 100% !important;" alt="">
                              </div>
                          </div>
                        </div>
                    </div>
                </div>
                <div class="owl-carousel-item position-relative">
                  <img class="img-fluid" src="./Pizza Images/bg-pizza.jpg" alt="">
                    <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center" style="background: rgba(43, 57, 64, .5);">
                        <div class="container">
                           <div class="row justify-content-around align-items-center">
                              <div class="col-md-6 col-lg-5 text-center">
                                  <h1 class="display-3 text-white animated slideInDown mb-4" style="letter-spacing: -2px;">Vegan</h1>
                                  <a href="#menu" id="astig" class="btn btn-primary py-md-3 px-md-5 me-3 animated slideInLeft">Order now</a>
                              </div>
                              <div class="col-md-6 col-lg-7 justify-content-end">
                                  <img src="Pizza Images/vegan_clipdrop-background-removal.png" class="img-fluid" style="height: 100% !important; " alt="">
                              </div>
                          </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Carousel End -->

<!-- Home Section End -->


<!-- About Section Start  -->
<section class="about" id="about">

   <h1 class="heading wow fadeInUp" data-wow-delay="0.1s" style="border-bottom: 2px solid green; box-shadow: 0 10px 6px -6px gray;">about us</h1>
   <div id="test-ajax"></div>

   <div class="box-container">

   <div class="box wow fadeInUp" data-wow-delay="0.1s">
         <img src="images/about-1 (2).svg" alt="">
         <h3>Pizza Enthusiasts</h3>
         <p>With over 30+ branches nationwide, <span>Ella's Pizza</span> has been in the bussiness for over 5 years with the first branch opening in 2018, they promised to serve the best quality of pizzas only.</p>
      </div>

      <div class="box wow fadeInUp" data-wow-delay="0.2s">
         <img src="images/about-2 (2).svg" alt="">
         <h3>Doorway Deliveries</h3>
         <p>Offer's door-to-door deliveries with an average delivery time of 25 minutes, your homies will not be left hungry for long, just enough time before you guys starts punching one another of hunger.</p>
      </div>

      <div class="box wow fadeInUp" data-wow-delay="0.3s">
         <img src="images/about-3 (2).svg" alt="">
         <h3>Best when Shared with friends</h3>
         <p>Perfect snacks for friends/family get together! Experience/Indulge Ella's best ever pizza with flavor combinations that wils surely fit everyone's taste pallets.  </p>
      </div>

   </div>

</section>
<!-- about section ends -->



<!-- menu section starts  -->
<section id="menu" class="menu">

   <h1 class="heading wow fadeInUp" data-wow-delay="0.1s" style="border-bottom: 2px solid green; box-shadow: 0 10px 6px -6px gray;">our menu</h1>

   <div class="box-container">

      <?php
         $delay = 0.1;
         $select_products = "SELECT * FROM `products`";
         $sql_run = mysqli_query($conn, $select_products);
         if(mysqli_num_rows($sql_run) > 0){
            while($fetch_products = $sql_run->fetch_assoc()){    
      ?>
      <div class="box wow fadeIn pizza-con" data-wow-delay="<?php echo $delay; ?>s">
         <div class="price">₱ <?= $fetch_products['price'] ?></div>
         <img src="uploaded_img/<?= $fetch_products['image'] ?>" alt="">
         <?php if ($fetch_products["name"]=="Ellas Best" || $fetch_products["name"]=="Bacon Overload" || $fetch_products["name"]=="Beef & Mushroom" || $fetch_products["name"]=="Cheesy Beef & Ham" || $fetch_products["name"]=="Hawaiian Delight" || $fetch_products["name"]=="Vegan") {
         ?>
            <div class="popular">Popular<i class="fa-solid fa-fire"></i></div>
         <?php
         };
         ?>
         <div class="name"><?= $fetch_products['name'] ?></div>
         <form id="addtocart" action="" method="post">
            <input type="hidden" name="pid" value="<?= $fetch_products['id'] ?>">
            <input type="hidden" name="name" value="<?= $fetch_products['name'] ?>">
            <input type="hidden" name="price" value="<?= $fetch_products['price'] ?>">
            <input type="hidden" name="image" value="<?= $fetch_products['image'] ?>">
            <input type="number" name="qty" class="qty" min="1" max="99" onkeypress="if(this.value.length == 2) return false;" value="1">
            <input type="submit" class="butt" name="add_to_cart" value="add to cart">
         </form>
      </div>
      <?php
      $delay =+ 0.5;
         }
      }else{
         echo '<p class="empty">no products added yet!</p>';
      }
      ?>

   </div>

</section>
<!-- menu section ends -->



<section class="faq-section" id="faq">
   <div class="container">
      <div class="row">
         <!-- ***** FAQ Start ***** -->
         <div class="col-md-12">

         <h1 class="heading wow fadeInUp" data-wow-delay="0.1s" style="border-bottom: 2px solid green; box-shadow: 0 10px 6px -6px gray;">FAQS</h1>
     
         </div>
         <div class="col-md-11 m-auto">
            <div class="faq" id="accordion">
                  <div class="card wow fadeInUp" data-wow-delay="0.1s">
                     <div class="card-header" id="faqHeading-1">
                        <div class="mb-0">
                              <h5 class="faq-title" data-toggle="collapse" data-target="#faqCollapse-1" data-aria-expanded="true" data-aria-controls="faqCollapse-1">
                                 <span class="badge">1</span>How do I place an order online?
                              </h5>
                        </div>
                     </div>
                     <div id="faqCollapse-1" class="collapse" aria-labelledby="faqHeading-1" data-parent="#accordion">
                        <div class="card-body">
                              <p>In the menu's page, pick your desired pizza and specify how many would you like to order, add it to your cart. After adding items to your cart, proceed to the order now section to fill out important information for delivery. </p>
                        </div>
                     </div>
                  </div>
                  <div class="card wow fadeInUp" data-wow-delay="0.16s">
                     <div class="card-header" id="faqHeading-2">
                        <div class="mb-0">
                              <h5 class="faq-title" data-toggle="collapse" data-target="#faqCollapse-2" data-aria-expanded="false" data-aria-controls="faqCollapse-2">
                                 <span class="badge">2</span>How long does it take for delivery?
                              </h5>
                        </div>
                     </div>
                     <div id="faqCollapse-2" class="collapse" aria-labelledby="faqHeading-2" data-parent="#accordion">
                        <div class="card-body">
                              <p>Ella's Pizza usual pizza delivery time ranges from 20 mins to 30 mins depending on how far the customers location's is to the delivery branch. </p>
                        </div>
                     </div>
                  </div>
                  <div class="card wow fadeInUp" data-wow-delay="0.28s">
                     <div class="card-header" id="faqHeading-4">
                        <div class="mb-0">
                              <h5 class="faq-title" data-toggle="collapse" data-target="#faqCollapse-4" data-aria-expanded="false" data-aria-controls="faqCollapse-4">
                                 <span class="badge">4</span>How can I track my order?
                              </h5>
                        </div>
                     </div>
                     <div id="faqCollapse-4" class="collapse" aria-labelledby="faqHeading-4" data-parent="#accordion">
                        <div class="card-body">
                              <p>In the "my-orders" side tab, there is an order status box where you can check if your order is either pending, accepted, and delivered.</p>
                        </div>
                     </div>
                  </div>
                  <div class="card wow fadeInUp" data-wow-delay="0.34s">
                     <div class="card-header" id="faqHeading-5">
                        <div class="mb-0">
                              <h5 class="faq-title" data-toggle="collapse" data-target="#faqCollapse-5" data-aria-expanded="false" data-aria-controls="faqCollapse-5">
                                 <span class="badge">5</span>How can I activate the shops free delivery voucher?
                              </h5>
                        </div>
                     </div>
                     <div id="faqCollapse-5" class="collapse" aria-labelledby="faqHeading-5" data-parent="#accordion">
                        <div class="card-body">
                              <p>Ella's Pizza features Free Delivery to orders 2 pizzas and above so you would not have to worry of paying additional delivery fees if you're fat and need numerous pizza to satisfy your cravings.</p>
                        </div>
                     </div>
                  </div>
                  <div class="card wow fadeInUp" data-wow-delay="0.40s">
                     <div class="card-header" id="faqHeading-6">
                        <div class="mb-0">
                              <h5 class="faq-title" data-toggle="collapse" data-target="#faqCollapse-6" data-aria-expanded="false" data-aria-controls="faqCollapse-6">
                                 <span class="badge">6</span>Can I reserved a dine in visit online?
                              </h5>
                        </div>
                     </div>
                     <div id="faqCollapse-6" class="collapse" aria-labelledby="faqHeading-6" data-parent="#accordion">
                        <div class="card-body">
                              <p>Totally! Ella's Pizza Online website features online dine in reservation, you can navigate thru the navbar, click reserve, and input all the needed details about the visit, you can also choose what pizza's are to be served once you arrived on site!</p>
                        </div>
                     </div>
                  </div>
            </div>
         </div>
      </div>
      </div>
      </section>
<!-- faq section ends -->



<!-- footer section starts  -->
<section class="footer">

   <div class="box-container">

      <div class="box wow fadeInUp" data-wow-delay="0.1s">
         <i class="fas fa-phone"></i>
         <h3>Mobile Number</h3>
         <p>0917-590-0899</p>
      </div>

      <div class="box wow fadeInUp" data-wow-delay="0.16s">
         <i class="fas fa-map-marker-alt"></i>
         <h3>Our Address</h3>
         <p>R. Martinez St. corner Brias St. Brgy. 11 Nasugbu Batangas</p>
      </div>

      <div class="box wow fadeInUp" data-wow-delay="0.22s">
         <i class="fas fa-clock"></i>
         <h3>Opening Hours</h3>
         <p>10am to 10pm</p>
      </div>

      <div class="box wow fadeInUp" data-wow-delay="0.28s">
         <i class="fa-brands fa-facebook"></i>         
         <h3>facebook</h3>
         <p>Ella's Pizza Nasugbu Branch</p>
      </div>

   </div>

   <div class="credit wow fadeIn" data-wow-delay="0.34s">
      &copy; COPYRIGHT @ 2023 BY <span>Sir MAG'S WebDev Team</span> | ALL RIGHTS RESERVED!
   </div>

</section>
<!-- footer section ends -->

<a href="#" id="backTop" class="back-to-top btn btn-primary text-light animated infinite pulse"><i class="bi bi-arrow-up"></i></a>
</div>


<!-- custom js file link  -->
<!-- <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.9.0/dist/sweetalert2.all.min.js"></script> -->
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>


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
<script src="js/script.js"></script>

<script>
   $(document).ready(function() {
    $('#login-form').submit(function(event) {
        // Prevent the default form submission
        event.preventDefault();

        // Get username and password values
        var email = $('#Aemail').val();
        var password = $('#Apass').val();

        // Make Ajax request
        $.ajax({
            type: 'POST',
            url: 'portal.php',
            data: {
                email: email,
                password: password
            },
            success: function(response) {
                if (response === 'success') {
                  alert('logged in successfully!');
                  location.replace(location.href);
                }else if (response === 'admin'){
                  alert('logged in successfully as admin!');
                  window.location.href = "admin_dashboard.php"
                }
                else {
                    $('#message-div').html('<div class="alert alert-danger px-2 py-4 text-center fs-4" role="alert">Invalid Username or password!<span class="float-end fw-bolder"><a href="#" class="close text-end" data-dismiss="alert" aria-label="close">&times;</a></span></div>');
                }
            }
        });
    });
});

</script>

</body>
</html>


<?php

   if(isset($_SESSION['stat_message'])){
   ?>
   <script>
      swal({
         title: "<?php echo $_SESSION['stat_title']; ?>",
         text: "<?php echo $_SESSION['stat_message']; ?>",
         icon: "<?php echo $_SESSION['stat_icon']; ?>",
         });
   </script>
<?php
   unset($_SESSION['stat_title']);
   unset($_SESSION['stat_icon']);
   unset($_SESSION['stat_message']);
   }else {
      echo " ";
   }

   if(isset($_POST['update_qty'])) {
      ?>
         <script>
            Swal.fire({
               position: 'top',
               icon: 'success',
               title: "<?php echo $_SESSION['stat_message']; ?>",
               showConfirmButton: false,
               timer: 3000
               })
         </script>
      <?php 
      unset($_SESSION['stat_message']);
   }

   if (isset($_SESSION['user_id'])) {
      ?>
         <script>
            let pane = document.querySelector('.panel'); 
            pane.classList.add('close');
         </script>
      <?php
   }

   if(!isset($_SESSION['user_id'])) {
      ?> 
      <script>
         const orderAll = document.getElementById('orderAll');

         orderAll.setAttribute("disabled", "");
      </script>
      <?php
   }


   if (isset($_SESSION['user_id'])) {
      $check_cart = mysqli_query($conn, "SELECT * from `cart` where user_id = $user_id");
      if (mysqli_num_rows($check_cart) == 0) {
         ?>
         <script>
            const orderAll = document.getElementById('orderAll');

            orderAll.setAttribute("disabled", "");
         </script>
         <?php
      }
   }
   

?>