<?php
include("../Assets/Connection/Connection.php");
session_start();

if(isset($_POST['btn_submit']))
{
	$email=$_POST['txt_email'];
	$password=$_POST['txt_password'];
	
	$userselect="select * from tbl_user where user_email='".$email."' and user_password='".$password."'";
	$res=$con->query($userselect);
	
	$adminselect="select * from tbl_admin where admin_email='".$email."' and admin_password='".$password."'";
	$res1=$con->query($adminselect);
	
	$shopselect="select * from tbl_shop where shop_email='".$email."' and shop_password='".$password."'";
	$res2=$con->query($shopselect);
	
	if($data=$res->fetch_assoc())
	{
		$_SESSION['uid']=$data['user_id'];
		header("location:../User/Homepage.php");
	}
	else if($data1=$res1->fetch_assoc())
	{
		$_SESSION['aid']=$data1['admin_id'];
		header("location:../Admin/Homepage.php");
	}
	else if($data2=$res2->fetch_assoc())
	{
		if($data2["shop_status"] == 0)
		{
			?>
			<script>
			alert("Pending");
			window.location="Login.php";
			</script>
			<?php
		}
		else if($data2["shop_status"] == 2)
		{
			?>
			<script>
			alert("Rejected");
			window.location="Login.php";
			</script>
			<?php
		}
		else
		{
			$_SESSION['sid']=$data2['shop_id'];
			header("location:../Shop/HomePage.php");
		}
	}
	else
	{
		?>
            <script>
			alert("Invalid");
			window.location="Login.php";
			</script>
            <?php
	}
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>Login</title>
</head>

<body style="font-family: 'Segoe UI', sans-serif; background:linear-gradient(120deg,#f9fff4,#e6ffe6); margin:0; padding:0;">

<div style="display:flex; justify-content:center; align-items:center; height:100vh;">
  <form id="form1" name="form1" method="post" action="" 
        style="background:#fff; padding:35px; border-radius:15px; box-shadow:0px 6px 15px rgba(0,0,0,0.2); width:380px; text-align:center; border-top:6px solid #28a745;">
        
    <h2 style="color:#28a745; margin-bottom:20px;">🔑 Login</h2>
    
    <table width="100%" border="0" cellspacing="12">
      <tr>
        <td style="font-weight:bold; color:#333; text-align:left;">Email</td>
        <td><input type="email" name="txt_email" id="txt_email" required 
            style="width:100%; padding:10px; border:1px solid #bbb; border-radius:8px;" /></td>
      </tr>
      <tr>
        <td style="font-weight:bold; color:#333; text-align:left;">Password</td>
        <td><input type="password" name="txt_password" id="txt_password" required 
            style="width:100%; padding:10px; border:1px solid #bbb; border-radius:8px;" /></td>
      </tr>
      <tr>
        <td colspan="2" style="text-align:center; padding-top:10px;">
          <input type="submit" name="btn_submit" id="btn_submit" value="Login" 
          style="background:#28a745; color:white; padding:12px 25px; border:none; border-radius:8px; cursor:pointer; font-size:16px; font-weight:bold;"
          onmouseover="this.style.background='#218838'" onmouseout="this.style.background='#28a745'" />
          <br><br>
          <a href="ForgetPassword.php" style="color:#007bff; text-decoration:none; font-size:14px;" 
             onmouseover="this.style.textDecoration='underline'" 
             onmouseout="this.style.textDecoration='none'">Forgot Password?</a>
        </td>
      </tr>
    </table>
  </form>
</div>

</body>
</html>
