<?php
include("../Assets/Connection/Connection.php");
session_start();
include('Head.php');
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>View Complaint</title>
</head>

<body style="font-family: Arial, sans-serif; background: #f4f7fb; margin:0; padding:20px;">

<h2 style="text-align:center; color:#2c3e50; margin-bottom:20px;">📢 View Complaints</h2>

<form id="form1" name="form1" method="post" action="" style="display:flex; justify-content:center;">
  <table width="80%" border="1" cellpadding="10" cellspacing="0" 
         style="border-collapse:collapse; background:#fff; box-shadow:0px 4px 10px rgba(0,0,0,0.1); text-align:center; font-size:14px;">
    <tr style="background:#2c3e50; color:white; font-weight:bold;">
      <td>SI NO</td>
      <td>Name</td>
      <td>Title</td>
      <td>Content</td>
      <td>Action</td>
    </tr>
     <?php
	$i=0;
	$selQry="select * from tbl_complaint c inner join tbl_user u on u.user_id=c.user_id";
	$row=$con->query($selQry);
	while($data=$row->fetch_assoc())
	{
		$i++;
    ?>
     <tr style="background:<?php echo $i%2==0 ? '#f9f9f9' : '#ffffff'; ?>;">
      <td><?php echo $i ?></td>
      <td style="color:#34495e; font-weight:bold;"><?php echo $data['user_name'] ?></td>
      <td style="color:#2980b9;"><?php echo $data['complaint_title']?></td>
      <td style="text-align:justify; color:#555;"><?php echo $data['complaint_details']?></td>
      <td>
        <a href="Reply.php?replyid=<?php echo $data['complaint_id']?>" 
           style="background:#27ae60; color:white; padding:6px 12px; text-decoration:none; border-radius:4px; font-size:13px; transition:0.3s;">
           Reply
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
