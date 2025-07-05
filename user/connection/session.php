<?php
    require('connection.php');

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
    
    $loggedintime = date('d-m-Y ~ h:i:s');  //getting current time. format 11-06-2025 ~ 10:16:2
    
    //Starting the session
    session_start();

    if (!isset($_SESSION['USERNAME'])) {
        header('location: index.php');
        exit;
    }
    else {
        $loggedinuser = $_SESSION['USERNAME'];
        $loggedinemail = $_SESSION['EMAIL'];

        $sql = "SELECT * FROM users_tb WHERE user_name = '$loggedinuser' AND email_add = '$loggedinemail' AND acc_status = 'Active' ";
        $results = mysqli_query($link, $sql);
        while ($result = mysqli_fetch_assoc($results)) {
            $user_id = $result['user_id'];
            $user_name = $result['user_name'];
            $main_acct_balance = $result['acct_balance'];
            $acct_balance = number_format($main_acct_balance, 0);

            $acc_no = $result['acc_no'];

            $full_name = $result['full_name'];
            $f_name = $result['f_name'];
            $l_name = $result['l_name'];

            $phone_no = $result['phone_no'];
            $email_add = $result['email_add'];
            $date_reg = $result['date_reg'];

            $ip_address = $result['ip_address'];
            $acc_status = $result['acc_status'];
            $last_seen = $result['last_seen'];

            $pword = $result['pword'];
            $have_card = $result['have_card'];

        }


        $sql2 = "UPDATE users_tb SET last_seen = '$loggedintime' WHERE user_name = '$loggedinuser' ";
        $results2 = mysqli_query($link, $sql2);

    }


























?>