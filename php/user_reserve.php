<?php 

include 'config.php';
session_start();


if(isset($_SESSION['user_id'])){
  $user_id = $_SESSION['user_id'];
}else{
  $user_id = '';
};

if (isset($_POST['addorder'])) {
  $pizza = $_POST['name'];
  $total_price = 0;
  $qty = $_POST['qty'];

  $check = mysqli_query($conn, "SELECT * from `reserve_food` where name = '$pizza' AND user_id = '$user_id'");

  if(mysqli_num_rows($check) > 0) {
    $_SESSION['message'] = "Pizza is already reserved!";
    $_SESSION['status'] = "alert-warning";
    header("Location: user_reserve.php");
    exit(0);
  }
  else if ($pizza == "") {
    $_SESSION['message'] = "No Pizza Selected.";
    $_SESSION['status'] = "alert-warning";
    header("Location: user_reserve.php");
    exit(0);
  }
  else {
    $select = mysqli_query($conn, "SELECT * from `products` where name = '$pizza'");
    $fetch = $select->fetch_assoc();
    $price = ($fetch['price'] * $qty);

    $addOrder = mysqli_query($conn, "INSERT INTO `reserve_food`(user_id, name, qty, total_price) VALUES('$user_id', '$pizza', '$qty', '$price')");

    if ($addOrder) {
      $_SESSION['message'] = "Pizza added!";
      $_SESSION['status'] = "alert-success";
      header("Location: user_reserve.php");
      exit(0);
    }else {
      echo "Magkape ka muna";
    }
   }
  }



if (isset($_GET['remove'])) {
  $orderID = $_GET['remove'];
  $cancel_order = mysqli_query($conn, "DELETE from `reserve_food` where food_id = $orderID");
  $_SESSION['message'] = "Pizza Removed!";
  $_SESSION['status'] = "alert-info";
  header("Location: user_reserve.php");
  exit(0);
}


if(isset($_POST['visitors'])) {

  $order[] = ""; 
  $getOrders = mysqli_query($conn, "SELECT * FROM `reserve_food` where user_id = '$user_id'");

  while ($orders = $getOrders->fetch_assoc()) {
    $order[] = ''.$orders['name'].', ';
    $totalOrder = implode($order);
  }

  unset($_SESSION['totalOrder']);
  $_SESSION['totalOrder'] = $totalOrder;
  
  $vist_count = $_POST['visitors'];
  $res_date = $_POST['reserve_date'];
  $prefer = $_POST['preference'];
  $total_price = $_POST['total_price'];
  unset($_SESSION['total_price']);
  $_SESSION['total_price'] = $total_price;

  $sel_name = mysqli_query($conn, "SELECT * from `user` where id = '$user_id'");
  $nim = $sel_name->fetch_assoc();
  $name = $nim['name'];

  if ($res_date == '' || !isset($totalOrder)) {
    $_SESSION['message'] = "Please provide all the important details about the reservation esp. orders, date-time";
    $_SESSION['status'] = "alert-danger";
    header("Location: user_reserve.php");
    exit(0);
  } else {
    $sql = mysqli_query($conn, "INSERT INTO `reservation_details`(user_id, reservee, reserved_order, visitor_count, reservation_datetime, preference, total_price, status) VALUES('$user_id', '$name', '$totalOrder', '$vist_count', '$res_date', '$prefer', '$total_price', 'Queued')") ;
    if ($sql) {
      $_SESSION['message'] = "Reservation Queued! please confirm by pressing the 'Confirm Reservation' button";
      $_SESSION['status'] = "alert-info";
      header("Location: user_reserve.php");
      exit(0);
    } 
    else {
      echo "Soemthing isnt right!";
    }
  }

  
}

