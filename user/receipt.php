<?php require_once("connection/session.php") ?>

<?php

    $request_trans_id = $_REQUEST['trans_id'];
    $request_t_id = $_REQUEST['t_id'];

    if (!isset($_REQUEST['trans_id']) || !isset($_REQUEST['t_id'])) {
        header("location: history.php");
    }
    else {
        $SQL = "SELECT * FROM transactions_tb WHERE trans_id = '$request_trans_id' AND trans_id_stamp = '$request_t_id' ";
        $result = mysqli_query($link, $SQL);
        foreach ($result as $row) {
            $trans_id = $row['trans_id'];
            $t_Senderfullname = $row['sender_full_name'];
            $t_Receiverfullname = $row['receiver_full_name'];
            $t_amount = $row['trans_amount'];
            $trans_type = $row['trans_type'];
            $t_id = $row['trans_id_stamp'];
            $t_status = $row['trans_status'];
            $t_date = $row['trans_date'];
            $t_time = $row['trans_time'];

            $newAmount = number_format($t_amount);

            // Convert the date string to a Unix timestamp
            $timeStamp = strtotime($t_date);
    
            if ($timeStamp !== false) {
                // Format the timestamp into your desired output
                $formattedDate = date('d M, Y', $timeStamp);
            }
            else{
                echo"Error: Could not parse the date from the database.";
            }

        }
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/styles.css">
    <title>Transaction Receipt</title>
</head>
<body>

    <div class="receipt_page">

        <div class="recpTop">

            <div class="hold_recptop">
                <img src="icons/Novgrand Logo.png">
                <p>Transaction Receipt</p>

                <div class="recpamount" style="<?php if($t_status === 'Successful' ){echo"color:green;";} elseif($t_status === 'Pending'){echo"color:yellow";} elseif($t_status === 'Failed'){echo"color:red";} ?>"><?php if ($trans_type === 'Money in') {echo"$newAmount";} else{echo"-$newAmount";} ?></div>

                <div class="recpstatus" style="<?php if($t_status === 'Successful' ){echo"color:green;";} elseif($t_status === 'Pending'){echo"color:yellow";} elseif($t_status === 'Failed'){echo"color:red";} ?>"><?php echo"$t_status";?></div>
                
                <div class="recpdate"><?php echo"$formattedDate - $t_time";?></div>
            </div>

            <div class="recep_divider"></div>

            <div class="recpbottom">

                <div class="recpbottom_info">
                    <p>Receipient Details</p>
                    <p><?php echo"$t_Receiverfullname";?> <span>NovGrand Bank | <?php echo"";?></span></p>
                </div>

                <div class="recpbottom_info">
                    <p>Sender Details</p>
                    <p><?php echo"$t_Senderfullname";?> <span>NovGrand Bank | 9087365421</span></p>
                </div>

                <div class="recpbottom_info">
                    <p>Transaction Type</p>
                    <p>Transfer to Bank</p>
                </div>

                <div class="recpbottom_info">
                    <p>Transaction ID</p>
                    <p><?php echo"$t_id";?></p>
                </div>

                <!--<div class="recpbottom_info">
                    <p>Session ID</p>
                    <p>39826876367896389637873477437474</p>
                </div>-->

                <div class="recpbottom_footer">
                    <p>Enjoy a better life with NovGrand Bank. Get free transfers, withdrawals, bill payments, instant loans, and good annual interest on your savings. NovGrand Bank is licensed by the Central Bank of Nigeria and insured by the NDIC.</p>
                </div>

            </div>

        </div>

    </div>


</body>
</html>