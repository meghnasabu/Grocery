<?php
include("../Assets/Connection/Connection.php");
session_start();
if(isset($_POST['btn_submit'])){
    if($_SESSION['otp']==$_POST['txt_otp']){
       ?>
       <script>
        alert('OTP Validated')
        window.location="ResetPassword.php"
        </script>
       <?php
    }
    else{
        ?>
        <script>
            alert('OTP Incorrect')
        </script>
        <?php
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validate OTP</title>
</head>
<body style="font-family: Arial, sans-serif; background-color:#f4f4f4; color:#333; margin:0; padding:20px;">

    <div style="background:#fff; border-radius:8px; padding:25px; max-width:400px; margin:60px auto; 
                box-shadow:0 0 10px rgba(0,0,0,0.1);">
        
        <h1 style="font-size:24px; margin-bottom:20px; text-align:center;">Enter Your OTP</h1>
        
        <form method="POST" action="">
            <div style="margin-bottom:15px;">
                <label for="otp" style="display:block; margin-bottom:5px; font-weight:bold;">OTP Code:</label>
                <input type="text" id="otp" name="txt_otp" required
                       style="width:100%; padding:10px; border:1px solid #ddd; 
                              border-radius:5px; font-size:14px;">
            </div>
            <button type="submit" name="btn_submit"
                    style="width:100%; padding:12px; background-color:#007bff; border:none; 
                           border-radius:5px; color:#fff; font-size:16px; cursor:pointer;"
                    onmouseover="this.style.backgroundColor='#0056b3'" 
                    onmouseout="this.style.backgroundColor='#007bff'">
                Validate OTP
            </button>
        </form>
        
        <div id="message" style="text-align:center; margin-top:15px; font-size:14px; color:#555;"></div>
    </div>

</body>
</html>

