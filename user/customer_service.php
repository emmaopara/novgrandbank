<?php require_once('header.php');?>

    <!------------------------- CUSTOMER SERVICE SECTION ------------------------>

    <?php

        if (isset($_FILES['image'])) {

            $file = $_FILES['image']['tmp_name'];
            $image = $_FILES["image"] ["name"];
            $image_name = addslashes($_FILES['image']['name']);
            $size = $_FILES["image"] ["size"];
            $error = $_FILES["image"] ["error"];

            $allowedExts = array("jpeg", "jpg", "png", "JPEG", "JPG", "PNG");
            $temp = explode(".", $_FILES["image"]["name"]);

            $extension = end($temp);

            if((($_FILES["image"]["type"] == "image/jpeg")
            || ($_FILES["image"]["type"] == "image/jpg")
            || ($_FILES["image"]["type"] == "image/png")
            || ($_FILES["image"]["type"] == "image/JPEG")
            || ($_FILES["image"]["type"] == "image/JPG")
            || ($_FILES["image"]["type"] == "image/PNG"))
            && ($_FILES["image"]["size"] < 10000000)
            && in_array($extension, $allowedExts))
            {

            }
            else{
                die("Invalid image format");
            }

            if($error > 0){
                die("Error uploading file! Code $error.");
            }
            else{
                if($size > 10000000) //Condition for the file size uploaded
                {
                    die("Format is not allowed or file size is too big!");
                }

                else
                {
                    $temp = explode(".", $_FILES["image"]["name"]);
                    
                    $newfilename = round(microtime(true)) . '. ' . end($temp);
                    $img_name = "complaint_$newfilename";
                    move_uploaded_file($_FILES["image"]["tmp_name"], "complaints_image_folder/" . $img_name);
                    $location = $_FILES["image"]["name"];
                }

                $comp_name = mysqli_real_escape_string($link, $_POST['name']);
                $comp_email = mysqli_real_escape_string($link, $_POST['email']);
                $comp_category = mysqli_real_escape_string($link, $_POST['category']);
                $comp_message = mysqli_real_escape_string($link, $_POST['message']);

                $SQL = "INSERT INTO complaint_tb(comp_name, comp_email, comp_category, comp_message, comp_img) VALUES('$comp_name', '$comp_email', '$comp_category', '$comp_message', '$img_name')";
                $results = mysqli_query($link, $SQL);

                if ($results) {
                    echo"<div class='success-message' id='successMsg'>
                        <div class='succA'>
                            <span>&#x2714;</span>
                        </div>
                        <div class='succB'>
                            <h4>Error! <span id='succIcon' onclick='closeSuccessMessage()'>&#10005;</span> </h4>
                            <p>We have received your message, check your mail to track your issue</p>
                        </div> 

                    </div> ";
                }
                else{
                    echo"<div class='error-message' id='errorMsg'>
                        <div class='errA'>
                            <span>&#x274c;</span>
                        </div>

                        <div class='errB'>
                            <h4>Error! <span id='errIcon' onclick='closeErrorMessage()'>&#10005;</span> </h4>
                            <p>Failed to send, try again later!</p>
                        </div>

                    </div>";
                }

            }
        }

    ?>

    <div class="customer_service_div">

        <div class="custFormHolder">
            <form action="customer_service.php" method="POST" enctype="multipart/form-data">

                <div class="cust">
                    <label>Full name</label>
                    <input type="text" name="name" placeholder="John Doe" required>
                </div>

                <div class="cust">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="johndoe@gmail.com" required>
                </div>

                <div class="cust">
                    <label for="category">Category</label>
                    <select name="category" required>
                        <option value="">Select Category</option>
                        <option value="deposit">Deposits</option>
                        <option value="transfer">Transfers</option>
                        <option value="suspended account">Suspended account</option>
                        <option value="bill payments">Bill payments</option>
                    </select>
                </div>

                <div class="cust">
                    <label>Message</label>
                    <textarea name="message" cols="40" rows="10" placeholder="Type your message" required></textarea>
                </div>

                <div class="cust">
                    <label>Attach file  <span style="color: red; font-weight:bold;">* if any</span></label>

                    <img src="#" id="com_upload" alt="">

                    <input type="file" name="image" id="complaint_upload" runat="server" accept="image/*" onchange="loadFile(event)" />
                </div>

                <div class="cust">
                    <button type="submit" name="image">Send </button>

                </div>

            </form>
        </div>

    </div>

<?php require_once('footer.php'); ?>