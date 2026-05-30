<?php
include("../Assets/Connection/Connection.php");
include('Head.php');
$dname="";
$did="";
if(isset($_POST['btn_submit']))
{
	$cname=$_POST['txt_name'];
	$did=$_POST['txt_id'];
	if($did == "")
	{
		$Selqry="select * from tbl_category where category_name='".$cname."'";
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
	$insQry="insert into tbl_category(category_name) values('".$cname."')";
	if($con->query($insQry))
	{
		?>
        <script>
		alert("inserted");
		window.location="Category.php";
		</script>
        <?php
	}
		}
	
}
	else
	{
		$UpQry="update tbl_category set category_name='".$cname."' where category_id ='".$did."'";
		if($con->query($UpQry))
		{
		?>
        <script>
		alert("Updated");
		window.location="Category.php";
		</script>
        <?php
		}
		
	}
	
}
if(isset($_GET['delid']))
{
	$delQry="delete from tbl_category where category_id='".$_GET['delid']."'";
	if($con->query($delQry))
	{
		?>
        <script>
		alert("data deleted");
		window.location="Category.php";
		</script>
        <?php
	}
}
if(isset($_GET['editId']))
{
	$SelQry="select * from tbl_category where category_id='".$_GET['editId']."'";
	$res=$con->query($SelQry);
	$editdata=$res->fetch_assoc();
	$dname=$editdata['category_name'];
	$did=$editdata['category_id'];
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Category</title>
</head>

<body style="font-family: Arial, sans-serif; background:#f4f4f9; margin:0; padding:20px;">
<h2 style="text-align:center; color:#333;">Manage Categories</h2>

<form id="form1" name="form1" method="post" action="" style="max-width:500px; margin:0 auto; background:#fff; padding:20px; border-radius:8px; box-shadow:0px 0px 10px rgba(0,0,0,0.1);">
  <table width="100%" border="1" cellspacing="0" cellpadding="8" style="border-collapse:collapse; border:1px solid #ccc;">
    <tr style="background:#f2f2f2;">
      <td style="font-weight:bold;">Category Name</td>
      <td>
        <input type="text" name="txt_name" id="txt_name" style="width:95%; padding:8px; border:1px solid #ccc; border-radius:5px;" 
        title="Name Allows Only Alphabets,Spaces and First Letter Must Be Capital Letter"   
        pattern="^[A-Z]+[a-zA-Z ]*$" required value="<?php echo $dname?>" />
        <input type="hidden" name="txt_id" id="txt_id" value="<?php echo $did?>" />
      </td>
    </tr>
    <tr>
      <td colspan="2" style="text-align:center; padding:10px;">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" 
        style="background:#28a745; color:#fff; border:none; padding:10px 20px; border-radius:5px; cursor:pointer; font-size:16px;" />
      </td>
    </tr>
  </table>
</form>

<p>&nbsp;</p>

<div style="max-width:700px; margin:20px auto; background:#fff; padding:20px; border-radius:8px; box-shadow:0px 0px 10px rgba(0,0,0,0.1);">
  <table width="100%" border="1" cellspacing="0" cellpadding="8" style="border-collapse:collapse; border:1px solid #ccc;">
    <tr style="background:#007bff; color:#fff;">
      <td>SI No</td>
      <td>Category</td>
      <td colspan="2" style="text-align:center;">Action</td>
    </tr>
    <?php
	$i=0;
	$SelQry="select * from tbl_category";
	$row=$con->query($SelQry);
	while($data=$row->fetch_assoc())
	{
		$i++;
	?>
    <tr>
      <td><?php echo $i ?></td>
      <td><?php echo $data['category_name'] ?></td>
      <td style="text-align:center;"><a href="category.php?delid=<?php echo $data['category_id']?>" style="color:#dc3545; text-decoration:none; font-weight:bold;">Delete</a></td>
      <td style="text-align:center;"><a href="category.php?editId=<?php echo $data['category_id']?>" style="color:#007bff; text-decoration:none; font-weight:bold;">Edit</a></td>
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
