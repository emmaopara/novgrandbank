<?php require_once('header.php');

?>
<section>
    <!------------------------- BENEFICIARY SECTION ------------------------>

    <div class="tradiv_top">
        
        <div class="to_sort">
            <form>
                <input type="text" name="beneficiary_search" placeholder="Search name, phone, etc">
                <button type="submit" name="beneficiary_submit">Search</button>
            </form>
        </div>
                
    </div>

    <div class="benefic_div">
        <table>

            <thead>
                <th>S/N</th>
                <th>Beneficiary Name</th>
                <th>Email</th>
                <th>Total Sent</th>
                <th>Total Received</th>
            </thead>

            <tr>
                <td>1</td>
                <td><a href="">John Doe</a></td>
                <td>example@johndoe.com</td>
                <td>15000</td>
                <td>15000</td>
                
            </tr>

            <tr>
                <td>2</td>
                <td><a href="">Rebecca Jons</a></td>
                <td>example@rebeccaj.com</td>
                <td>15000</td>
                <td>15000</td>
                
            </tr>

            <tr>
                <td>3</td>
                <td><a href="">Sarah Williams</a></td>
                <td>example@sarahwill.com</td>
                <td>15000</td>
                <td>15000</td>
                
            </tr>


        </table>

    </div>
</section>

<?php require_once('footer.php');?>
