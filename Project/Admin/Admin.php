<?php
include("../Assets/Connection/Connection.php");
include('Head.php');
$dname="";
$did="";
$email="";
$pass="";
if(isset($_POST['btn_submit']))
{
	$aname=$_POST['txt_name'];
	$mail=$_POST['txt_mail'];
	$apass=$_POST['txt_password'];
	$did=$_POST['txt_id'];
	if($did == "")
	{
		$Selqry="select * from tbl_admin where admin_email='".$mail."'"; 
		$row=$con->query($Selqry);
		if($data=$row->fetch_assoc())
		{
			?>
            <script>
			alert("Data Already Exist");
			</script>
            <?php
		} 
		else
		{
	$insQry="insert into tbl_admin(admin_name,admin_email,admin_password) values('".$aname."','".$mail."','".$apass."')";
	if($con->query($insQry))
	{
		?>
        <script>
		alert("inserted");
		window.location="Admin.php";
		</script>
        <?php
	}
	}
	
}
else
	{
		$UpQry="update tbl_admin set admin_name='".$aname."',admin_email='".$mail."',admin_password='".$apass."' where admin_id='".$did."'";
		if($con->query($UpQry))
		{
			?>
			<script>
			alert("updated");
			window.location="Admin.php";
			</script>
<?php
		}
	}
}
if(isset($_GET['delid']))		
{
	$delQry="delete from tbl_admin where admin_id='".$_GET['delid']."'";
	if($con->query($delQry))
	{
		?>
        <script>
		alert("data deleted");
		window.location="Admin.php";
		</script>
        <?php
	}
}
if(isset($_GET['editId']))
{
	$SelQry="select * from tbl_admin where admin_id='".$_GET['editId']."'";
	$res=$con->query($SelQry);
	$editdata=$res->fetch_assoc();
	$dname=$editdata['admin_name'];
	$did=$editdata['admin_id'];
	$email=$editdata['admin_email'];
	$pass=$editdata['admin_password'];
}
?>


<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Admin</title>
</head>

<body style="margin:0; font-family:Arial, sans-serif; background:linear-gradient(135deg,#d4fc79,#96e6a1); display:flex; justify-content:center; align-items:center; flex-direction:column; padding:30px;">

<form id="form1" name="form1" method="post" action="" style="background:#fff; padding:25px; border-radius:15px; box-shadow:0 6px 12px rgba(0,0,0,0.2); width:480px; margin-bottom:30px;">
  <h2 style="text-align:center; margin-bottom:20px; color:#2c3e50;">Admin Registration</h2>
  <table width="100%" border="0" cellpadding="10" cellspacing="0" style="border-collapse:collapse; font-size:15px; color:#2c3e50;">
    <tr>
      <td style="font-weight:bold;">Name</td>
      <td><input type="text" name="txt_name" id="txt_name" required 
                 title="Name Allows Only Alphabets,Spaces and First Letter Must Be Capital Letter" 
                 pattern="^[A-Z]+[a-zA-Z ]*$" 
                 value="<?php echo $dname?>" 
                 style="width:100%; padding:8px; border:1px solid #ccc; border-radius:6px;"/></td>
    </tr>
    <tr>
      <td style="font-weight:bold;">Email</td>
      <td><input type="email" name="txt_mail" id="txt_mail" required value="<?php echo $email?>"
                 style="width:100%; padding:8px; border:1px solid #ccc; border-radius:6px;"/></td>
    </tr>
    <tr>
      <td style="font-weight:bold;">Password</td>
      <td><input type="password" name="txt_password" id="txt_password" required 
                 pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" 
                 title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters" 
                 value="<?php echo $pass?>"
                 style="width:100%; padding:8px; border:1px solid #ccc; border-radius:6px;"/></td>
    </tr>
    <tr> 
      <td colspan="2" style="text-align:center; padding-top:15px;">
        <input type="hidden" name="txt_id" id="txt_id" value="<?php echo $did?>"/>
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" 
               style="background:#27ae60; color:#fff; border:none; padding:10px 20px; border-radius:8px; font-size:15px; cursor:pointer; box-shadow:0 3px 6px rgba(0,0,0,0.2);"/>
      </td>
    </tr>
  </table>
</form>

<!-- Admin List -->
<div style="background:#fff; padding:25px; border-radius:15px; box-shadow:0 6px 12px rgba(0,0,0,0.2); width:700px;">
  <h2 style="text-align:center; margin-bottom:20px; color:#2c3e50;">Admin List</h2>
  <table width="100%" border="0" cellpadding="10" cellspacing="0" style="border-collapse:collapse; font-size:15px; color:#2c3e50; text-align:center;">
    <tr style="background:#3498db; color:#fff;">
      <td>SI No</td>
      <td>Name</td>
      <td>Email</td>
      <td>Password</td>
      <td>Action</td>
    </tr>
     <?php
	$i=0;
	$SelQry="select * from tbl_admin";
	$row=$con->query($SelQry);
	while($data=$row->fetch_assoc())
	{
		$i++;
	?>
    <tr style="background:<?php echo ($i%2==0)?'#f8f9fa':'#ffffff'; ?>;">
      <td><?php echo $i ?></td>
      <td><?php echo $data['admin_name'] ?></td>
      <td><?php echo $data['admin_email'] ?></td>
      <td><?php echo $data['admin_password'] ?></td>
      <td>
        <a href="Admin.php?delid=<?php echo $data['admin_id']?>" 
           style="text-decoration:none; background:#e74c3c; color:#fff; padding:6px 12px; border-radius:6px; font-size:13px; box-shadow:0 2px 4px rgba(0,0,0,0.2);">Delete</a> 
        | 
        <a href="Admin.php?editId=<?php echo $data['admin_id']?>" 
           style="text-decoration:none; background:#f39c12; color:#fff; padding:6px 12px; border-radius:6px; font-size:13px; box-shadow:0 2px 4px rgba(0,0,0,0.2);">Edit</a>
      </td>
    </tr>
     <?php
	}
	?>
  </table>
</div>

</body>
</html>
<?php
include('Footer.php');
?>
