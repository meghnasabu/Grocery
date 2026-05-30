<?php
include("../Assets/Connection/Connection.php");
$title="";
$complaint="";
session_start();
include('Head.php');
if(isset($_POST['btn_submit']))
{
	$title=$_POST['txt_title'];
	$complaint=$_POST['txt_complaint'];
	$insQry="insert into tbl_complaint(complaint_title,complaint_details,user_id)values('".$title."','".$complaint."','".$_SESSION['uid']."')";
	if($con->query($insQry))
	{
		?>
        <script>
        alert("submitted");
        window.location="complaint.php";
        </script>
        <?php
	}
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Complaint</title>
</head>
<style>
  body{
    background-image: url("../Assets/Images/Complaint.png") !important;
    background-size:cover;
    backdrop-filter: blur(4px);
    min-height:800px;
  }
  form
  {
    background-color:rgb(247, 255, 255) !important;
  }
  </style>
<body>

<form id="form1" name="form1" method="post" action="" style="max-width:600px; margin:auto; background:#5a5a5a; padding:25px; border-radius:10px; box-shadow:0 4px 12px rgba(0,0,0,0.2);">
  <h2 style="text-align:center; color:#333; margin-bottom:20px;">Submit Complaint</h2>
  <table border="0" cellpadding="10" cellspacing="0" style="width:100%;">
    <tr>
      <td style="width:30%; font-weight:bold; color:#555;">Title</td>
      <td><input type="text" name="txt_title" id="txt_title" required
      style="width:100%; padding:10px; border:1px solid #ccc; border-radius:5px;" /></td>
    </tr>
    <tr>
      <td style="width:30%; font-weight:bold; color:#555;">Complaint</td>
      <td><textarea name="txt_complaint" id="txt_complaint" cols="45" rows="5" required
      style="width:100%; padding:10px; border:1px solid #ccc; border-radius:5px; resize:none;"></textarea></td>
    </tr>
    <tr>
      <td colspan="2" style="text-align:center; padding-top:15px;">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" 
        style="background:#86a3c4; color:#fff; border:none; padding:10px 25px; border-radius:5px; cursor:pointer; font-weight:bold;" />
      </td>
    </tr>
  </table>
</form>

<!-- Complaint List -->
<div style="max-width:800px; margin:40px auto; background:#fff; padding:20px; border-radius:10px; box-shadow:0 4px 12px rgba(0,0,0,0.2);">
  <h2 style="text-align:center; color:#333; margin-bottom:20px;">My Complaints</h2>
  <table border="1" cellpadding="10" cellspacing="0" style="width:100%; border-collapse:collapse; text-align:center;">
    <tr style="background:#86a3c4; color:#fff;">
      <th>Sl No</th>
      <th>Title</th>
      <th>Content</th>
      <th>Reply</th>
    </tr>
     <?php
	$i=0;
	$selQry="select * from tbl_complaint where user_id='".$_SESSION['uid']."'";
	$row=$con->query($selQry);
	while($data=$row->fetch_assoc())
	{
		$i++;
    ?>
    <tr style="background:#f9f9f9; border-bottom:1px solid #ddd;">
      <td><?php echo $i ?></td>
      <td><?php echo $data['complaint_title']?></td>
      <td><?php echo $data['complaint_details']?></td>
      <td style="color:<?php echo ($data['complaint_reply']=="") ? '#999' : '#28a745'; ?>">
	    <?php echo ($data['complaint_reply']=="") ? "Pending" : $data['complaint_reply']; ?>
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
