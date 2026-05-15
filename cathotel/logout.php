<?php
// initialise the session
session_start();

//Unset all of the session variables
$_SESSION = array();

//Destroy the sessionsession_destroy();

//redirect to login page
header("location: login.php");
exit;
?>