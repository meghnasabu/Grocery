<?php
include("../Assets/Connection/Connection.php");
session_start(); 
include('Head.php');
$sel="select * from tbl_user u inner join tbl_place p on u.place_id=p.place_id inner join tbl_district d on d.district_id=p.district_id where user_id='".$_SESSION['uid']."'";
$res=$con->query($sel);
$data=$res->fetch_assoc()
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>My Profile</title>
</head>
<body>

<center>
  <form id="form1" name="form1" method="post" action=""
        style="background:#fff; padding:25px; border-radius:12px; 
               box-shadow:0 4px 12px rgba(0,0,0,0.1); width:400px;">
    
    <h2 style="text-align:center; color:#333; margin-bottom:20px;">My Profile</h2>
    
    <div style="text-align:center; margin-bottom:20px;">
      <img width="150px" height="150px" 
           src="../Assets/Files/User/<?php echo $data['user_photo'] ?>" 
           style="border-radius:50%; border:3px solid #007bff; object-fit:cover;" />
    </div>
    
    <table border="0" cellpadding="10" cellspacing="0" style="width:100%; text-align:left;">
      <tr>
        <td style="font-weight:bold; color:#555;">Name</td>
        <td><?php echo $data['user_name'] ?></td>
      </tr>
      <tr>
        <td style="font-weight:bold; color:#555;">Email</td>
        <td><?php echo $data['user_email'] ?></td>
      </tr>
      <tr>
        <td style="font-weight:bold; color:#555;">Contact</td>
        <td><?php echo $data['user_contact'] ?></td>
      </tr>
      <tr>
        <td style="font-weight:bold; color:#555;">Address</td>
        <td><?php echo $data['user_address'] ?></td>
      </tr>
      <tr>
        <td style="font-weight:bold; color:#555;">District</td>
        <td><?php echo $data['district_name'] ?></td>
      </tr>
      <tr>
        <td style="font-weight:bold; color:#555;">Place</td>
        <td><?php echo $data['place_name'] ?></td>
      </tr>
      <tr>
        <td colspan="2" style="text-align:center; padding-top:15px;">
          <a href="EditProfile.php" 
             style="text-decoration:none; background:#007bff; color:#fff; 
                    padding:8px 15px; border-radius:5px; margin-right:10px; 
                    font-size:14px; display:inline-block;">Edit Profile</a>
          <a href="ChangePassword.php" 
             style="text-decoration:none; background:#28a745; color:#fff; 
                    padding:8px 15px; border-radius:5px; font-size:14px; 
                    display:inline-block;">Change Password</a>
        </td>
      </tr>
    </table>
  </form>
</center>

</body>
</html>
<?php
include('Footer.php');
?>
