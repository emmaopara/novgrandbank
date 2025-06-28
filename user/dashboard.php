<?php require_once('header.php');
?>
<section class="pageDiv">

    <?php
        if (isset($_SESSION['transfer_success'])) {
            echo "<div class='success-message' id='successMsg'>
                <div class='succA'>
                    <span>&#x2714;</span>
                </div>
                <div class='succB'>
                    <h4>Error! <span id='succIcon' onclick='closeSuccessMessage()'>&#10005;</span> </h4>
                    <p>" . $_SESSION['transfer_success'] . "</p>
                </div> 

            </div>";
            unset($_SESSION['transfer_success']);
        }

    ?>

    <!------------------------- USER BALANCE SECTION ------------------------>


    <div class="balance_Div">

        <div class="baldiv_top">Balance <span><i class="fa-solid fa-ellipsis-vertical"></i></span></div>

        <div class="main_balance"><span>&#8358;</span><?php echo"$acct_balance";?></div>

        <div class="to_transfer"><a href="transfer.php">Transfer Cash</a> <a href="deposit.php">Deposit Cash</a></div>

        <div class="fav_transfer">
            <div class="favt_top">Beneficiaries <span><a href="beneficiary.php">See All</a></span></div>

            <div class="favt_single">
                <div class="fav_user"><img src="images/pinomama.jpg"> John Doe</div>
                <div class="fav_user"><img src="images/rebecca.jpg"> Rebecca Jons</div>
                <div class="fav_user"><img src="images/Untitled.jpg"> Sarah Williams</div>
            </div>
        </div>

    </div>


    <div class="tradiv_top">Recent Transactions <span class="to_sort">Sort <i class="fa-solid fa-up-down"></i></span></div>
    
    <div class="transaction_Div">

        <div class="check">
            <table>

                <thead>
                    <th>S/N</th>
                    <th>Name</th>
                    <th>ID</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Date</th>
                </thead>

                <tbody>

                    <?php

                        $SQL = "SELECT * FROM transactions_tb WHERE user_id = '$user_id'  ORDER BY trans_id desc LIMIT 3";
                        $results = mysqli_query($link, $SQL);
                        $num = 0;
                        if (mysqli_num_rows($results) > 0){
                            while ($result = mysqli_fetch_array($results)) {
                                $t_Senderfullname = $result['sender_full_name'];
                                $t_Receiverfullname = $result['receiver_full_name'];
                                $t_id = $result['trans_id_stamp'];
                                $t_amount = $result['trans_amount'];
                                $t_status = $result['trans_status'];
                                $t_date = $result['trans_date'];
                                $t_time = $result['trans_time'];
                                $trans_type = $result['trans_type'];

                                $num++;

                                ?>

                                <tr>
                                    <td><?php echo"$num"; ?></td>
                                    <td><?php if($trans_type === "Money in"){echo"$t_Senderfullname";}else{echo"$t_Receiverfullname";} ?></td>
                                    <td><?php echo"$t_id";?></td>
                                    <td <?php if ($trans_type === "Money out"){echo"style='color:red; font-weight:100;'";}else{echo"style='color:green; font-weight:100;'";} ?>><?php echo"$t_amount";?></td>
                                    <td <?php if ($trans_type === "Money out"){echo"style='color:red; font-weight:100;'";}else{echo"style='color:green; font-weight:100;'";} ?>><?php echo"$trans_type";?></td>
                                    <td><?php echo"$t_date";?></td>
                                </tr>

                                <?php

                            }
                        }else{
                            echo"<tr>
                                <td><h2 style='width:100%; margin: 30px 0px; color:red; text-align:center;'>You have not made any transaction</h2></td>
                            </tr>";
                        }

                    ?>
                    
                </tbody>

            </table>
        </div>
    </div>

</section>
<?php require_once('footer.php'); ?>