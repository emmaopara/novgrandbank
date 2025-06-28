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

    <title>Sign up - Novgrand</title>
</head>
<body>
    
    <?php

        if(isset($_POST['register'])){

            $user_name = mysqli_real_escape_string($link, $_POST['user_name']);

            $email_add = mysqli_real_escape_string($link, $_POST['email_add']);

            $pword = mysqli_real_escape_string($link, $_POST['pword']);
            $enc_pword = (md5($pword));
            
            $ip_address = mysqli_real_escape_string($link, $_POST['ip_address']);
            $phone_no = mysqli_real_escape_string($link, $_POST['phone_no']);

            $assigned_acc_numbers = mysqli_real_escape_string($link, $_POST['assigned_acc_numbers']);
            $acc_number_id = mysqli_real_escape_string($link, $_POST['acc_number_id']);

            $date_Time_Reg = mysqli_real_escape_string($link, $_POST['date_Time_Reg']);

            
            $captcha_answer = mysqli_real_escape_string($link, $_POST['answer']);
            $question = mysqli_real_escape_string($link, $_POST['question']);
            
            //fetching the question and answer table to confirm security question
            $sql2 = "SELECT answers FROM security_tb WHERE recycle = 'False' AND questions = '$question'";
            $results2 = mysqli_query($link, $sql2);
            while($dbrow = mysqli_fetch_assoc($results2)) {
                $real = $dbrow['answers'];
            }
            if ($captcha_answer === $real) {

                if ($user_name && $email_add && $assigned_acc_numbers) {
                    try{

                        $SQL = "INSERT INTO users_tb(user_name, acc_no, email_add, pword, date_reg, ip_address, phone_no) VALUE('$user_name', '$assigned_acc_numbers', '$email_add', '$enc_pword', '$date_Time_Reg', '$ip_address', '$phone_no')";
                        $result = mysqli_query($link, $SQL);

                        if($result){

                            echo"<div class='success-message' id='successMsg'>
                                <div class='succA'>
                                    <span>&#x2714;</span>
                                </div>
                                <div class='succB'>
                                    <h4>Error! <span id='succIcon' onclick='closeSuccessMessage()'>&#10005;</span> </h4>
                                    <p>congrats! regristration completed. <a href='index.php'>Login</a></p>
                                </div> 

                            </div>";

                            $update = mysqli_query($link, "UPDATE account_numbers_tb SET acc_number='$assigned_acc_numbers', status='Unavailable' WHERE acc_number_id='$acc_number_id' AND status='Available' AND recycle='False'");

                        }
                        else{

                            echo"<div class='error-message' id='errorMsg'>
                                <div class='errA'>
                                    <span>&#x274c;</span>
                                </div>

                                <div class='errB'>
                                    <h4>Error! <span id='errIcon' onclick='closeErrorMessage()'>&#10005;</span> </h4>
                                    <p>Registration failed, try again.</p>
                                </div>

                            </div>";
                        }

                    }
                    catch (Exception $e) {

                        echo"<div class='error-message' id='errorMsg'>
                            <div class='errA'>
                                <span>&#x274c;</span>
                            </div>

                            <div class='errB'>
                                <h4>Error! <span id='errIcon' onclick='closeErrorMessage()'>&#10005;</span> </h4>
                                <p>This Username or Email is already regstered.</p>
                            </div>

                        </div>";
                    }
                }

            }
            else {
                session_start();
                $_SESSION['incorrect_answer'] = "Incorrect answer, try again!";
                echo "<div class='error-message' id='errorMsg'>
                    <div class='errA'>
                        <span>&#x274c;</span>
                    </div>

                    <div class='errB'>
                        <h4>Error! <span id='errIcon' onclick='closeErrorMessage()'>&#10005;</span> </h4>
                        <p> ". $_SESSION['incorrect_answer'] ." </p>
                    </div>

                </div>";
                unset($_SESSION['incorrect_answer']);
            }

        }

    ?>


    <section class="bodyDiv">

        <div class="divHolder">
                
            <div class="loginDiv2">
                <img src="images\piggy-bank-illustration-512x378-irrabr8e.png" alt="novgrand login-page image">
            </div>

            <?php
                if(isset($_SESSION['incorrect_answer'])) {
                    
                }
            ?>

            <div class="loginDiv">

                <div class="formClass">

                    <form action="" method="POST">

                        <div class="logtext">
                            <h2>Register a new account</h2>
                        </div>
                        
                        <div class="inputfield">

                            <label>Username:</label>
                            <input type="text" name="user_name" placeholder="Choose a username" required>

                        </div>

                        <div class="inputfield">

                            <label>Email address:</label>
                            <input type="email" name="email_add" placeholder="Enter your email address" required>

                        </div>

                        <div class="inputfield">

                            <label>Phone:</label>
                            <input type="tel" name="phone_no" placeholder="Mobile number" required>

                        </div>


                        <div class="inputfield">

                            <label>Password:</label>
                            <input type="password" name="pword" placeholder="Enter password" id="pwd" required>
                        </div>

                        <div class="showpass"><label><input type="checkbox" onclick="togglePwd()"> Show password</label></div>

                        <div class="inputfield">

                            <?php
                                
                                $sql = "SELECT * FROM security_tb WHERE recycle = 'False' ORDER BY RAND() LIMIT 1";
                                $results = mysqli_query($link, $sql);
                                while($row = mysqli_fetch_assoc($results)) {
                                    $question = $row['questions'];
                                }

                            ?>

                            <label>Security question:</label>
                            <input type="number" name="answer" placeholder="<?php echo"$question = ?"; ?>" min="1" required>
                            <input type="hidden" name="question" value="<?php echo"$question";?>">
                        </div>

                        <?php

                            $regDate = date('jS M, Y');  // Output: 12th Jan, 2025
                            $regTime = date('g:i A');   // Output: 19:58 PM

                            $date_Time_reg = "$regDate @ $regTime";

                            //Retrieving the account number table


                            $SQL = "SELECT * FROM account_numbers_tb WHERE status='Available' AND recycle='False' ORDER BY acc_number_id ASC LIMIT 1";
                            $result = mysqli_query($link, $SQL);
                            while($dbfield = mysqli_fetch_assoc($result)){
                                
                                $acc_number = $dbfield['acc_number'];
                                $acc_number_id = $dbfield['acc_number_id'];

                                $new_acc_number = "$acc_number". $acc_number_id."";

                            }

                        ?>

                        <input type="hidden" name="acc_number_id" value="<?php echo"$acc_number_id";?>">
                        <input type="hidden" name="assigned_acc_numbers" value="<?php echo"$new_acc_number";?>" >
                        <input type="hidden" name="date_Time_Reg" value="<?php echo"$date_Time_reg"; ?>">
                        <input type="hidden" name="ip_address" value="<?php echo"$ip"; ?>">

                        <div class="submitBtn">
                            <button type="submit" name="register">Register</button>
                        </div>

                    </form>
                </div>

                <div class="mop_div">
                    <a href="index.php">Login now</a>
                </div>
            

            </div>
        </div>

        
        <!-- Ends here! -->

    
    </section>








<!--
    <div class='error-message' id='errorMsg'>
        <div class='errA'>
            <span>&#x274c;</span>
        </div>

        <div class='errB'>
            <h4>Error! <span id='errIcon' onclick='closeErrorMessage()'>&#10005;</span> </h4>
            <p>Opps! Password does not match</p>
        </div>

    </div>
    -->

    <!--
    <div class='success-message' id='successMsg'>
        <div class='succA'>
            <span>&#x2714;</span>
        </div>
        <div class='succB'>
            <h4>Error! <span id='succIcon' onclick='closeSuccessMessage()'>&#10005;</span> </h4>
            <p>congrats! regristration completed</p>
        </div> 

    </div> 
    -->



    <script src="javascript/scripts.js">

    </script>
</body>
</html>