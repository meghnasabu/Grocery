<?php
include("../Assets/Connection/Connection.php");
session_start();
include('Head.php');
if (isset($_POST['btn_update']))
{
	$name=$_POST['txt_name'];
	$email=$_POST['txt_email'];
	$contact=$_POST['txt_contact'];
	$address=$_POST['txt_address'];
	$upQry="update tbl_shop set shop_name='".$name."',shop_email='".$email."',shop_contact='".$contact."',shop_address='".$address."' where shop_id='".$_SESSION['sid']."'";
	if ($con->query($upQry))
	{
		?>
        <script>
		alert("Profile Updated Successfully!");
		window.location="MyProfileShop.php";
		</script>
     <?php   
	}
}
$sel="select * from tbl_shop where shop_id='".$_SESSION['sid']."'";
$res=$con->query($sel);
$data=$res->fetch_assoc()
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Edit Profile - Shop</title>
</head>

<body style="font-family:Arial, sans-serif; background:#f8f9fa; margin:0; padding:20px;">

<form id="form1" name="form1" method="post" action=""
      style="max-width:500px; margin:auto; background:#fff; padding:25px; 
             border-radius:12px; box-shadow:0 4px 12px rgba(0,0,0,0.1);">

  <h2 style="text-align:center; margin-bottom:20px; color:#333;">Edit Shop Profile</h2>

  <table border="0" cellspacing="0" cellpadding="10" style="width:100%; border-collapse:collapse;">
    <tr>
      <td style="font-weight:bold; color:#555;">Name</td>
      <td>
        <input type="text" name="txt_name" id="txt_name" 
               value="<?php echo $data['shop_name'] ?>" required
               style="width:100%; padding:8px; border:1px solid #ccc; 
                      border-radius:6px; font-size:14px;">
      </td>
    </tr>
    <tr>
      <td style="font-weight:bold; color:#555;">Email</td>
      <td>
        <input type="email" name="txt_email" id="txt_email" 
               value="<?php echo $data['shop_email'] ?>" required
               style="width:100%; padding:8px; border:1px solid #ccc; 
                      border-radius:6px; font-size:14px;">
      </td>
    </tr>
    <tr>
      <td style="font-weight:bold; color:#555;">Contact</td>
      <td>
        <input type="text" name="txt_contact" id="txt_contact" 
               value="<?php echo $data['shop_contact'] ?>" required 
               pattern="[7-9]{1}[0-9]{9}" 
               title="Phone number must start with 7-9 and be 10 digits long"
               style="width:100%; padding:8px; border:1px solid #ccc; 
                      border-radius:6px; font-size:14px;">
      </td>
    </tr>
    <tr>
      <td style="font-weight:bold; color:#555;">Address</td>
      <td>
        <textarea name="txt_address" id="txt_address" cols="45" rows="4" required
                  style="width:100%; padding:8px; border:1px solid #ccc; 
                         border-radius:6px; font-size:14px; resize:none;"><?php echo $data['shop_address']?></textarea>
      </td>
    </tr>
    <tr>
      <td colspan="2" style="text-align:center; padding-top:15px;">
        <input type="submit" name="btn_update" id="btn_update" value="Update" 
               style="background:#007bff; color:#fff; border:none; padding:10px 20px; 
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
