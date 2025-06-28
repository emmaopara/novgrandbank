<?php require_once("connection/connection.php"); 

    function getIpAddress(){
        // whether ip is from the share internet
        if (!empty($_SERVER['HTTP_CLIENT_IP'])){
            $ip = $_SERVER['HTTP_CLIENT_IP'];
        }
        //whether ip is from the proxy
        else if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
        }
        //whether ip is from the remote address
        else {
            $ip = $_SERVER['REMOTE_ADDR'];
        }

        return $ip;
    }
    $ip = getIpAddress();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/styles.css">
    <script src="https://kit.fontawesome.com/346f40ffbc.js" crossorigin="anonymous"></script>

    <title>Sign in - Novgrand</title>
</head>
<body>

    <section class="bodyDiv">

        <div class="divHolder" id="loginId">
                
            <div class="loginDiv2">
                <img src="images\money-3630935_1280.png" alt="novgrand login-page image">
            </div>

            <?php

                session_start();
                if(isset($_SESSION['no_user'])) {
                    echo "<div class='error-message' id='errorMsg'>
                        <div class='errA'>
                            <span>&#x274c;</span>
                        </div>

                        <div class='errB'>
                            <h4>Error! <span id='errIcon' onclick='closeErrorMessage()'>&#10005;</span> </h4>
                            <p> ". $_SESSION['no_user'] ." </p>
                        </div>

                    </div>";
                    unset($_SESSION['no_user']);
                }

                if(isset($_SESSION['wrong_password'])) {
                    echo "<div class='error-message' id='errorMsg'>
                        <div class='errA'>
                            <span>&#x274c;</span>
                        </div>

                        <div class='errB'>
                            <h4>Error! <span id='errIcon' onclick='closeErrorMessage()'>&#10005;</span> </h4>
                            <p> ". $_SESSION['wrong_password'] ." </p>
                        </div>

                    </div>";
                    unset($_SESSION['wrong_password']);
                }

                

            ?>

            <div class="loginDiv">

                <div class="lf_logoholder"><p>Welcome back</p></div>

                <div class="formClass">

                    <form action="auth_login.php" method="POST">

                        <div class="logtext">
                            <h4>Login to your account to access your funds!</h4>
                        </div>

                        
                        <div class="inputfield">

                            <label>Username or Email:</label>
                            <input type="text" name="username" placeholder="Enter username or email address" required>

                        </div>

                        <div class="inputfield">

                            <label>Password:</label>
                            <input type="password" name="password" placeholder="Enter password" id="pwd" required>
                        </div>

                        <div class="showpass">
                            <label><input type="checkbox" onclick="togglePwd()"> Show password</label></div>

                        <div class="submitBtn">
                            <button type="submit" name="login">Login</button>
                        </div>

                    </form>
                </div>

                <div class="mop_div">
                    <a href="#">Forgot password?</a>

                    <a href="signup.php">Create a new account</a>
                </div>
            

            </div>
        </div>

    
    </section>

    <script src="javascript/scripts.js"></script>
</body>
</html>