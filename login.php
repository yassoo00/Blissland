
<html >
<head>
  
  <title>BLiss Land</title>
  


  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,700,700i|Montserrat:300,400,500,700" rel="stylesheet">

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
  <link href="img_2/logo.png" rel="icon"> 
</head>

<body style="background-image: url(image/i1.jpg); background-size:100% 100%">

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
    
           
      <form  class="form-inline my-2 my-lg-0 ml-auto" method="POST" action ="login.php" style="font-size: 20px;">
          <fieldset>
   
    
      <input type="email"name="email" placeholder=" E-mail">
      
      
     <input type="password"name="pass" placeholder=" Password">
     
     <input type ="submit"name="login"value="login" style="background-color:#18d26e; color:white; border-style: none; border-radius:3px;">   

     <?php
session_start();



if(isset($_POST['login'])){
  if(isset($_POST['email']) && !empty($_POST['email'])){
    $email=$_POST['email'];
  $_SESSION['email']=$_POST['email'];}
else{
  echo "<br> invalid email <br>";
  }

if(isset($_POST['pass']) && !empty($_POST['pass'])){
        $password=$_POST['pass'];
      }
      else {
        echo "invalid password";
      }
      if($email=="admin@gmail.com"  &&  $password=="admin"){
      $_SESSION['password']=$_POST['pass'];
      header("location:homead.php");}
      else
        {
          echo "<text1 style='+color:red'><br>wrong user name or password </text1>";
        }
        
  
  }
  


?>       
      </fieldset>
    </form>
      </nav><!-- #nav-menu-container -->
    </div>
  </header><!-- #header -->


          
            
            
<img style="width: 400px; height: 400px;position: relative; top: 200px; left: 550px;" src="image/bliss-01.png">




                     
<!--- --->
   <!-- #intro -->
  
  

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

  <!-- Template Main Javascript File -->
  <script src="js/main.js"></script>

</body>
</html>
