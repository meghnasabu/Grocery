<?php
include("../Assets/Connection/Connection.php");
include('Head.php');
$dname="";
$did="";
$dis_name="";
if(isset($_POST['btn_submit']))
{
	$place=$_POST['txt_place'];
	$district=$_POST['sel_district'];
	$did=$_POST['txt_id'];
	if($did == "")
	{
		$Selqry="select * from tbl_place where place_name='".$place."'";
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
			$insQry="insert into tbl_place(place_name,district_id) values('".$place."','".$district."')";
			if($con->query($insQry))
			{
				?>
				<script>
				alert("inserted");
				window.location="Place.php";
				</script>
				<?php
			}
		}
	}
	else
	{
		$UpQry="update tbl_place set place_name='".$place."', district_id='".$district."' where place_id ='".$did."'"; 
		if($con->query($UpQry))
		{
		?>
        <script> 
		alert("Updated");
		window.location="Place.php";
		</script>
        <?php
		}
		
	}
}
if(isset($_GET['delid']))
{
	$delQry="delete from tbl_place where place_id='".$_GET['delid']."'";
	if($con->query($delQry))
	{
		?>
        <script>
		alert("data deleted");
		window.location="Place.php";
		</script>
        <?php
	}
}
if(isset($_GET['editId']))
{
	$SelQry="select * from tbl_place where place_id='".$_GET['editId']."'";
	$res=$con->query($SelQry);
	$editdata=$res->fetch_assoc();
	$dname=$editdata['place_name'];
	$did=$editdata['place_id'];
	$dis_name=$editdata['district_id'];
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Place Management</title>
</head>

<body style="font-family:Arial, sans-serif; background:#f9f9f9; margin:0; padding:30px;">

<h2 style="text-align:center; color:#2c3e50; margin-bottom:20px;">Manage Places</h2>

<form id="form1" name="form1" method="post" action="" style="max-width:600px; margin:0 auto; background:#fff; padding:20px; border-radius:10px; box-shadow:0 4px 8px rgba(0,0,0,0.1);">
  <table width="100%" border="0" cellspacing="10">
    <tr>
      <td style="font-weight:bold; color:#333;">District</td>
      <td>
        <select name="sel_district" id="sel_district" style="padding:8px; width:100%; border:1px solid #ccc; border-radius:5px;">
        <option>---Select---</option>
        <?php
		$selQry="select * from tbl_district";
		$row=$con->query($selQry);
		while($data=$row->fetch_assoc())
		{
		?>
        <option
        <?php
        if($data['district_id']==$dis_name)
        {
        echo "Selected";
        }
         ?>
        value=<?php echo $data['district_id']?>><?php echo $data['district_name']?></option>
        <?php
		}
		?>
        </select>
      </td>
    </tr>
    <tr>
      <td style="font-weight:bold; color:#333;">Place</td>
      <td>
        <input type="text" name="txt_place" id="txt_place" 
               title="Name Allows Only Alphabets,Spaces and First Letter Must Be Capital Letter"   
               pattern="^[A-Z]+[a-zA-Z ]*$" required="required" 
               value="<?php echo $dname?>"
               style="padding:8px; width:100%; border:1px solid #ccc; border-radius:5px;" />
        <input type="hidden" name="txt_id" id="txt_id" value="<?php echo $did?>" />
      </td>
    </tr>
    <tr>
      <td colspan="2" style="text-align:center;">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" 
               style="background:#28a745; color:#fff; padding:10px 20px; border:none; border-radius:5px; cursor:pointer; font-size:16px; font-weight:bold;" />
      </td>
    </tr>
  </table>
</form>

<p style="margin:30px 0; text-align:center; font-size:18px; font-weight:bold; color:#2c3e50;">Places List</p>

<table width="80%" border="1" cellspacing="0" cellpadding="10" align="center" style="border-collapse:collapse; background:#fff; box-shadow:0 4px 8px rgba(0,0,0,0.1);">
    <tr style="background:#007bff; color:#fff; text-align:center;">
      <td>SI No</td>
      <td>Place</td>
      <td>District</td>
      <td>Action</td>
    </tr>
         <?php
	$i=0;
	$SelQry="select * from tbl_place p inner join tbl_district d on d.district_id=p.district_id";
	$row=$con->query($SelQry);
	while($data=$row->fetch_assoc()) 
	{
		$i++;
	?>
    <tr style="text-align:center; background:<?php echo $i%2==0 ? '#f2f2f2' : '#fff'; ?>;">
      <td><?php echo $i ?></td>
      <td><?php echo $data['place_name'] ?></td>
      <td><?php echo $data['district_name']?></td>
      <td> 
        <a href="Place.php?delid=<?php echo $data['place_id']?>" 
           style="color:#dc3545; font-weight:bold; text-decoration:none; margin-right:10px;">Delete</a> 
        | 
        <a href="Place.php?editId=<?php echo $data['place_id']?>" 
           style="color:#007bff; font-weight:bold; text-decoration:none; margin-left:10px;">Edit</a>
      </td>
    </tr>
    <?php
	}
	?>
</table>

</body>
</html>
<?php
include('Footer.php');
?> 
