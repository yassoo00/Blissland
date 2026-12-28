<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>BLiss Land</title>
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <meta content="" name="keywords">
  <meta content="" name="description">

 <a href="logo.png " rel="icon"></a>


  <!-- Bootstrap CSS File -->
  <link href="lib/bootstrap/css/bootstrap.min.css" rel="stylesheet">

  <!-- Libraries CSS Files -->
  <link href="lib/font-awesome/css/font-awesome.min.css" rel="stylesheet">
  <link href="lib/animate/animate.min.css" rel="stylesheet">
  <link href="lib/ionicons/css/ionicons.min.css" rel="stylesheet">
  <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
  <link href="lib/lightbox/css/lightbox.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/animate.css">

  <!-- Main Stylesheet File -->
  <link href="css/style.css" rel="stylesheet">

</head>

<body>

  <!--==========================
    Header
  ============================-->
  <header id="header" style="background-color: black;">
    <div class="container-fluid">

      <div id="logo" class="pull-left">
        <h1><a href="#intro" class="scrollto">Bliss Land</a></h1>
        <!-- Uncomment below if you prefer to use an image logo -->
        <!-- <a href="#intro"><img src="img/logo.png" alt="" title="" /></a>-->
      </div>






      <nav id="nav-menu-container">
       <form class="form-inline my-2 my-lg-0 ml-auto">
     <input class="form-control mr-sm-2" name="email" type="Email" placeholder="E_mail" aria-label="Email">
      <input class="form-control mr-sm-2" name="pass" type="Password" placeholder="Password" aria-label="Password">
     <a href="homead.php"> <button class="btn btn-outline-success my-2 my-sm-0" name="login"  type="submit"  >Log In</button></a>
    </form>
      </nav><!-- #nav-menu-container -->
    </div>







  </header><!-- #header -->
<section id="intro">
    <div class="intro-container">
      <div id="introCarousel" class="carousel  slide carousel-fade" data-ride="carousel">
        <div class="carousel-inner" role="listbox">

          <div class="carousel-item active">
            <div class="carousel-background"><img src="image/i1.jpg" alt=""></div>
              <img src="image/bliss-01.png" style="width: 400px; height: 400px;position: relative; top: 200px; left: 550px;">
              
          </div>

    
           
        </div>

       

      </div>
    </div>
  </section><!-- #intro -->
  
  

  <!-- JavaScript Libraries -->
  <script src="lib/jquery/jquery.min.js"></script>
  <script src="lib/jquery/jquery-migrate.min.js"></script>
  <script src="lib/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="lib/easing/easing.min.js"></script>
  <script src="lib/superfish/hoverIntent.js"></script>
  <script src="lib/superfish/superfish.min.js"></script>
  <script src="lib/wow/wow.min.js"></script>
  <script src="lib/waypoints/waypoints.min.js"></script>
  <script src="lib/counterup/counterup.min.js"></script>
  <script src="lib/owlcarousel/owl.carousel.min.js"></script>
  <script src="lib/isotope/isotope.pkgd.min.js"></script>
  <script src="lib/lightbox/js/lightbox.min.js"></script>
  <script src="lib/touchSwipe/jquery.touchSwipe.min.js"></script>
    <script src="js/jquery.lettering.js"></script>
        <script src="js/jquery.textillate.js"></script>
  <!-- Contact Form JavaScript File -->
  <script src="contactform/contactform.js"></script>

  <!--  Main Javascript File -->
  <script src="js/main.js"></script>

</body>
</html>



<?php
session_start();



if(isset($_POST['login'])){
  if(isset($_POST['email']) && !empty($_POST['email'])){
  $email=$_POST['email'];
  //$email=="blissland@gmail.com";
  $_SESSION['email']=$_POST['email'];}
else{
  echo "<br> invalid email <br>";
  }

  if(isset($_POST['pass']) && !empty($_POST['pass'])){
      if(strlen($_POST['pass']) < 8){
        echo"pasword should more than 8 characters <br>";
      }
      else
      $password=$_POST['pass'];
      //$password=="277vnpth";
      $_SESSION['password']=$_POST['pass'];
      header("location:bls\bliss land\adminhome.html");

    }    
    else
    echo"<br> invaild password <br>";
  
}


?>  