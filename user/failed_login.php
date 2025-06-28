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



    <div class="loginDiv">

        <div class="lf_logoholder"><a href="index.php"><img src="icons/Novgrand Logo.png"></a></div>

        <form action="auth_login.php" method="POST">

            <div class="logtext">
                <h2>Account Login</h2>

                <p>Login to your account to access your funds!</p>
            </div>

            <div class="failed_login_message">
                Wrong Username or Password, please try again!
            </div>
            <div class="inputfield">

                <label>Username:</label>
                <input type="text" name="username" placeholder="Enter username">

            </div>


            <div class="inputfield">

                <label>Password:</label>
                <input type="password" name="password" placeholder="Enter password">
            </div>

            
            <div class="showpass"><label><input type="checkbox"> Show password</label></div>

            <button type="submit" name="login">Login now</button>

            <div class="mop_div">
                <a href="#">Forgot password?</a>

                <a href="register.php">Create a new account</a>
            </div>


        </form>
        

    </div>








</body>
</html>