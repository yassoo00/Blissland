
<html>
<head>
    <link rel="stylesheet" href="css/bootstrap.min.css">
<link rel="stylesheet" href="css/bliss.css">
    <script src="js/jquery-3.3.1.min.js"></script>
<script src="js/popper.min.js"></script>

<script src="js/bootstrap.min.js"></script>

    
    
    
    </head>
<body>
    

    
 <div class="background">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <a class="navbar-brand" href="#" style="font-size:30px" ><b>Bliss Land</b></a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>
  <div class="collapse navbar-collapse" id="navbarNav">
    <ul class="navbar-nav ml-auto">
      <li class="nav-item ">
        <a class="nav-link" href="#feedback">Feedback</a>
      </li>
      <li class="nav-item ">
        <a class="nav-link" href="#contact us">Contact Us</a>
      </li>
        <form class="ml-auto" method="POST" action = "<?php echo$_SERVER['PHP_SELF'];?>">
       <input class="btn btn-outline-success my-2 my-sm-0" name="log"  type="submit" value="Log Out" >



       <?php
//****************************************************log out *****************************************************************************/
session_start ();
       if(isset($_POST['log'])){
header('location:xyz.php');
   }
//****************************************************log out *****************************************************************************/

?>
            </form>
    </ul>
  </div>




</nav>

     <br>
<!------------------------------------------------------------------------------------------------------------------------------------------------------------------>
<div style="height:100px;">
    <h4 class="text-center"> welcome admin<h4>


  

   <div style="background-color: beige">
    <h1 style="text-align: center;color: dimgrey">Feedback</h1>
   <section class="feedback" id="feedback">
  
   

             <table class="table table-bordered-auto">
      <thead>
        <tr>
          <th>Id</th>
            <th>Name</th>
          <th>Email</th>
          <th>Comment</th>


          <?php
    //****************************************************feedback *****************************************************************************/
    $conn=mysqli_connect('localhost','root','','conf');

     if($conn){
    $query2="SELECT * FROM feedback";
    $result2=mysqli_query($conn,$query2);
    if($result2){
        while($row=mysqli_fetch_assoc($result2)){

           echo "<tr><td>" . $row['ID'] . " </td>" ;
           echo " <td>".$row['name'] ."</td>";
           echo " <td>".$row['email'] ."</td>";
           echo " <td>" .$row['comment'] . "</td>";
          
          
        }
 //****************************************************feedback *****************************************************************************/

?>

          
         
        </tr>
      </tbody>
    </table> 
         
         
         

      
       </section>
       <br>
        </div>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
  
   <div style="background-color: beige">
      <h1 style="text-align: center;color: dimgrey">Orders</h1>
    <section>
     <div class="container" id="contact us">
        <div class="row">
        <div class="table-responsive">





    <table class="table table-bordered">
      <thead>
        <tr>
          <th>Name</th>
          <th>Adress</th>
          <th>Email</th>
          <th>Phone</th>
          <th>time&date</th>
          <th>Quantity</th>
          <th>price</th>
          
  <?php
//****************************************************cantact *****************************************************************************/

$query2="SELECT * FROM contactus";
       $result2=mysqli_query($conn,$query2);
       if($result2){
           while($row=mysqli_fetch_assoc($result2)){

              echo "<tr><td>" . $row['name'] . " </td>" ;
              echo " <td>".$row['location'] ."</td>";
              echo " <td>" .$row['phone'] . "</td>";
              echo " <td>" . $row['email'] . "</td>";
              echo " <td>" . $row['datetime'] . "</td>";
              echo " <td>" . $row['quantity'] . "</td>";
              echo " <td>" . $row['price'] . "</td>";

           }

         }
       }
     }
//****************************************************contact *****************************************************************************/

?>

        
           
        </tr>
      </tbody>
    </table> 
         
         
         
         
         
         
         
         
         
         
         </div>
        </div>
        </div>
     </section>
     </div>
     <br>
            </div>





      </tbody>
    </table> 

</body>
</html>

