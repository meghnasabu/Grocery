<?php
include("../Assets/Connection/Connection.php");
include('Head.php');
if(isset($_GET['aprvId']))
{
	$upQry="update tbl_shop set shop_status='1' where shop_id='".$_GET['aprvId']."'";
	if($con->query($upQry))
	{
		?>
        <script>
		alert("Approved");
		window.location="ViewShop.php";
		</script>
        <?php
	}
}
if(isset($_GET['rejId']))
{
	$upQry="update tbl_shop set shop_status='2' where shop_id='".$_GET['rejId']."'";
	if($con->query($upQry))
	{
		?>
        <script>
		alert("Rejected");
		window.location="ViewShop.php";
		</script>
        <?php
	}
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>View Shop</title>
</head>

<body style="font-family: Arial, sans-serif; background:#f4f7fb; margin:0; padding:20px;">

<h2 style="text-align:center; color:#2c3e50; margin-bottom:20px;">🏪 Registered Shops</h2>

<form id="form1" name="form1" method="post" action="" style="display:flex; justify-content:center;">
  <table width="95%" border="1" cellpadding="10" cellspacing="0"
         style="border-collapse:collapse; background:#fff; box-shadow:0px 4px 12px rgba(0,0,0,0.1); text-align:center; font-size:14px;">
    <tr style="background:#2c3e50; color:white; font-weight:bold;">
      <td>SI NO</td>
      <td>Name</td>
      <td>Email</td>
      <td>Contact</td>
      <td>Address</td>
      <td>Photo</td>
      <td>Proof</td>
      <td>District</td>
      <td>Place</td>
      <td>Action</td>
    </tr>
        <?php
	$i=0;
	$sel="select * from tbl_shop u inner join tbl_place p on u.place_id=p.place_id inner join tbl_district d on d.district_id=p.district_id";
	$row=$con->query($sel);
	while($data=$row->fetch_assoc())
	{
		$i++;
	?>
    <tr style="background:<?php echo $i%2==0 ? '#f9f9f9' : '#ffffff'; ?>;">
      <td><?php echo $i ?></td>
      <td style="font-weight:bold; color:#34495e;"><?php echo $data['shop_name']?></td>
      <td style="color:#2980b9;"><?php echo $data['shop_email']?></td>
	  <td style="color:#16a085;"><?php echo $data['shop_contact']?></td> 
      <td style="text-align:justify; color:#555;"><?php echo $data['shop_address']?></td>
      <td><img src="../Assets/Files/Shop/<?php echo $data['shop_photo']?>" width="120" height="120" style="border-radius:8px; border:2px solid #ddd;"/></td>
      <td><img src="../Assets/Files/Shop/<?php echo $data['shop_proof']?>" width="120" height="120" style="border-radius:8px; border:2px solid #ddd;"/></td> 
       <td><?php echo $data['district_name']?></td> 
       <td><?php echo $data['place_name']?></td>     
      <td>
        <a href="ViewShop.php?aprvId=<?php echo $data['shop_id']?>" 
           style="background:#27ae60; color:white; padding:6px 12px; text-decoration:none; border-radius:4px; font-size:13px; margin-right:5px; display:inline-block;">
           ✅ Approve
        </a>
        <a href="ViewShop.php?rejId=<?php echo $data['shop_id']?>" 
           style="background:#e74c3c; color:white; padding:6px 12px; text-decoration:none; border-radius:4px; font-size:13px; display:inline-block;">
           ❌ Reject
        </a>
      </td> 
    </tr> 
    <?php
	}
	?>
  </table>
</form>
</body>
</html>
<?php
include('Footer.php');
?>
