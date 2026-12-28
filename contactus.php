<!DOCTYPE html>
<html>
    <head>
    <title>Registration Form</title>
    </head>
        <body>
         <fieldset> 
            <legend>Registration</legend>
            <form method="POST" action="contacatus.php">
            
<label>UserName</label> <input type="text" name="name" placeholder="your name"><br>
<label>E-mail</label> <input type="email" name="email" placeholder="your E-mail"><br>
<label>phone</label> <input type="text" name="phone"><br>
<label>loacation</label> <input type="text" name="location" ><br>
<label>type of waste</label> <input type="text" name="tow"><br>
<label>quantity</label> <input type="text" name="quan"><br>
      
<input type="submit" name="reg" value="register">
             </form>
         </fieldset>
     </body>
</html>












<?php
$conn=mysqli_connect('localhost','root','','conf');
if(isset($conn)){
    if(isset($_POST['name'])&&!empty($_POST['name']))
    $name=$_POST['name'];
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

    if(isset($_POST['tow'])&&!empty($_POST['tow']))
    $tow=$_POST['tow'];
    else
    echo"the type of wastes is required<BR>";

    if(isset($_POST['quan'])&&!empty($_POST['quan']))
    $quan=$_POST['quan'];
    else
    echo"quantity of wastes is required<BR>";


$query="INSERT INTO contactus(name,email,phone,location,type_of_waste,quantity)
        VALUES($name,$email,$phone,$location,$tow,$quan)";
$result=mysqli_query($conn,$query);
if($result)
echo"Thanks for helping enviroment<BR>";
else
echo"check your information<BR>";
}
?>
