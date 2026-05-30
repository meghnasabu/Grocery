<?php
include("../Assets/Connection/Connection.php");
session_start();
include('Head.php');
if(isset($_POST['btn_submit']))
{
	$reply=$_POST['txt_reply'];
	$replyid=$_GET['replyid'];
	$upQry="update tbl_complaint set complaint_reply='".$reply."',complaint_status=1 where complaint_id ='".$replyid."'";
	if($con->query($upQry))
		{
		?>
        <script> 
		alert("Reply Sent")
		window.location="Reply.php";
		</script>
        <?php
		}
	
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Reply</title>
</head>

<body style="font-family:Arial, sans-serif; background:#f4f6f9; margin:0; padding:40px;">

<h2 style="text-align:center; color:#2c3e50; margin-bottom:20px;">Send Reply</h2>

<form id="form1" name="form1" method="post" action="" 
      style="max-width:600px; margin:0 auto; background:#fff; padding:25px; border-radius:10px; box-shadow:0 4px 8px rgba(0,0,0,0.1);">
  <table width="100%" border="0" cellspacing="10">
    <tr>
      <td style="font-weight:bold; color:#333; width:30%;">Reply</td>
      <td>
        <textarea name="txt_reply" id="txt_reply" cols="45" rows="5" 
                  style="width:100%; padding:10px; border:1px solid #ccc; border-radius:5px; font-size:14px; resize:vertical;"></textarea>
      </td>
    </tr>
    <tr>
      <td colspan="2" style="text-align:center; padding-top:15px;">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" 
               style="background:#007bff; color:#fff; padding:10px 25px; border:none; border-radius:5px; font-size:16px; font-weight:bold; cursor:pointer;" />
      </td>
    </tr>
  </table>
</form>

</body>
</html>
<?php
include('Footer.php');
?> 
