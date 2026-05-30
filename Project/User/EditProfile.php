<?php
include("../Assets/Connection/Connection.php");
session_start();
include('Head.php');
if (isset($_POST['btn_submit']))
{
	$name=$_POST['txt_name'];
	$email=$_POST['txt_email'];
	$contact=$_POST['txt_contact'];
	$address=$_POST['txt_address'];
	$upQry="update tbl_user set user_name='".$name."',user_email='".$email."',user_contact='".$contact."',user_address='".$address."' where user_id='".$_SESSION['uid']."'";
	if($con->query($upQry))
	{
		?>
		<script>
		alert("updated");
		window.location="EditProfile.php";
		</script>
		<?php
	}
}
$sel="select * from tbl_user where user_id='".$_SESSION['uid']."'";
$res=$con->query($sel);
$data=$res->fetch_assoc()
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Edit Profile</title>
</head>
<style>
  body{
    background-image:url('../Assets/Images/Log.jpg');
    background-size:cover;
    backdrop-filter: blur(4px);
    min-height:800px;
  }
  </style>
<body>

<form id="form1" name="form1" method="post" action="" 
      style="max-width:600px; margin:auto; background:#fff; padding:25px; border-radius:10px; 
             box-shadow:0 4px 12px rgba(0,0,0,0.2);">
  <h2 style="text-align:center; color:#333; margin-bottom:20px;">Edit Profile</h2>
  
  <table border="0" cellpadding="10" cellspacing="0" style="width:100%;">
    <tr>
      <td style="width:30%; font-weight:bold; color:#555;">Name</td>
      <td>
        <input type="text" name="txt_name" id="txt_name" 
               required title="Name Allows Only Alphabets,Spaces and First Letter Must Be Capital Letter" 
               pattern="^[A-Z]+[a-zA-Z ]*$" 
               value="<?php echo $data['user_name'] ?>" 
               style="width:100%; padding:10px; border:1px solid #ccc; border-radius:5px;" />
      </td>
    </tr>
    <tr>
      <td style="font-weight:bold; color:#555;">Email</td>
      <td>
        <input type="email" name="txt_email" id="txt_email" 
               value="<?php echo $data['user_email'] ?>" 
               style="width:100%; padding:10px; border:1px solid #ccc; border-radius:5px;" />
      </td>
    </tr>
    <tr>
      <td style="font-weight:bold; color:#555;">Contact</td>
      <td>
        <input type="text" name="txt_contact" id="txt_contact" 
               title="Phone number with 7-9 and remaining 9 digits with 0-9"     
               pattern="[7-9]{1}[0-9]{9}" required="required" 
               value="<?php echo $data['user_contact'] ?>" 
               style="width:100%; padding:10px; border:1px solid #ccc; border-radius:5px;" />
      </td>
    </tr>
    <tr>
      <td style="font-weight:bold; color:#555;">Address</td>
      <td>
        <textarea name="txt_address" id="txt_address" cols="45" rows="5" 
                  style="width:100%; padding:10px; border:1px solid #ccc; border-radius:5px; resize:none;"><?php echo $data['user_address'] ?></textarea>
      </td>
    </tr>
    <tr>
      <td colspan="2" style="text-align:center; padding-top:15px;">
        <input type="submit" name="btn_submit" id="btn_submit" value="Update" 
               style="background:#28a745; color:#fff; border:none; padding:12px 30px; 
                      border-radius:5px; cursor:pointer; font-weight:bold;" 
               onmouseover="this.style.backgroundColor='#0056b3'" 
               onmouseout="this.style.backgroundColor='#007bff'" />
      </td>
    </tr>
  </table>
</form>

</body>
</html>
<?php 
include('Footer.php');
?>
