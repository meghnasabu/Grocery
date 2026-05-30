<?php
include("../Assets/Connection/Connection.php");
session_start();
include('Head.php');
$sel="select * from tbl_shop where shop_id='".$_SESSION['sid']."'";
$res=$con->query($sel);
$data=$res->fetch_assoc();
if(isset($_POST['btn_update']))
{
	$old=$data['shop_password'];
	$oldpass=$_POST['txt_old'];
	$new=$_POST['txt_new'];
	$retype=$_POST['txt_retype'];
	if($old==$oldpass)
	{
		if($new==$retype)
		{
			 $upQry="update tbl_shop set shop_password='".$retype."' where shop_id='".$_SESSION['sid']."'";
			 if($con->query($upQry))
			 {
				 ?>
				 <script>
				 alert("Password Updated Successfully");
				 window.location="MyProfileShop.php";
				 </script>
				 <?php
			   }
			 else
			{
				?>
				<script>
					alert("Password Not Updated. Try Again!");
				</script>
				<?php
			}
		}
		else
		{
			?>
			<script>
				alert("New and Re-type password do not match!");
			</script>
			<?php
		}
	}
	else
	{
		?>
        <script>
		alert("Old password is incorrect!");
		</script>
        <?php
	}
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Change Password - Shop</title>
</head>
<body style="font-family:Arial, sans-serif; background:#f4f6f9; margin:0; padding:20px;">

<form name="form1" method="post" action="" 
      style="max-width:450px; margin:auto; background:#fff; padding:25px; 
             border-radius:12px; box-shadow:0 4px 12px rgba(0,0,0,0.1);">

  <h2 style="text-align:center; margin-bottom:20px; color:#333;">Change Password</h2>

  <table border="0" cellspacing="0" cellpadding="10" style="width:100%; border-collapse:collapse;">
    <tr>
      <td style="font-weight:bold; color:#555;">Old Password</td>
      <td>
        <input type="password" name="txt_old" id="txt_old" required 
               style="width:100%; padding:8px; border:1px solid #ccc; 
                      border-radius:6px; font-size:14px;">
      </td>
    </tr>
    <tr>
      <td style="font-weight:bold; color:#555;">New Password</td>
      <td>
        <input type="password" name="txt_new" id="txt_new" required 
               style="width:100%; padding:8px; border:1px solid #ccc; 
                      border-radius:6px; font-size:14px;">
      </td>
    </tr>
    <tr>
      <td style="font-weight:bold; color:#555;">Re-Type Password</td>
      <td>
        <input type="password" name="txt_retype" id="txt_retype" required 
               style="width:100%; padding:8px; border:1px solid #ccc; 
                      border-radius:6px; font-size:14px;">
      </td>
    </tr>
    <tr>
      <td colspan="2" style="text-align:center; padding-top:15px;">
        <input type="submit" name="btn_update" id="btn_update" value="Change Password" 
               style="background:#28a745; color:#fff; border:none; padding:10px 20px; 
                      border-radius:6px; font-size:15px; cursor:pointer; margin-right:10px;">
        <input type="reset" name="btn_cancel" id="btn_cancel" value="Cancel" 
               style="background:#dc3545; color:#fff; border:none; padding:10px 20px; 
                      border-radius:6px; font-size:15px; cursor:pointer;">
      </td>
    </tr>
  </table>
</form>

</body>
</html>
<?php
include('Footer.php');
?>
