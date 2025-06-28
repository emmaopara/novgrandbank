<?php

// Connecting the database
require_once("connection/connection.php");

// Starting the session
session_start();

//checking if any visit to this page is from the login
if (!isset($_POST['login'])) {
    header("location: index.php");
}
else {

    //escaping inputs character
    $form_username = mysqli_real_escape_string($link, $_POST['username']);
    $form_password = mysqli_real_escape_string($link, $_POST['password']);

    //Checking the database for matching information
    $SQL = "SELECT * FROM users_tb WHERE user_name = '$form_username' OR email_add = '$form_username' AND recycle = 'False' ";
    $results = mysqli_query($link, $SQL);
    $count = mysqli_num_rows($results);
    if ($count == 0) {  //verifying the user exists, else kick out
        session_start();
        $_SESSION['no_user'] = "Wrong username or password, try again.";
        header("location: index.php");
        exit;
    }
    else {
        while($result = mysqli_fetch_assoc($results)) {
            $username = $result['user_name'];
            $email_add = $result['email_add'];
            $password = $result['pword'];


            //verifying form password matches database encrypted password
            if ((md5($form_password)) === $password) {
                //start the session for the user
                session_start();
                $_SESSION['USERNAME'] = $username;
                $_SESSION['EMAIL'] = $email_add;
                header("location: dashboard.php");
            }
            else{
                session_start();
                $_SESSION['wrong_password'] = "Wrong username or password, try again.";
                header("location: index.php");
                exit;
            }
        }
    }
    


}




?>