if (isset($_POST['confirmRes'])) {
  $email = $_SESSION['email'];
  $totalOrder = $_SESSION['totalOrder'];
  $total_price = $_SESSION['total_price'];

  $commitRes = mysqli_query($conn, "UPDATE `reservation_details` SET status = 'pending' where user_id = '$user_id' AND status = 'Queued'");
  $delCart = mysqli_query($conn, "DELETE FROM `reserve_food` where user_id = '$user_id'");
  $reservee = mysqli_query($conn, "SELECT * FROM `user` where id = '$user_id'");
  $res_vee = $reservee->fetch_assoc();
  $name = $res_vee['name'];
  $addLog = mysqli_query($conn, "INSERT into `logs`(user_id, customer_name, customer_email, order_info, total_price, type) VALUES('$user_id', '$name', '$email', '$totalOrder', '$total_price', 'reservation')");

  if ($commitRes && $delCart) {
    $_SESSION['stat_title'] = "Reservation submitted successfully!";
    $_SESSION['stat_icon'] = "success";
    $_SESSION['stat_message'] = "Thank you! please wait for the reservation confirmation.";
    header('location:user_reserve.php');
    exit(0);
  }else {
    echo "Bro something wen't wrong what happened to you : <<<";
  }
}else if (isset($_POST['cancelRes'])) {
  $cancel = mysqli_query($conn, "UPDATE `reservation_details` set status = 'cancelled' where user_id = '$user_id' AND status = 'pending'");

  if($cancel) {
    $_SESSION['stat_title'] = "Reservation cancelled!";
    $_SESSION['stat_icon'] = "info";
    $_SESSION['stat_message'] = "Were sorry you need to cancel it, you are always welcome to reserve again.";
    header('location:user_reserve.php');
    exit(0);
  }else {
    echo "May mali ka pare pano ba yan";
  }
}



if (isset($_GET['cancel'])) {
  $res_id = $_GET['cancel'];
  $cancel = mysqli_query($conn, "UPDATE `reservation_details` set status = 'cancelled' where user_id = '$user_id' AND status = 'pending'");
  $_SESSION['stat_message'] = "Reservation Cancelled Successfully!";
  $_SESSION['stat_title'] = "Cancelled";
  $_SESSION['stat_icon'] = "info";
  header("Location: user_reserve.php");
  exit(0);
}


?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ella's Pizza > Reservation</title>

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

<!-- flatpickr po ito -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<link rel="stylesheet" type="text/css" href="https://npmcdn.com/flatpickr/dist/themes/material_green.css">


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

.rowCon {
  height: auto;
  max-width: 90vw;
  margin-inline: auto !important;
  padding: 2rem;
  background-color: white;
}

.rowCon > div {
  border: 1px solid white;
}


.rowCon h1,
.rowCon h2,
.rowCon h3 {
  letter-spacing: -0.7px;
  font-family: inherit !important;
  text-align: center;
  margin-top: 0.5em;
  color: #00B074;
}

.grid-con {
  display: grid;
  grid-template-columns: repeat(auto-fit, 12rem);
  gap: 0.2rem;
  align-items: flex-start;
  justify-content: center;
  width: 100%;
  height: 600px;
  border: 2px solid green;
  margin: auto;
  overflow: auto;
  background-color : inherit;
  gap: 2rem;
  border: none;
  direction: rtl;
}

.grid-con::-webkit-scrollbar{
  width: 0.2rem !important;
}

.menu-box {
  background-color: inherit;
  border-radius: .5rem;
}

