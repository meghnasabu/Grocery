<?php
include("../Assets/Connection/Connection.php");
include('Head.php');
$dname="";
$did="";
$dis_name="";
if(isset($_POST['btn_submit']))
{
	$sub_cat=$_POST['txt_subcategory'];
	$category=$_POST['sel_category'];
	$did=$_POST['txt_id'];
	if($did == "")
	{
		$Selqry="select * from tbl_subcategory where subcategory_name='".$sub_cat."'";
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
	$insQry="insert into tbl_subcategory(subcategory_name,category_id) values('".$sub_cat."','".$category."')";
	if($con->query($insQry))
	{
		?>
        <script> 
		alert("inserted");
		window.location="Subcategory.php";
		</script>
        <?php
	}
		}
	
}
	else
	{
		$UpQry="update tbl_subcategory set subcategory_name='".$sub_cat."', category_id='".$category."' where subcategory_id ='".$did."'"; 
		if($con->query($UpQry))
		{
		?>
        <script> 
		alert("Updated");
		window.location="Subcategory.php";
		</script>
        <?php
		}
		
	}
}
if(isset($_GET['delid']))
{
	$delQry="delete from tbl_subcategory where 	subcategory_id='".$_GET['delid']."'";
	if($con->query($delQry))
	{
		?>
        <script>
		alert("data deleted");
		window.location="Subcategory.php";
		</script>
        <?php
	}
}
if(isset($_GET['editId']))
{
	$SelQry="select * from tbl_subcategory where subcategory_id='".$_GET['editId']."'";
	$res=$con->query($SelQry);
	$editdata=$res->fetch_assoc();
	$dname=$editdata['subcategory_name'];
	$did=$editdata['subcategory_id'];
	$dis_name=$editdata['category_id'];
}
?> 
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Subcategory</title>
</head>

<body style="font-family:Arial, sans-serif; background:#f4f7fb; margin:0; padding:30px;">

<h2 style="text-align:center; color:#2c3e50; margin-bottom:20px;">Manage Subcategories</h2>

<form id="form1" name="form1" method="post" action=""
      style="max-width:700px; margin:0 auto; background:#fff; padding:20px; border-radius:10px; box-shadow:0px 4px 8px rgba(0,0,0,0.1);">

  <table width="100%" border="0" cellspacing="10">
    <tr>
      <td style="font-weight:bold; color:#333; width:40%;">Category</td>
      <td>
        <select name="sel_category" id="sel_category"
                style="width:100%; padding:8px; border:1px solid #ccc; border-radius:5px; font-size:14px;">
        <option>---select---</option>
        <?php
		$selQry="select * from tbl_category";
		$row=$con->query($selQry);
		while($data=$row->fetch_assoc())
		{
		?>
        <option
        <?php
        if($data['category_id']==$dis_name)
        {
        echo "Selected";
        }
         ?>
        value=<?php echo $data['category_id']?>><?php echo $data['category_name']?></option>
        <?php
		}
		?>
        </select>
      </td>
    </tr>
    <tr>
      <td style="font-weight:bold; color:#333;">SubCategory Name</td>
      <td>
        <input type="text" name="txt_subcategory" id="txt_subcategory" 
               title="Name Allows Only Alphabets,Spaces and First Letter Must Be Capital Letter" 
               pattern="^[A-Z]+[a-zA-Z ]*$" required="required" 
               value="<?php echo $dname?>" 
               style="width:100%; padding:8px; border:1px solid #ccc; border-radius:5px; font-size:14px;" />
        <input type="hidden" name="txt_id" id="txt_id" value="<?php echo $did?>" />
      </td>
    </tr>
    <tr>
      <td colspan="2" style="text-align:center; padding-top:15px;">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" 
               style="background:#007bff; color:#fff; padding:10px 20px; border:none; border-radius:5px; font-size:15px; cursor:pointer; font-weight:bold;" />
      </td>
    </tr>
  </table>
</form>

<p style="margin-top:40px;"></p>

<table width="90%" border="0" cellspacing="0" cellpadding="10" align="center" 
       style="background:#fff; border-collapse:collapse; box-shadow:0px 4px 8px rgba(0,0,0,0.1); border-radius:10px; overflow:hidden;">
  <tr style="background:#007bff; color:#fff; text-align:center; font-weight:bold;">
      <td>SI No</td>
      <td>SubCategory</td>
      <td>Category</td>
      <td>Action</td>
  </tr>
  <?php
	$i=0;
	$SelQry="select * from tbl_subcategory p inner join tbl_category d on d.category_id=p.category_id";
	$row=$con->query($SelQry);
	while($data=$row->fetch_assoc()) 
	{
		$i++;
	?>
    <tr style="text-align:center; background:<?php echo $i%2==0 ? '#f9f9f9' : '#ffffff'; ?>;">
      <td><?php echo $i ?></td>
      <td><?php echo $data['subcategory_name'] ?></td>
      <td><?php echo $data['category_name']?></td>
      <td>
        <a href="Subcategory.php?delid=<?php echo $data['subcategory_id']?>" 
           style="color:#e74c3c; text-decoration:none; font-weight:bold; margin-right:10px;">Delete</a>
        <a href="Subcategory.php?editId=<?php echo $data['subcategory_id']?>" 
           style="color:#27ae60; text-decoration:none; font-weight:bold;">Edit</a>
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
