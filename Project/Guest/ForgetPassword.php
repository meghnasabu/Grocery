<?php
session_start();
include("../Assets/Connection/Connection.php");
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../Assets/phpMail/src/Exception.php';
require '../Assets/phpMail/src/PHPMailer.php';
require '../Assets/phpMail/src/SMTP.php';

function generateOTP($length = 6) {
    $digits = '0123456789';
    $otp = '';
    for ($i = 0; $i < $length; $i++) {
        $otp .= $digits[rand(0, strlen($digits) - 1)];
    }
    return $otp;
}

function otpEmail($email,$otp){
    $mail = new PHPMailer(true);

    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'grocerystorems4@gmail.com'; // Your gmail
    $mail->Password = 'zgubosopfzirkboc'; // Your gmail app password
    $mail->SMTPSecure = 'ssl';
    $mail->Port = 465;
  
    $mail->setFrom('grocerystorems4@gmail.com'); // Your gmail
  
    $mail->addAddress($email);
  
    $mail->isHTML(true);
    $message = '
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your OTP Code</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        .container {
            background: #fff;
            border-radius: 5px;
            padding: 20px;
            max-width: 600px;
            margin: auto;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .header {
            font-size: 24px;
            margin-bottom: 20px;
        }
        .footer {
            font-size: 12px;
            color: #999;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            Your OTP Code
        </div>
        <p>Hello,</p>
        <p>Here is your One-Time Password (OTP) for verification:</p>
        <h2 style="font-size: 36px; color: #333;">' . $otp . '</h2>
        <p>This OTP is valid for the next 5 minutes. Please use it to complete your verification process.</p>
        <p>If you did not request this OTP, please ignore this email or contact support if you have concerns.</p>
        <p>Best regards,<br>Company Name</p>
        <div class="footer">
            This is an automated message. Please do not reply.
        </div>
    </div>
</body>
</html>
';
    $mail->Subject = "Reset your password";  //Your Subject goes here
    $mail->Body = $message; //Mail Body goes here
  if($mail->send())
  {
    ?>
<script>
    alert("Email Send")
    window.location="OTP_validator.php";
</script>
    <?php
  }
  else
  {
    ?>
<script>
    alert("Email Failed")
</script>
    <?php
  }
}

if(isset($_POST['btn_submit'])){
    $email=$_POST['txt_email'];
    $selUser="select * from tbl_user where user_email='".$email."'";	
	$selSeller="select * from tbl_shop where shop_email='".$email."'";
	$resUser=$con->query($selUser);
    $resSeller=$con->query($selSeller);
    $otp = generateOTP();
    $_SESSION['otp'] = $otp;
    if($userData=$resUser->fetch_assoc())
	{
		$_SESSION['ruid'] = $userData['user_id'];
		otpEmail($email,$otp);
	}
	else if($sellerData=$resSeller->fetch_assoc())
	{
		$_SESSION['rsid'] = $sellerData['shop_id'];
		otpEmail($email,$otp);
	}
	else{
	?>
    	<script>
		alert("Account Doesn't Exists")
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
    <title>Password Reset</title>
</head>
<body style="font-family: Arial, sans-serif; background:#f4f4f4; margin:0; padding:0;">

  <div style="display:flex; justify-content:center; align-items:center; height:100vh;">
    <form action="" method="post" 
          style="background:#fff; padding:30px; border-radius:10px; 
                 box-shadow:0 0 10px rgba(0,0,0,0.1); width:350px;">
      
      <h2 style="text-align:center; margin-bottom:20px; color:#333;">Reset Password</h2>
      
      <table style="width:100%; border-collapse:collapse;">
        <tr>
          <td style="padding:10px 0; font-weight:bold; color:#555;">Email</td>
        </tr>
        <tr>
          <td>
            <input type="email" name="txt_email" 
                   style="width:100%; padding:10px; border:1px solid #ccc; 
                          border-radius:5px; font-size:14px;" required>
          </td>
        </tr>
        <tr>
          <td style="padding-top:20px; text-align:center;">
            <input type="submit" value="Reset" name="btn_submit" 
                   style="background:#28a745; color:#fff; border:none; 
                          padding:10px 20px; border-radius:5px; 
                          cursor:pointer; font-size:16px;"
                   onmouseover="this.style.background='#218838'" 
                   onmouseout="this.style.background='#28a745'">
          </td>
        </tr>
      </table>
    </form>
  </div>

</body>
</html>
