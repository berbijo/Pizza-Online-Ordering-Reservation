<?php

include 'config.php';
session_start();

if(isset($_POST['email'])){

  $email = $_POST['email'];
  $email = filter_var($email, FILTER_SANITIZE_STRING);
  unset($_SESSION['email']);
  $_SESSION['email'] = $email;
  $pass = sha1($_POST['password']);
  $pass = filter_var($pass, FILTER_SANITIZE_STRING);

  $select_admin = "SELECT * FROM `admin`";
  $sql1_run = mysqli_query($conn, $select_admin);
  $data = $sql1_run->fetch_assoc();
  $_SESSION['admin_id'] = $data['id'];

  if ($email == 'admin') {
     if(mysqli_num_rows($sql1_run) > 0){
        $_SESSION['admin_id'] = $data['id'];
        echo "admin";
     }
  }else {
     $select_user = "SELECT * FROM `user` WHERE email = '$email' AND password = '$pass'";
     $sql_run = mysqli_query($conn, $select_user);
     $data = $sql_run->fetch_assoc();

     if(mysqli_num_rows($sql_run) > 0){
        $_SESSION['user_id'] = $data['id'];
        echo "success";
     }
  }  

}

?>