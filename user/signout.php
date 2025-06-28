<?php 

// Always start the session for every page

session_start();

//Now destroy both session variables and destroy session

session_unset();    // removes all session variables
session_destroy();  // destroy the session


// Then redirect user back to login page

header('location: index.php');















?>