<?php require_once('header.php');

?>
    <!------------------------- TRANSACTION HISTORY SECTION ------------------------>

    <div class="tradiv_top">
        
        <div class="to_sort">
            <select>
                <option select>Choose Category</option>
                <option value="all"><a href="">All</a></option>
                <option value="money in"><a href="#">Money In</a></option>
                <option value="money out"><a href="#">Money Out</a></option>
            </select>
            
        </div>
        
        <div class="to_sort">
            
            <form action="" method="GET">
                <input type="text" name="transac_search" placeholder="Search by name, status, amount.."> <button type="submit" name="transac_submit">Search</button>
            </form> 
        </div>
                
    </div>

    <div class="transaction_Div">

        <table>

            <thead>
                <th>Name</th>
                <th>Amount</th>
                <th>Status</th>
                <th>id</th>
                <th>Date</th>
            </thead>

            <?php

                $SQL = "SELECT * FROM transactions_tb WHERE user_id = '$user_id'  ORDER BY trans_time asc ";
                $results = mysqli_query($link, $SQL);
                if (mysqli_num_rows($results) > 0){
                    while ($result = mysqli_fetch_array($results)) {
                        $trans_id = $result['trans_id'];
                        $t_Senderfullname = $result['sender_full_name'];
                        $t_Receiverfullname = $result['receiver_full_name'];
                        $t_id = $result['trans_id_stamp'];
                        $t_amount = $result['trans_amount'];
                        $t_status = $result['trans_status'];
                        $t_date = $result['trans_date'];
                        $t_time = $result['trans_time'];
                        $trans_type = $result['trans_type'];

                        $recepientdetails = "receipt.php?trans_id=$trans_id&t_id=$t_id" ;
                        ?>

                        <tr>
                            <td><?php if($trans_type === "Money in"){echo"$t_Senderfullname";}else{echo"$t_Receiverfullname";} ?></td>
                            <td <?php if ($trans_type === "Money out"){echo"style='color:red; font-weight:100;'";}else{echo"style='color:green; font-weight:100;'";} ?>><?php echo"$t_amount";?></td>
                            <td <?php if ($trans_type === "Money out"){echo"style='color:red; font-weight:100;'";}else{echo"style='color:green; font-weight:100;'";} ?>><?php echo"$trans_type";?></td>
                            <td><?php echo"$t_id";?></td>
                            <td><?php echo"$t_date";?> <div class="move_link"><a href="<?php echo"$recepientdetails" ?>">View</a></div></td>
                        </tr>

                        <?php

                    }
                }else{
                    echo"<tr>
                        <td><h2 style='width:100%; margin: 30px 0px; color:red; text-align:center;'>You have not made any transaction</h2></td>
                    </tr>";
                }

            ?>

        </table>

    </div>


<?php require_once('footer.php'); ?>