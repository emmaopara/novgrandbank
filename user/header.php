<?php
require_once("connection/session.php");

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/styles.css">
    <script src="https://kit.fontawesome.com/346f40ffbc.js" crossorigin="anonymous"></script>

    <title>Dashboard | Novgrand Bank app - Experience Financial Freedom like never before!</title>
</head>
<body>

    <div class="sectionA">

        <div class="desktop_Left_Navigation">

            <div class="barLogo">
                <a href="dashboard.php"><img src="icons/Novgrand Logo.png"></a>
            </div>

            <?php $curr_page = substr($_SERVER["SCRIPT_NAME"],strrpos($_SERVER["SCRIPT_NAME"], "/") +1); ?>

            <div class="d_nav"><a href="dashboard.php" id="<?php if($curr_page == 'dashboard.php'){echo'active';} ?>"><i class="fa-solid fa-house"></i> Dashboard</a></div>
            
            <div class="d_nav"><a href="accounts.php" id="<?php if($curr_page == 'accounts.php' || $curr_page == 'beneficiary.php'){echo'active';} ?>"><i class="fa-regular fa-circle-user"></i> My Accounts</a></div>
            
            <div class="d_nav"><a href="cards.php" id="<?php if($curr_page == 'cards.php'){echo'active';} ?>"><i class="fa-solid fa-wallet"></i> My Cards</a></div>
            
            <div class="d_nav"><a href="transfer.php" id="<?php if($curr_page == 'transfer.php'){echo'active';} ?>"><i class="fa-solid fa-money-bill-transfer"></i> Fund Transfer</a></div>
            
            <div class="d_nav"><a href="bill_payments.php" id="<?php if($curr_page == 'bill_payments.php'){echo'active';} ?>"><i class="fa-solid fa-file-invoice-dollar"></i> Bill Payment</a></div>
            
            <div class="d_nav"><a href="history.php" id="<?php if($curr_page == 'history.php'){echo'active';} ?>"><i class="fa-solid fa-clock-rotate-left"></i> History</a></div>
            
            <div class="d_nav"><a href="settings.php" id="<?php if($curr_page == 'settings.php'){echo'active';} ?>"><i class="fa-solid fa-gear"></i> Settings</a></div>
            
            <div class="d_nav"><a href="customer_service.php" id="<?php if($curr_page == 'customer_service.php'){echo'active';} ?>"><i class="fa-regular fa-paper-plane"></i> Customer Service</a></div>


        </div>

        <div class="mobileNavHolder" id="mobileMenus" onclick="closeMobileMenu()">

            <div class="mobile_Left_Navigation">

                <?php $curr_page = substr($_SERVER["SCRIPT_NAME"],strrpos($_SERVER["SCRIPT_NAME"], "/") +1); ?>

                <div class="d_nav"><a href="dashboard.php" id="<?php if($curr_page == 'dashboard.php'){echo'active';} ?>"><i class="fa-solid fa-house"></i> Dashboard</a></div>
                
                <div class="d_nav"><a href="accounts.php" id="<?php if($curr_page == 'accounts.php'){echo'active';} ?>"><i class="fa-regular fa-circle-user"></i> My Accounts</a></div>
                
                <div class="d_nav"><a href="cards.php" id="<?php if($curr_page == 'cards.php'){echo'active';} ?>"><i class="fa-solid fa-wallet"></i> My Cards</a></div>
                
                <div class="d_nav"><a href="transfer.php" id="<?php if($curr_page == 'transfer.php'){echo'active';} ?>"><i class="fa-solid fa-money-bill-transfer"></i> Fund Transfer</a></div>
                
                <div class="d_nav"><a href="bill_payments.php" id="<?php if($curr_page == 'bill_payments.php'){echo'active';} ?>"><i class="fa-solid fa-file-invoice-dollar"></i> Bill Payment</a></div>
                
                <div class="d_nav"><a href="history.php" id="<?php if($curr_page == 'history.php'){echo'active';} ?>"><i class="fa-solid fa-clock-rotate-left"></i> History</a></div>
                
                <div class="d_nav"><a href="settings.php" id="<?php if($curr_page == 'settings.php'){echo'active';} ?>"><i class="fa-solid fa-gear"></i> Settings</a></div>
                
                <div class="d_nav"><a href="customer_service.php" id="<?php if($curr_page == 'customer_service.php'){echo'active';} ?>"><i class="fa-regular fa-paper-plane"></i> Customer Service</a></div>

            </div>

            <div class="closeMenuDiv" id="offBtn" onclick="closeMobileMenu()">
                <div class="hamburger2">
                    <span>&#x274c;</span><br>
                    <small> close</small>
                </div>
            </div>
                
        </div>

        <div class="right_Side_Div">

            <div class="right_Top_Nav">

                <div class="hamburger" id="onBtn" onclick="showMobileMenu()">
                    <div class="dlinebars">
                        <div class="hLine"></div>
                        <div class="hLine"></div>
                        <div class="hLine"></div>
                    </div>
                    <span>MENU</span>
                </div>

                <div class="rtp1">
                    <h3>Hey, <?php echo"$user_name";?></h3>
                </div>

                <div class="rtp2">

                    <div class="profile_option">
                        
                        <div class="poHolder">

                            <i class="fa-regular fa-bell"></i>

                            <img src="images/pinomama.jpg">

                            <i class="fa-solid fa-angle-down" id="profile_opener" onclick="openProfile()"></i>

                            <div class="profile_closer" id="profile_closer"><i class="fa-solid fa-angle-up" onclick="closeProfile()"></i></div>
                        </div>

                        <div class="poholder_dropdown">
                            <ul>
                                <li><a href="profile.php"><i class="fa-regular fa-user"></i> Profile</a></li>
                                <li><a href="history.php"><i class="fa-solid fa-clock-rotate-left"></i> History</a></li>
                                <li><a href="customer_service.php"><i class="fa-regular fa-paper-plane"></i> Customer Service</a></li>
                                <li><a href="signout.php"><i class="fa-solid fa-right-from-bracket"></i> Sign out</a></li>
                            </ul>
                        </div>
                    </div>
                
                </div>
            </div>

            <!------------------------- SECTION CONTENT HERE ------------------------>


            