<?php require_once("connection/session.php") ;

    $tran_date = date('d-m-Y');
    $tran_time = date('h:i:s');


?>

<?php

    //getting POST values from the form to make final transfer and update the transaction table

    if (isset($_POST['confirm'])) {

        $transfer_pin = mysqli_real_escape_string($link, $_POST['transfer_pin']);

        $tran_date = mysqli_real_escape_string($link, $_POST['tran_date']);
        $tran_time = mysqli_real_escape_string($link, $_POST['tran_time']);
        $ip = mysqli_real_escape_string($link, $_POST['ip']);
        
        $fee = mysqli_real_escape_string($link, $_POST['fee']);
        $outging_amount = mysqli_real_escape_string($link, $_POST['outging_amount']);

        $receiver_name = mysqli_real_escape_string($link, $_POST['receiver_name']);
        $receiver_acct_number = mysqli_real_escape_string($link, $_POST['receiver_acct_number']);

        $receiver_user_id = mysqli_real_escape_string($link, $_POST['receiver_user_id']);

        $receiver_user_name = mysqli_real_escape_string($link, $_POST['receiver_user_name']);
        
        $receiver_acct_balance = mysqli_real_escape_string($link, $_POST['receiver_acct_balance']);
        
        $senderFinalAmount = $main_acct_balance - $outging_amount - $fee;
        $receiverFinalAmount = $receiver_acct_balance + $outging_amount;

        $rand = random_int(1000, 99999);
        $rand2 = random_int(1, 99);
        $trans_id = $rand . $rand2;
        
        //Verifying the pin matches the database

        if (md5($transfer_pin) === $pword ) {

            //Verifying the senders account balance is enough to make such transfer

            if ($main_acct_balance > $outging_amount + $fee ) {

                //Updating the sender account balance in the users_tb
                $SQL = "UPDATE users_tb SET acct_balance = '$senderFinalAmount' WHERE user_name = '$user_name' ";
                $result = mysqli_query($link, $SQL);
                if ($result) {
                    
                    //Updating the receivers account balance in the user_tb
                    $result4=mysqli_query($link, "UPDATE users_tb SET acct_balance = '$receiverFinalAmount' WHERE user_name = '$receiver_user_name' ");

                    //Inserting new rows for the sender in the transactions_tb
                    $result2 = mysqli_query($link, "INSERT INTO transactions_tb(user_id, sender_full_name, receiver_full_name, trans_amount, trans_type, trans_id_stamp, trans_status, trans_date, trans_time, old_balance, new_balance, ip_address) VALUES('$user_id', '$full_name', '$receiver_name', '$outging_amount', 'Money out', '$trans_id', 'Successful', '$tran_date', '$tran_time', '$main_acct_balance', '$senderFinalAmount', '$ip')") ;

                    //Inserting new row for the receiver in the transactions_tb
                    $result3=mysqli_query($link, "INSERT INTO transactions_tb(user_id, sender_full_name, receiver_full_name, trans_amount, trans_type, trans_id_stamp, trans_status, trans_date, trans_time, old_balance, new_balance, ip_address) VALUES('$receiver_user_id', '$full_name', '$receiver_name', '$outging_amount', 'Money in', '$trans_id', 'Successful', '$tran_date', '$tran_time', '$receiver_acct_balance', '$receiverFinalAmount', '$ip')");

                    /*echo"<div class='success-message' id='successMsg'>
                        <div class='succA'>
                            <span>&#x2714;</span>
                        </div>
                        <div class='succB'>
                            <h4>Error! <span id='succIcon' onclick='closeSuccessMessage()'>&#10005;</span> </h4>
                            <p>Transfer was successfull</p>
                        </div> 

                    </div>";*/

                    $_SESSION['transfer_success'] = "You transfer withdrawal was successful";
                    header("location: dashboard.php");
                    exit();
                }

            }
            else {
                
                $_SESSION['insufficient_funds'] = "Your balance is too low to complete this transaction, try again!";
                header("location: transfer.php");
                
            }

        }
        else {

            $_SESSION['wrong_password'] = "Incorrect pin!";
            header("location: transfer.php");
            
        }
    }



?>

<?php require_once("footer.php"); ?>