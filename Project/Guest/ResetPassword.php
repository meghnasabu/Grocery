<?php
session_start();
include("../Assets/Connection/Connection.php");

if(isset($_POST['btn_submit'])){
    $pass=$_POST['txt_pass'];
    $cpass=$_POST['txt_cpass'];
    if($pass==$cpass){
        if(isset($_SESSION['ruid'])){ //User
            $updQry="update tbl_user set user_password='".$pass."' where user_id=".$_SESSION['ruid'];
            if($con->query($updQry)){
                ?>
                <script>
                    alert("Password Updated")
                    window.location="LogOut.php" 
                </script>
                <?php
                clearSession();
            }
        }
        else if(isset($_SESSION['rsid'])){ //Seller
            $updQry="update tbl_shop set shop_password='".$pass."' where shop_id=".$_SESSION['rsid'];
            if($con->query($updQry)){
                ?>
                <script>
                    alert("Password Updated")
                    window.location="LogOut.php"
                </script>
                <?php
                clearSession();
            }
        }
        else{
            ?>
            <script>
                alert('Something went wrong')
                window.location="LogOut.php"
            </script>
            <?php
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password</title>
</head>
<body style="font-family: Arial, sans-serif; background:#f4f4f4; margin:0; padding:0;">

  <div style="display:flex; justify-content:center; align-items:center; height:100vh;">
    <form action="" method="post" 
          style="background:#fff; padding:30px; border-radius:10px; 
                 box-shadow:0 0 10px rgba(0,0,0,0.1); width:350px;">
      
      <h2 style="text-align:center; margin-bottom:20px; color:#333;">Change Password</h2>
      
      <div style="margin-bottom:15px;">
        <label for="pass" style="display:block; margin-bottom:5px; font-weight:bold; color:#555;">New Password</label>
        <input type="password" id="pass" name="txt_pass" required
               style="width:100%; padding:10px; border:1px solid #ccc; 
                      border-radius:5px; font-size:14px;">
      </div>
      
      <div style="margin-bottom:20px;">
        <label for="cpass" style="display:block; margin-bottom:5px; font-weight:bold; color:#555;">Confirm Password</label>
        <input type="password" id="cpass" name="txt_cpass" required
               style="width:100%; padding:10px; border:1px solid #ccc; 
                      border-radius:5px; font-size:14px;">
      </div>
      
      <div style="text-align:center;">
        <input type="submit" name="btn_submit" value="Change Password"
               style="background:#007bff; color:#fff; border:none; 
                      padding:12px 20px; border-radius:5px; cursor:pointer; 
                      font-size:16px; width:100%;"
               onmouseover="this.style.backgroundColor='#0056b3'" 
               onmouseout="this.style.backgroundColor='#007bff'">
      </div>
    </form>
  </div>

</body>
</html>

