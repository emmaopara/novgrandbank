<?php

$dbname = 'novgrandbank_db';
$dbuser = 'root';
$dbhost = 'localhost';
$dbpassword = '';

$link = new mysqli($dbhost, $dbuser, $dbpassword, $dbname);

if ($link->connect_error) {
    die ("Connection Failed!" . $link->connect_error);
}

?>
<?php

    

    // Fetched the POST values from transfer.php page

    if (isset($_POST['transfer'])) {
        $receiver_acct_number = mysqli_real_escape_string($link, $_POST['receiver_acct_number']);
        $outging_amount = mysqli_real_escape_string($link, $_POST['receiver_amount']);
        $outging_amount2 = number_format($outging_amount, 0);
    
        //Outgoing amount is the amount to be transfered, also can relate as Outgoing_amount

        //fetched the user details relating to the account number where the funds is going
        $sql = "SELECT * FROM users_tb WHERE acc_no = '$receiver_acct_number' LIMIT 1 ";
        $results =  mysqli_query($link, $sql);
        $count = mysqli_num_rows($results);
        if ($count === 0) {
            
            $_SESSION['no_account'] = "This account number doesn't exist, try again";
            header("location: transfer.php");
        }
        else{
            while ($row = mysqli_fetch_assoc($results)) {
                
                $receiver_user_id = $row['user_id'];
                $receiver_user_name = $row['user_name'];
                $receiver_name = $row['full_name'];
                $receiver_acc_no = $row['acc_no'];
                $receiver_acct_balance = $row['acct_balance'];
            }
        }
    }
    
    
?>
<?php require_once("header.php") ;

    $tran_date = date('d-m-Y');
    $tran_time = date('h:i:s');


?>

<section>
    <div class="pageDiv">

        <div class="transferHolder">
            <h2>Confirm Transfer</h2>
            <div class="tinfo">
                &#34232900; Verify the name and transfer amount are correct
            </div>

            <form action="confirm-transfer-script.php" method="POST">
                <div class="inputdiv2">
                    <h4>Receipient details</h4>

                    <small>Receipient name:</small>
                    <span><?php echo"$receiver_name";?></span>

                    <small>Account number</small>
                    <span><?php echo"$receiver_acct_number";?></span>

                    <small>Amount</small>
                    <span>&#8358; <?php echo"$outging_amount2";?></span>

                    <small>Transfer fee</small>
                    <span>&#8358; 10.00</span>

                </div>

                <div class="inputdiv">
                    <label>Transfer Pin: </label>
                    <input type="password" name="transfer_pin" placeholder="Pin needed" <?php if($receiver_acc_no === $acc_no){echo"disabled";} ?> required>
                </div>
                
                <!-- Hidden values to get information for the transaction table -->
                <input type="hidden" name="outging_amount" value="<?php echo"$outging_amount";?>">
                <input type="hidden" name="receiver_name" value="<?php echo"$receiver_name";?>">
                <input type="hidden" name="receiver_acct_number" value="<?php echo"$receiver_acct_number";?>">
                <input type="hidden" name="receiver_user_id" value="<?php echo"$receiver_user_id";?>">
                <input type="hidden" name="receiver_acct_balance" value="<?php echo"$receiver_acct_balance";?>">
                <input type="hidden" name="receiver_user_name" value="<?php echo"$receiver_user_name";?>">
                <input type="hidden" name="tran_date" value="<?php echo"$tran_date";?>">
                <input type="hidden" name="tran_time" value="<?php echo"$tran_time";?>">
                <input type="hidden" name="ip" value="<?php echo"$ip";?>">
                <input type="hidden" name="fee" value="<?php echo"10";?>">

                <div class="inputdiv">
                    <div id="same_account"></div>
                    <script>
                        const confirmButton = document.getElementById("confirm");
                        const sameAcct = document.getElementById("same_account");
                        const errorText = "You cannot transfer to yourself";
                        function sameAccount() {
                            sameAcct.innerText = errorText;
                            sameAcct.style.color = "red";
                            sameAcct.style.textAlign = "center";
                        }
                    </script>
                    <button type="<?php if($receiver_acc_no === $acc_no){echo"button";}else{echo"submit";} ?>" name="confirm" onclick="<?php if($receiver_acc_no === $acc_no){echo"sameAccount()";} ?>" >Send</button>
                </div>

                <div class="inputdiv rednote">
                    <button type="button" name="" >Cancel</button>
                </div>


            </form>
        </div>



    </div>
</section>

<?php require_once("footer.php"); ?>