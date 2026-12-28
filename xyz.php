<?php
session_start ();
session_destroy();
 echo " you have logout from the website ";
    header('location:login.php');
?>