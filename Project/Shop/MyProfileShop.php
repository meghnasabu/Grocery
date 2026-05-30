<?php
include("../Assets/Connection/Connection.php");
session_start();
include('Head.php');
$sel="select * from tbl_shop u inner join tbl_place p on u.place_id=p.place_id inner join tbl_district d on d.district_id=p.district_id where shop_id='".$_SESSION['sid']."'";
$res=$con->query($sel);
$data=$res->fetch_assoc()
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>MyProfile Shop</title>
</head>

<body style="margin:0; font-family:Arial, sans-serif; background:linear-gradient(135deg,#d4fc79,#96e6a1); display:flex; justify-content:center; align-items:center; height:100vh;">

<form id="form1" name="form1" method="post" action="" style="background:#fff; padding:30px; border-radius:15px; box-shadow:0 6px 12px rgba(0,0,0,0.2);">
  <table width="300" border="0" cellpadding="8" cellspacing="0" style="border-collapse:collapse; width:100%; font-size:16px; color:#2c3e50;">
    <tr>
      <td colspan="2" style="text-align:center; padding-bottom:15px;">
        <img width="200px" style="border-radius:12px; box-shadow:0 4px 10px rgba(0,0,0,0.3);" src="../Assets/Files/Shop/<?php echo $data['shop_photo']?> ">
      </td>
    </tr>
    <tr style="background:#f8f9fa;">
      <td style="font-weight:bold; padding:12px; border-bottom:1px solid #ddd;">Name</td>
      <td style="padding:12px; border-bottom:1px solid #ddd;"><?php echo $data['shop_name']?></td>
    </tr>
    <tr>
      <td style="font-weight:bold; padding:12px; border-bottom:1px solid #ddd;">Email</td>
      <td style="padding:12px; border-bottom:1px solid #ddd;"><?php echo $data['shop_email']?></td>
    </tr>
    <tr style="background:#f8f9fa;">
      <td style="font-weight:bold; padding:12px; border-bottom:1px solid #ddd;">Contact</td>
      <td style="padding:12px; border-bottom:1px solid #ddd;"><?php echo $data['shop_contact']?></td>
    </tr>
    <tr>
      <td style="font-weight:bold; padding:12px; border-bottom:1px solid #ddd;">Address</td>
      <td style="padding:12px; border-bottom:1px solid #ddd;"><?php echo $data['shop_address']?></td>
    </tr>
    <tr style="background:#f8f9fa;">
      <td style="font-weight:bold; padding:12px; border-bottom:1px solid #ddd;">District</td>
      <td style="padding:12px; border-bottom:1px solid #ddd;"><?php echo $data['district_name']?></td>
    </tr>
    <tr>
      <td style="font-weight:bold; padding:12px; border-bottom:1px solid #ddd;">Place</td>
      <td style="padding:12px; border-bottom:1px solid #ddd;"><?php echo $data['place_name']?></td>
    </tr>
    <tr>
      <td colspan="2" style="text-align:center; padding-top:20px;">
        <a href="EditProfileShop.php" style="text-decoration:none; background:#3498db; color:#fff; padding:10px 20px; margin:5px; border-radius:8px; font-size:14px; box-shadow:0 3px 6px rgba(0,0,0,0.2);">Edit Shop Profile</a>
        <a href="ChangePasswordShop.php" style="text-decoration:none; background:#e67e22; color:#fff; padding:10px 20px; margin:5px; border-radius:8px; font-size:14px; box-shadow:0 3px 6px rgba(0,0,0,0.2);">Change Shop Password</a>
      </td>
    </tr>
  </table>
</form>

</body>
</html>
<?php
include('Footer.php');
?>
