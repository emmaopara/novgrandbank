<?php require_once("header.php"); ?>
<?php
    $SQL = "SELECT * FROM card_tb WHERE recycle = 'False' AND status = 'Available' ORDER BY card_id asc LIMIT 1";
    $results = mysqli_query($link, $SQL);
    foreach($results as $result) {
        $card_id = $result['card_id'];
        $card_no = $result['card_no'];
        $card_cvv = $result['card_cvv'];

    }
    $date_initiated = date('d-m-Y');

?>

<section>
    <div class="pageDiv">

        <div class="cardHolderDiv">

            <div style="position: relative; width: 100%; height: 0; padding-top: 57.1429%;
                padding-bottom: 0; box-shadow: 0 2px 8px 0 rgba(63,69,81,0.16); margin-top: 1.6em; margin-bottom: 0.9em; overflow: hidden;
                border-radius: 8px; will-change: transform;">
                <iframe loading="lazy" style="position: absolute; width: 100%; height: 100%; top: 0; left: 0; border: none; padding: 0;margin: 0;"
                    src="https://www.canva.com/design/DAGplYTFqT0/kvx2VPxuYr-ldtjgUSQv2w/view?embed" allowfullscreen="allowfullscreen" allow="fullscreen">
                </iframe>
            </div>
            <a href="https:&#x2F;&#x2F;www.canva.com&#x2F;design&#x2F;DAGplYTFqT0&#x2F;kvx2VPxuYr-ldtjgUSQv2w&#x2F;view?utm_content=DAGplYTFqT0&amp;utm_campaign=designshare&amp;utm_medium=embeds&amp;utm_source=link" target="_blank" rel="noopener">Card design</a> by Emmanuel Opara

            <!--<div class="cardFront">
                <div class="prt1">
                    <div class="clouding1"></div>
                    <div class="clouding1"></div>
                    <div class="clouding1"></div>
                    
                    <div class="name-design"><h3><span>N</span>ov<span>g</span>rand</h3></div>

                    <div class="scratch"></div>

                    <div class="card-name">Opara emmanuel O.</div>
                </div>

                <div class="prt1">

                    <div class="card-text">Debit card</div>

                    <div class="card-number">0123 4444 4444 12345</div>

                    <div class="card-type">Visa card</div>

                </div>

            </div>-->

        </div>

        <?php
            if (isset($_SESSION['card_success'])){
            echo"<div class='success-message' id='successMsg'>
                <div class='succA'>
                    <span>&#x2714;</span>
                </div>
                <div class='succB'>
                    <h4>Error! <span id='succIcon' onclick='closeSuccessMessage()'>&#10005;</span> </h4>
                    <p> " . $_SESSION['card_success'] . "</p>
                </div> 

            </div> ";
            unset($_SESSION['card_success']);
    }

        ?>


        <div class="cardDetailsHolder">
            <h2>Card Information</h2>
            <details>

                <?php
                    echo"<summary>View card details</summary>";
                    echo"<ul>";
                        if($have_card === "No"){
                            echo'

                            <p id="getInfo">Dont have a card? Get one now!</p>
                            <form action="generate_card.php" method="POST">
                                <input type="hidden" name="card_number" value="<?php echo"$card_no";?>">
                                <input type="hidden" name="user_name" value="<?php echo"$user_name";?>">
                                <input type="hidden" name="card_cvv" value="<?php echo"$card_cvv";?>">
                                <input type="hidden" name="date_initiated" value="<?php echo"$date_initiated";?>">
                                <input type="hidden" name="card_id" value="<?php echo"$card_id";?>">

                                <button type="submit" name="get-card-btn" id="get-card-btn">Get card now</button>
                                
                            </form>';
                        }else{
                            echo'
                            <li><span>Card number:</span> 5460 2344 4334 55001 &#128203</li>
                            <li><span>Card name:</span> Opara emmanuel obinna &#128203</li>
                            <li><span>exp. date:</span> 22/26 &#128203</li>
                            <li><span>cvv:</span> 266 &#128203</li>';
                        }
                    echo"</ul>";
                ?>
            </details>
        </div>

    </div>
</section>

<?php require_once("footer.php"); ?>