<?php
include "views/header.php";
?>
        <div class="reg-form">
            <p class="title">REGISTRATION</p>
            <form method="POST" action="models/register_account.php">
                 <label for="email">Email</label>
                 <input type="email" name="email" id="email" placeholder="john@gmail.com">
                   <label for="firstname">First Name</label>
                 <input type="text" name="firstname" id="firstname" placeholder="firstname">
                    <label for="lastname">Last Name</label>
                 <input type="text" name="lastname" id="lastname" placeholder="lastname">
                    <label for="password">Password</label>
                 <input type="password" name="password" id="password" placeholder="password">
                 <label for="cpassword">Confirm Password</label>
                 <input type="password" name="cpassword" id="cpassword" placeholder="cpassword">
                 <input type="submit" value="Signup">      
            </form>    
        </div>  
<?php
include "views/footer.php";  