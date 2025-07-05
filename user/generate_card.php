<?php require_once("connection/session.php"); ?>
<?php
    $SQL = "SELECT * FROM card_tb WHERE recycle = 'False' AND status = 'Available' ORDER BY card_id asc LIMIT 1";
    $results = mysqli_query($link, $SQL);
    foreach($results as $result) {
        $card_no = $result['card_no'];
        $card_cvv = $result['card_cvv'];

    }
    $date_initiated = date('d-m-Y');

?>

<?php
    if(isset($_POST['get-card-btn'])) {
        $card_no = $_POST['card_number'];
        $card_username = $_POST['user_name'];
        $card_cvv = $_POST['card_cvv'];
        $date_initiated = $_POST['date_initiated'];
        $card_id = $_POST['card_id'];

        $SQL = "UPDATE card_tb SET user_name = '$card_username', date_initiated = '$date_initiated', status = 'Unavailable' WHERE card_id = '$card_id' ";
        $results = mysqli_query($link, $SQL);
        if($results) {
            $add = "UPDATE users_tb SET have_card = 'Yes', card_no = '$card_no', card_cvv = '$card_cvv' WHERE user_name = '$card_username' ";
            $result_add = mysqli_query($link, $add);
            if ($result_add){
                $_SESSION['card_success'] = "Your new card is ready for use";
                header("location: cards.php");
            }
        }


    }else{
        header("location: cards.php");
    }


?>

<?php require_once("footer.php"); ?>