.menu-box > div {
  border: none;
  font-size: 1.45em !important;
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

.colMenu {
  max-height: 652.5px;
}

.colFood {
  height: 100%;
}

.colRes {
  padding-top: 3rem !important;
}

.rowFood {
  height: 100% !important;
}

.rowFood > div {
  height: 100%;
  padding: 1.4rem;
}

.card-footer{
  font: 1.3em bold green !important;
  font-family: inherit !important;
}

.rowFood table {
  font-size: 1.3em !important;
}

.modal-notify .modal-header {
    border-radius: 3px 3px 0 0;
}
.modal-notify .modal-content {
    border-radius: 3px;
}

.modal-fade {
  display: flex;
  justify-content: center;
  align-items:center;
}

.modal-content {
  font-size: 2em !important;
}

.popover-header {
  font-size: 15px;
  background-color: #1cb178;
  color: white;
}

.popover-body {
    font-size: 16px;
}
.popover {
white-space: pre-line;    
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
   <div id="res-btn" class="fas fa-vote-yea position-relative">
    <?php
      $checkRes = mysqli_query($conn, "SELECT * FROM `reservation_details` where user_id = '$user_id' AND status != 'completed' AND status != 'cancelled'");

      if (mysqli_num_rows($checkRes) > 0) {
        echo "<span class='fs-5 position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger'>1</span>";
      }

    ?>
   </div>
      <?php
         $select_name = "SELECT * FROM `user` WHERE id = '$user_id'";
         $sql_run = mysqli_query($conn, $select_name);
         $name = $sql_run->fetch_assoc();

         if (isset($name)){?>
          <div class="fas fa-user"><span><?php echo $name['name'];  ?></span></div>
          <?php
         }else {?>
         <div class="fas fa-user"><span></span></div>
          <?php
         }
      ?>
   </div>
</section>
</header>
<!-- header section ends -->



<!-- Orders Side section Start -->
<div class="backdrop3">

   <div class="my-reservation">

   <section>

      <div id="close-res"><span><i class="fas fa-times"></i></span></div>

      <h3 class="title"> Reservations </h3>

      <?php
         $select_res = "SELECT * FROM `reservation_details` WHERE user_id = '$user_id' order by placed_on DESC";
         $sql_run = mysqli_query($conn, $select_res);

         if(mysqli_num_rows($sql_run) > 0){
            while($fetch_res =  $sql_run->fetch_assoc()){
      ?>
      <div class="box">
         <p> Reserved on : <span><?= $fetch_res['placed_on']; ?></span> </p>
         <p> Reservation ID : <span>00<?= $fetch_res['reservation_id']; ?></span> </p>
         <p> Orders : <span><?= $fetch_res['reserved_order']; ?></span> </p>
         <p> Visitor count : <span><?= $fetch_res['visitor_count']; ?></span> </p>
         <p> Reservation Datetime : <span><?= $fetch_res['reservation_datetime']; ?></span> </p>
         <p> Total Price : <span>₱<?= $fetch_res['total_price']; ?>.00</span> </p>
         <p> Reservation Status : <span style="color:<?php if($fetch_res['status'] == 'pending' || $fetch_res['status'] == 'Queued'){ echo 'orange'; }elseif($fetch_res['status'] == 'cancelled'){ echo 'red'; }else{ echo 'green'; }; ?>"><?= $fetch_res['status']; ?></span> </p>
         <?php 
         if ($fetch_res['status'] != 'pending') {
            ?>
            <a href="user_reserve.php?cancel=<?= $fetch_res['reservation_id']; ?>" style="display: none !important;" onclick="return confirm('Cancel this reservation?');" id="cancelTO" class="btn btn-danger btn-lg cancelBtn">Cancel Reservation</a>
            <?php
         }else { ?>
            <a href="user_reserve.php?cancel=<?= $fetch_res['reservation_id']; ?>" onclick="return confirm('Cancel this reservation?');" id="cancelTO" class="btn btn-danger btn-lg cancelBtn">Cancel reservation</a>
            <?php
         }
         ?>
      </div>
      <?php
         }
      }else{
         echo '<p class="empty">No reservation added.</p>';
      }
      ?>

   </section>

   </div>

</div>
<!-- Orders Side Section Ends -->




<div class="modal fade" id="orangeModalSubscription" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
  aria-hidden="true">
  <div class="modal-dialog modal-notify modal-warning" role="document">
    <!--Content-->
    <div class="modal-content" style="border-radius: 20px; overflow: hidden;">
      <!--Header-->
      <div class="modal-header mb-3 text-center bg-primary">
        <h1 style="letter-spacing:-1px;" class="fw-bold modal-title white-text w-100 font-weight-bold py-4">Confirm Reservation?</h1>
        <button type="button" class="bg-transparent" data-dismiss="modal" aria-label="Close">
          <i class="fas fa-close"></i>
        </button>
      </div>

      <!--Body-->
      <div class="modal-body fs-4 px-4">
        <form action="" method="post">
          <?php

            $selectRes = mysqli_query($conn, "SELECT * FROM `reservation_details` where user_id = '$user_id' and status = 'Queued'");
            $get1 = $selectRes->fetch_assoc();

          ?>
          <div class="md-form mb-3 d-flex justify-content-between">
            <p>Reservation ID : </p>
            <span class="" style="margin-right: 10px;">00<?php echo $get1['reservation_id']; ?></span>
          </div>
          <hr class="text-success">
          <br>
          <div class="md-form mb-3 d-flex justify-content-between">
            <p>Pizza/s : </p>
            <span class="teal-500"><?php echo $get1['reserved_order']; ?></span>
          </div>
          <hr class="text-success">
          <br>
          <div class="md-form mb-3 d-flex justify-content-between">
            <p>Visitor count : </p>
            <span class="" style="margin-right: 10px;"><?php echo $get1['visitor_count']; ?></span>
          </div>
          <hr class="text-success">
          <br>
          <div class="md-form mb-3 d-flex justify-content-between">
            <p>Date & Time : </p>
            <span class="">(<?php echo $get1['reservation_datetime']; ?>)</span>
          </div>
          <hr class="text-success">
          <br>
          <div class="md-form mb-3 d-flex justify-content-between">
            <p>Total Price : </p>
            <span class=""><small class="text-muted">PHP </small><?php echo $get1['total_price']; ?>.00</span>
          </div>
          <hr class="text-success">
          <br>
      </div>
        
      <!--Footer-->
      <div class="modal-footer justify-content-center py-4">
        <button type="submit" name="cancelRes" class="btn btn-outline-danger btn-lg my-3 waves-effect fw-bold fs-3" style="margin-right: 2rem !important;">Cancel <i class="fas fa-cancel ml-1"></i></button>
        <button type="submit" name="confirmRes" class="btn btn-outline-success btn-lg my-3 waves-effect fw-bold fs-3">Confirm <i class="fas fa-paper-plane ml-1"></i></button>
      </div>
     </div>
    </form>
    <!--/.Content-->
  </div>
</div>






<div class="container-fluid">
  <div class="row rowCon">
    <div class="col-md-4 colMenu" style="background-color: #f5f5f5;">    
      <h1 class="mb-3">Menu</h1>
      <div class="grid-con">
      <?php 

      $sql = "SELECT * FROM `products`";
      $sql_run = mysqli_query($conn, $sql);

      while ($get = $sql_run->fetch_assoc()) {  
        ?>
        <div class="menu-box">
          <img src="./uploaded_img/<?php echo $get['image']; ?>" alt="">
          <div class="pizza-name img-thumbnail img-fluid">PHP <?php echo $get['price']; ?></div>
          <div class="pizza-name img-thumbnail img-fluid"><?php echo $get['name']; ?></div>
        </div>
        <?php
      }
      ?>
      </div>
  </div>
  <div class="col-md-8 colFood border px-4">
    <button type="button"  id="popover" class="fas fa-info mt-3 float-start bg-info rounded-circle text-light" style="cursor: pointer; padding: 0.6rem 1rem; font-size: small;"
      data-bs-container="body" data-html="true" data-triger="hover" data-toggle="popover" title="HOW RESERVATION WORKS" data-bs-content="
      STEP 1: First, add all the pizzas u want to reserved and specify it's quantity.
      STEP 2: Then, fill up all the aside detail like # of visitors, date and notes.
      STEP 3: Lastly, confirm your reservation by pressing confirm 2 times.
      "
      ></button> 
    <h1>Manage Reservation</h1>
    <?php 

      if(isset($_SESSION['message'])) {
        ?>
          <div class="alert <?php echo $_SESSION['status']; ?> text-center fs-3" role="alert"><?=$_SESSION['message']?><span class="float-end fw-bolder"><a href="" class="close text-end" data-dismiss="alert" aria-label="close">&times;</a></span>
          </div>
        <?php
        unset($_SESSION['message']);
        unset($_SESSION['status']);
      }

      ?>
    <div class="row rowFood px-3 border border-primary" style="height: 35vh;">
      <div class="col-md-4 colRes mb-4 mt-2">
        <form action="" method="post">
        <div class="inputBox d-flex mb-5">
              <div class="form-floating flex-fill">
                <select name="name" class="form-select">
                  <option value="">Choose Pizza to reserve</option>
                  <?php
                    $sql = mysqli_query($conn, "SELECT * from `products`");

                    while($get = $sql->fetch_assoc()) {
                      ?>
                        <option value="<?php echo $get['name']; ?>"><?php echo $get['name']; ?></option>
                      <?php
                    }
                  ?>
                </select>
              </div>
            </div>
            <div class="inputBox d-flex mb-5">
              <div class="form-floating flex-fill">
                <input type="number" name="qty" id="qty" required class="form-control qty" required placeholder="quantity" min="1" max="10" onkeypress="if(this.value.length == 2) return false;" value="1">
                <label for="qty">Quantity</label>
              </div>
            </div>
            <br>
            <div style="display: flex; justify-content: center;">
              <button type="submit" name="addorder" id="bitien" style="font-size: 15px; margin-bottom: 1em; width: 70%; height: 2.7em; border-radius: 50px;" class="btn btn-success">Add Pizza</button>
            </div>
        </form>
      </div>
      <div class="col-md-8 mt-2">
          <form action="" method="post" id="resform">
          <div class="form-floating flex-fill">
            <input type="number" name="visitors" class="form-control qty mt-4" required placeholder="num_visitors" min="1" max="10" onkeypress="if(this.value.length == 2) return false;" value="1">
            <label for="visitors">Number of visitors</label>
          </div>
          <div class="form-floating flex-fill">
            <input type="datetime-local" name="reserve_date" id="res_date" class="form-control mt-5" required placeholder="Select Date and time">
            <label for="res_date">Reservation Date & Time</label>
          </div>
          <div class="form-group mt-4">
            <label for="message-text" class="col-form-label fs-5">Preference or suggestions on the visit <small class="text-secondary text-muted">(optional)</small></label>
            <textarea class="form-control border border-primary border-2" name="preference" style="font-size: 13px !important;
              border-radius: 4px;" rows="4" id="message-text"></textarea>
          </div>
          <?php
            $grand_total = 0;

            if ($user_id) {
              $sql = mysqli_query($conn, "SELECT * from `reserve_food` where user_id = $user_id");
              while ($get = $sql->fetch_assoc()) {
                $grand_total += $get['total_price'];
              }
            }
          ?>
          <input type="hidden" value="<?php echo $grand_total; ?>" name="total_price">
          </form> 
        </div>
      
    </div>
    <div class="row rowTab mt-5">
      <div class="col-md-12 colTab fs-4" style="min-height: 35vh;">
        <div class="card border-primary">
            <div class="card-body">
              <table class="table table-hover table-striped text-center">
                <thead style="background-color: #00ac6ac0; color: white;">
                  <td>Pizza</td>
                  <td>Quantity</td>
                  <td>Subtotal</td>
                  <td>Remove</td>
                </thead>
                <tbody>
                  <?php
                    // $grand_total = 0;
                    if ($user_id){
                      $sql = mysqli_query($conn, "SELECT * from `reserve_food` where user_id = $user_id order by food_id DESC");
                      while ($get = $sql->fetch_assoc()){
                      ?>
                        <tr>
                          <td><?php echo $get['name']; ?></td>
                          <td><?php echo $get['qty']; ?></td>
                          <td><?php echo $get['total_price']; ?></td>
                          <td><a href="user_reserve.php?remove=<?php echo $get['food_id']; ?>" onclick="return confirm('Remove reserved pizza?');" class="btn btn-danger btn-sm fw-bolder">&nbsp;&nbsp;--&nbsp;&nbsp;</a></td>
                        </tr>
                      <?php
                      // $grand_total += $get['total_price'];
                    }
                    }
                  ?>
                </tbody>
              </table>
            </div>
            <div class="card-footer px-5 text-muted d-flex justify-content-between">
            <p>Grand Total:</p>
            <p id="total_price"><small class="text-muted">PHP </small><?php echo $grand_total ?>.00</p>
        </div>
      </div>
        <div class="text-center">
        <button type="submit" form="resform" name="reserve" class="total_price btn btn-lg btn-outline-success mt-4 mb-4 fs-3 fw-bold" id="conf_submit" data-toggle="modal" data-target="#orangeModalSubscription" style="font-size: 15px; margin-top:2rem !important; width: 25%; height: 3em; border-radius: 50px;">Reserve</button>
        <button id="conf_res" class="btn btn-lg btn-success mt-4 mb-4 fs-3 fw-bold" data-toggle="modal" data-target="#orangeModalSubscription" style="font-size: 15px; width: 40%; height: 3em; border-radius: 50px; margin-left: 2rem; margin-top:2rem !important;">Confirm Reservation</button>
        </div>
      </div>
    </div>
  </div>
  </div>
</div>



<!-- custom js file link  -->
<!-- <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.9.0/dist/sweetalert2.all.min.js"></script> -->
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>



<!-- JavaScript Libraries -->
<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="css/lib/wow/wow.min.js"></script>

<!-- Template Javascript -->
<script src="js/main.js"></script>

<!-- flatpickr -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<script>

  const config = {
    enableTime: true,
    dateFormat: "Y-m-d H:i",
    altInput: true,
    altFormat: "F j, Y  (h:S  K)",
    minDate: "today"
  };
  flatpickr.formatDate(new Date(), "F j, Y  (h:S  K) ")
  flatpickr("input[type=datetime-local]", config);

  var popoverTriggerlist = [].slice.call( document.querySelectorAll( '[data-toggle="popover"]' ) );

  var popoverList = popoverTriggerlist.map( function( popoverTrigger )  {
    return new bootstrap.Popover(popoverTrigger);
  });


  const myRes = document.querySelector('.my-reservation');
  const body = document.querySelector('body');
  const backdrop3 = document.querySelector('.backdrop3');

  document.querySelector('#res-btn').onclick = () =>{
   myRes.classList.add('active');
   backdrop3.classList.add('active');
   body.classList.add('noScroll');
}

document.querySelector('#close-res').onclick = () =>{
   myRes.classList.remove('active');
   backdrop3.classList.remove('active');
   body.classList.remove('noScroll');
}



</script>

</body>
</html>

<?php

if(!isset($_SESSION['user_id'])) {
  ?> 
  <script>
     const button1 = document.getElementById('bitien');
     const button2 = document.getElementById('conf_submit');
     const button3 = document.getElementById('conf_res');

     button1.setAttribute("disabled", "");
     button2.setAttribute("disabled", "");
     button3.setAttribute("disabled", "");
  </script>
  <?php
}

$select_res = mysqli_query($conn ,"SELECT * FROM reservation_details where user_id = $user_id");
$determiner = 0;

while($fetch = $select_res->fetch_assoc()) {
  if ($fetch['status'] == 'completed' || $fetch['status'] == 'cancelled') {
    $determiner = 0;
  }
  elseif ($fetch['status'] == 'Queued') {
    $determiner = 1;
  }
  elseif ($fetch['status'] == 'appointed' || $fetch['status'] == 'pending') {
    $determiner = 2;
  }
}

if ($determiner == 1) {
  ?>
    <script>
      const confSub = document.getElementById('conf_submit');
      const button1 = document.getElementById('bitien');
      
      button1.setAttribute("disabled", "");
      confSub.style.display="none";
    </script>
  <?php
} 

if ($determiner == 2) {
  ?>
    <script>
      const but1 = document.getElementById('conf_submit');
      const but2 = document.getElementById('conf_res');
      const button1 = document.getElementById('bitien');

      button1.setAttribute("disabled", "");
      but1.setAttribute("disabled", "");
      but2.setAttribute("disabled", "");
    </script>
  <?php
}

if ($determiner == 0) {
  ?>
    <script>
      const confRes = document.getElementById('conf_res');

      confRes.style.display="none";
    </script>
  <?php
}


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

?>
