<?php
session_start(); //start session

//destroyed all session data
session_destroy();

//Redirect to the login page
header("Location: login.php");
exit();
?>