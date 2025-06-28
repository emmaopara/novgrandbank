<?php require_once("header.php") ?>

<section>
    <div class="pageDiv">

        <?php

            if (isset($_SESSION['no_account'])) {
                echo "<div class='error-message' id='errorMsg'>
                    <div class='errA'>
                        <span>&#x274c;</span>
                    </div>

                    <div class='errB'>
                        <h4>Error! <span id='errIcon' onclick='closeErrorMessage()'>&#10005;</span> </h4>
                        <p> ". $_SESSION['no_account'] ." </p>
                    </div>

                </div>";
                unset($_SESSION['no_account']);
            }

            if (isset($_SESSION['same_account'])) {
                echo "<div class='error-message' id='errorMsg'>
                    <div class='errA'>
                        <span>&#x274c;</span>
                    </div>

                    <div class='errB'>
                        <h4>Error! <span id='errIcon' onclick='closeErrorMessage()'>&#10005;</span> </h4>
                        <p> ". $_SESSION['same_account'] ." </p>
                    </div>

                </div>";
                unset($_SESSION['same_account']);
            }

            if (isset($_SESSION['wrong_password'])) {
                echo "<div class='error-message' id='errorMsg'>
                    <div class='errA'>
                        <span>&#x274c;</span>
                    </div>

                    <div class='errB'>
                        <h4>Error! <span id='errIcon' onclick='closeErrorMessage()'>&#10005;</span> </h4>
                        <p> ". $_SESSION['wrong_password'] ." </p>
                    </div>

                </div>";
                unset($_SESSION['wrong_password']);
            }

            if (isset($_SESSION['insufficient_funds'])) {
                echo "<div class='error-message' id='errorMsg'>
                    <div class='errA'>
                        <span>&#x274c;</span>
                    </div>

                    <div class='errB'>
                        <h4>Error! <span id='errIcon' onclick='closeErrorMessage()'>&#10005;</span> </h4>
                        <p> ". $_SESSION['insufficient_funds'] ." </p>
                    </div>

                </div>";
                unset($_SESSION['insufficient_funds']);
            }

        ?>

        <div class="transferHolder">
            <h2>Funds Transfer</h2>
            <div class="tinfo">
                Note that you can only perfrom internal transfers within the NOVGRAND ecosystem, transfers to other banks are not available yet. Thanks
            </div>

            <form action="confirm-transfer.php" method="POST">
                <div class="inputdiv">
                    <select name="" disabled="disabled">
                        <option value="novgrand">Novgrand Bank</option>
                    </select>
                </div>

                <div class="inputdiv">
                    <input type="number" name="receiver_acct_number" min="0" placeholder="Account number" required>
                </div>

                <div class="inputdiv">
                    <input type="number" name="receiver_amount" min="100" placeholder="Amount" required>
                </div>

                <div class="inputdiv">
                    <button type="submit" name="transfer" >Send</button>
                </div>
                

            </form>
        </div>

    </div>
</section>

<?php require_once("footer.php") ?>