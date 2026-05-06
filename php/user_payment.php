<?php 

include 'config.php';
session_start();


if(isset($_SESSION['user_id'])){
  $user_id = $_SESSION['user_id'];
}else{
  $user_id = '';
};

sleep(1);


if(isset($_POST['prove'])){

  $name = $_POST['name'];
  $name = filter_var($name, FILTER_SANITIZE_STRING);
  $order_id = $_GET['pay'];
  $image = $_FILES['image']['name'];
  $image = filter_var($image, FILTER_SANITIZE_STRING);
  $image_size = $_FILES['image']['size'];
  $image_tmp_name = $_FILES['image']['tmp_name'];
  $image_folder = 'proofs/'.$image;

 
  $insert_proof = "INSERT INTO `proof`(name, user_id, order_id, image) VALUES('$name','$user_id', '$order_id', '$image')";
  $sql_run = mysqli_query($conn, $insert_proof);
  move_uploaded_file($image_tmp_name, $image_folder);

  if ($insert_proof) {
    $_SESSION['stat_message'] = "Please wait while we deliver your order!";
    $_SESSION['stat_title'] = "Proof submitted successfully!";
    $_SESSION['stat_icon'] = "success";
    header("Location: index.php");
    exit(0);
    }
 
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

.img-con {
    width: 30%;
    margin: 4rem;
  }

  .inputCon {
    width: 50%;
    padding: 4rem;
  }

  .inputCon .form-control {
    width: 100%;
    margin-block: 2rem;
    font-size: 2rem;
    font-weight: bold;
  }

  form {
    width: 100%;
    padding: 3rem;
  }

  form #button {
    width: 70%;
    padding: 0.6rem;
    font-size: 20px;
    margin-top: 2rem;
  }

  .inputCon .card {
    min-height: 50vh !important;
    font-size: 20px;
  }

  .inputCon .card .card-body {
    display: flex;
    justify-content: center;
    align-items: center;
    flex-direction: column;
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
        <div class="col-md-12 bg-light d-flex">
          <div class="img-con card shadow">
            <img src="uploaded_img/sendTo.png" alt="">
          </div>
          <div class="inputCon">
            <div class="card shadow">
              <div class="card-header bg-success text-light fw-bold">
                <span><i class="fas fa-border-all me-2"></i>Please provide all the details of your proof.</span>
              </div>
              <div class="card-body">
                <form action="" method="post" class="text-center" enctype="multipart/form-data">
                  <p>GCASH NUMBER: <span class="text-primary">09771027584</span></p>
                  <p>ACCOUNT NAME: <span class="text-primary">JOSHUA B.</span></p>
                  <br>
                  <button type="button"  id="popover" class="fas fa-info float-start mb-5 bg-info rounded-circle text-light" style="cursor: pointer; padding: 0.6rem 1rem; font-size: small;"
                  data-bs-container="body" data-html="true" data-triger="hover" data-toggle="popover" title="HOW IT WORKS" data-bs-content="
                  STEP 1: Type your username.
                  STEP 2: uplaod a screenshot of the gcash transaction.
                  STEP 3: Submit Proof.
                  "
                  ></button> 
                  <input type="text" class="form-control" required maxlength="100" placeholder="your name" name="name">
                  <label class="float-start text-primary text-capitalize mb-2" for="imgo">screenshot of the gcash receipt: </label>
                  <input id="imgo" type="file" name="image" accept="image/jpg, image/jpeg, image/png" class="form-control" required>
                  <input type="submit" id="button" value="Submit Proof" class="btn btn-md btn-success" name="prove">
                </form>
              </div>
            </div>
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

<!-- Template Javascript -->
<script src="js/main.js"></script>

<script>


  var popoverTriggerlist = [].slice.call( document.querySelectorAll( '[data-toggle="popover"]' ) );

  var popoverList = popoverTriggerlist.map( function( popoverTrigger )  {
    return new bootstrap.Popover(popoverTrigger);
  });


  
  var debounce = debounce || function (func, wait, immediate) {
	var timeout;
	return function() {
		var context = this, args = arguments;
		var later = function() {
			timeout = null;
			if (!immediate) func.apply(context, args);
		};
		var callNow = immediate && !timeout;
		clearTimeout(timeout);
		timeout = setTimeout(later, wait);
		if (callNow) func.apply(context, args);
	};
};

function hideAll() {
    $("[data-toggle=popover]").each(function () {
        var popover = $(this).data('bs.popover');
        if (popover.tip().is(':visible')) popover.hide();
    });
};


</script>

</body>
</html>