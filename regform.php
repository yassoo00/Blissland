<!doctype html>
<html>
    <head>
        <title>web site</title>
        </head>
<body>
    <fieldset>
        <legend>Registration form</legend>
    <form method="POST" action = "<?php echo$_SERVER['PHP_SELF'];?>">
        <pre>
     <label><b>name</b></label>
     <input type="text"name="uname" placeholder="please  type your name">
        </pre>
      <pre>
      <label><b>email</b></label>
      <input type="email"name="email" placeholder="please  type your e-mail">
      </pre>
      <pre>
     <label><b>phone</b></label>
     <input type="varchar"name="phone" placeholder="please  type your number">
        </pre>
         <pre>
     <label><b>location</b></label>
     <input type="text"name="location" placeholder="please  type your location">
        </pre>
         <pre>
     <label><b>type of waste</b></label>
     <input type="text"name="typeofwaste" placeholder="please  type your type of waste">
        </pre> 
        <pre>
     <label><b>quan</b></label>
     <input type="interger"name="quan" placeholder="please  type your quan">
        </pre>
         <pre>
     <input type ="submit"name="reg"value="Registration">
     </pre>
     </form>
     </fieldset>
     </body>  
    <html>

<?php
//---------------------------------------------------------------------------------------------------------------------------------------------------------------------------
$conn=mysqli_connect('localhost','root','','conf');


if(isset($_POST['reg'])){
    if(isset($_POST['uname'])&&!empty($_POST['uname']))
    $name=$_POST['uname'];
    else
    echo"your name is required<BR>";

    if(isset($_POST['email'])&&!empty($_POST['email']))
    $email=$_POST['email'];
    else
    echo"your email is required<BR>";

    if(isset($_POST['phone'])&&!empty($_POST['phone']))
    $phone=$_POST['phone'];
    else
    echo"your phone is required<BR>";

    if(isset($_POST['location'])&&!empty($_POST['location']))
    $location=$_POST['location'];
    else
    echo"your location is required<BR>";

    if(isset($_POST['typeofwaste'])&&!empty($_POST['typeofwaste']))
    $tow=$_POST['typeofwaste'];
    else
    echo"the type of wastes is required<BR>";

    if(isset($_POST['quan'])&&!empty($_POST['quan']))
    $quan=$_POST['quan'];
    if(isset($_POST['quan']) && !empty($_POST['quan'])){
                $quan=$_POST['quan'];            
                  if($quan > 0 && $quan < 10){
                
                  }
                  elseif($quan >= 10 && $quan < 20 ){
                 
                    $quan+=1;
             
              }
      
                  elseif($quan >= 20 && $quan < 30){
               
                      $quan+=2;
             
          }
      
                  elseif($quan >= 30 && $quan < 40 ){
                    
                    $quan+=3;
                    
          
        }
      
      
      
                  elseif($quan >= 40 && $quan < 50 ){
                    
                      $quan+=4;
                    
    
    }
      
      
                  else {
                      $quan+=5;
                    
               
                  }
                }
    else
    echo"quantity of wastes is required<BR>";
      
    
            
              
  }
if(!empty($name) && !empty($location) && !empty($email) && !empty($phone) && !empty($tow)&& !empty($quan)){
$query="INSERT INTO contactus( name , location , email , phone , type_of_waste , quantity )
    VALUES ('$name','$location','$email','$phone','$tow','$quan')";
$result=mysqli_query($conn,$query);
if($result){
echo"Thanks for helping enviroment<BR>";}
else{
echo"check your information<BR>";}
}

?>
