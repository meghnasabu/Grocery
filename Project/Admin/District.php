<?php
include("../Assets/Connection/Connection.php");
include('Head.php');
$dname="";
$did="";
if(isset($_POST['btn_submit']))
{
	$district=$_POST['txt_district'];
	$did=$_POST['txt_id'];
	if($did == "")
	{
		$Selqry="select * from tbl_district where district_name='".$district."'";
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
			$insQry="insert into tbl_district(district_name) values('".$district."')";
			if($con->query($insQry))
			{
			?>
        	<script>
			alert("Inserted");
			window.location="District.php";
			</script>
        	<?php
			}
		}
	}
	else
	{
		$UpQry="update tbl_district set district_name='".$district."' where district_id ='".$did."'";
		if($con->query($UpQry))
		{
		?>
        <script>
		alert("Updated");
		window.location="District.php";
		</script>
        <?php
		}
	}
}
if(isset($_GET['delid']))
{
	$delQry="delete from tbl_district where district_id='".$_GET['delid']."'";
	if($con->query($delQry))
	{
		?>
        <script>
		alert("Data deleted");
		window.location="District.php";
		</script>
        <?php
	}
}
if(isset($_GET['editId']))
{
	$SelQry="select * from tbl_district where district_id='".$_GET['editId']."'";
	$res=$con->query($SelQry);
	$editdata=$res->fetch_assoc();
	$dname=$editdata['district_name'];
	$did=$editdata['district_id'];
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>District</title>
</head>

<body style="font-family: Arial, sans-serif; background:#f4f4f9; margin:0; padding:20px;">
<h2 style="text-align:center; color:#333;">Manage Districts</h2>

<form id="form1" name="form1" method="post" action="" 
      style="max-width:500px; margin:0 auto; background:#fff; padding:20px; border-radius:8px; box-shadow:0 0 10px rgba(0,0,0,0.1);">
  <table width="100%" border="1" cellspacing="0" cellpadding="8" 
         style="border-collapse:collapse; border:1px solid #ccc;">
    <tr style="background:#f2f2f2;">
      <td style="font-weight:bold;">District Name</td>
      <td>
         <input type="text" name="txt_district" id="txt_district" 
                style="width:95%; padding:8px; border:1px solid #ccc; border-radius:5px;" 
                title="Name Allows Only Alphabets,Spaces and First Letter Must Be Capital Letter"   
                pattern="^[A-Z]+[a-zA-Z ]*$" required="required" value="<?php echo $dname?>" />
         <input type="hidden" name="txt_id" id="txt_id" value="<?php echo $did?>" />
      </td>
    </tr>
    <tr>
      <td colspan="2" style="text-align:center; padding:10px;">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" 
               style="background:#28a745; color:#fff; border:none; padding:10px 20px; 
                      border-radius:5px; cursor:pointer; font-size:16px;" />
      </td>
    </tr>
  </table>
</form>

<p>&nbsp;</p>

<div style="max-width:700px; margin:20px auto; background:#fff; padding:20px; border-radius:8px; box-shadow:0 0 10px rgba(0,0,0,0.1);">
  <table width="100%" border="1" cellspacing="0" cellpadding="8" 
         style="border-collapse:collapse; border:1px solid #ccc;">
    <tr style="background:#007bff; color:#fff;">
      <td>Sl No</td>
      <td>District</td>
      <td style="text-align:center;">Action</td>
    </tr>
    <?php
	$i=0;
	$SelQry="select * from tbl_district";
	$row=$con->query($SelQry);
	while($data=$row->fetch_assoc())
	{
		$i++;
	?>
    <tr>
      <td><?php echo $i ?></td>
      <td><?php echo $data['district_name']?></td>
      <td style="text-align:center;">
        <a href="District.php?delid=<?php echo $data['district_id']?>" 
           style="color:#dc3545; text-decoration:none; font-weight:bold; margin-right:10px;">Delete</a> 
        <a href="District.php?editId=<?php echo $data['district_id']?>" 
           style="color:#007bff; text-decoration:none; font-weight:bold;">Edit</a>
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
