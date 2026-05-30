<?php
include("../Assets/Connection/Connection.php");
session_start();
include('Head.php');
$sel="select * from tbl_user where user_id='".$_SESSION['uid']."'";
$res=$con->query($sel);
$data=$res->fetch_assoc();
if(isset($_POST['btn_change']))
{
	$old=$data['user_password'];
	$oldpass=$_POST['txt_old'];
	$new=$_POST['txt_new'];
	$retype=$_POST['txt_retype'];
	if($old==$oldpass)
	{
		if($new==$retype)
		{
			 $upQry="update tbl_user set user_password='".$retype."' where user_id='".$_SESSION['uid']."'";
			 if($con->query($upQry))
			 {
				 ?>
				 <script>
				 alert("updated");
				 window.location="MyProfile.php";
				 </script>
				 <?php
			   }
			 else
			{
				?>
				<script>
					alert("not updated");
				</script>
				<?php
			}
		}
	}
	else
	{
		?>
        <script>
		alert("old password");
		</script>
        <?php
	}
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>change password</title>
</head>
<style>
  body{
    background-image:url('../Assets/Images/veg Image.jpg');
    background-size:cover;
    backdrop-filter: blur(4px);
    height:100vh;
  }
  </style>

<body>

<form id="form1" name="form1" method="post" action="" style="display: flex;align-item: center;flex-direction: column;align-items: center;">
  <h2 style="color:white">Change Password</h2>
  <table border="0" cellspacing="10" cellpadding="5" style="width:50%;">
    <tr>
      <td style="font-size:20px;font-weight:bold;color:white;">Old Password</td>
      <td>
        <input type="password" name="txt_old" id="txt_old" placeholder="Enter your old password" required 
        style="width:100%; padding:8px; border:1px solid #ccc; border-radius:5px;" />
      </td>
    </tr>
    <tr>
      <td style="font-size:20px;font-weight:bold;color:white;">New Password</td>
      <td>
        <input type="password" name="txt_new" id="txt_new" placeholder="Enter your new password" required 
        pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" 
        title="Must contain at least one number, one uppercase and lowercase letter, and at least 8 or more characters"
        style="width:100%; padding:8px; border:1px solid #ccc; border-radius:5px;" />
      </td>
    </tr>
    <tr>
      <td style="font-size:20px;font-weight:bold;color:white;">Re-type Password</td>
      <td>
        <input type="password" name="txt_retype" id="txt_retype" placeholder="Re-type your password" required 
        style="width:100%; padding:8px; border:1px solid #ccc; border-radius:5px;" />
      </td>
    </tr>
    <tr>
      <td colspan="2" style="text-align:center; padding-top:15px;">
        <input type="submit" name="btn_change" id="btn_change" value="Change Password" 
        style="background:#28a745; color:#fff; border:none; padding:10px 20px; border-radius:5px; cursor:pointer; font-weight:bold;" />
        
        <input type="reset" name="btn_cancel" id="btn_cancel" value="Cancel" 
        style="background:#dc3545; color:#fff; border:none; padding:10px 20px; border-radius:5px; cursor:pointer; font-weight:bold; margin-left:10px;" />
      </td>
    </tr>
  </table>
</form>

</body>
</html>
<?php
include('Footer.php');
?>
