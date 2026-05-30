<?php
include("../Assets/Connection/Connection.php");
include('Head.php');
if(isset($_POST['btn_submit']))
{
	$place=$_POST['sel_place'];
	$sname=$_POST['txt_name'];
	$saddress=$_POST['txt_address'];
	$smail=$_POST['txt_email'];
	$spass=$_POST['txt_password'];
	$scontact=$_POST['txt_contact'];
	$sphoto=$_FILES['file_photo']['name'];
	$path=$_FILES['file_photo']['tmp_name'];
	move_uploaded_file($path,"../Assets/Files/Shop/".$sphoto);
	$sproof=$_FILES['file_proof']['name'];
	$path2=$_FILES['file_proof']['tmp_name'];
	move_uploaded_file($path2,"../Assets/Files/Shop/".$sproof);
	
	$insQry="insert into tbl_shop(shop_name,shop_address,shop_email,shop_password,shop_contact,shop_photo,shop_proof,place_id) values('".$sname."','".$saddress."','".$smail."','".$spass."','".$scontact."','".$sphoto."','".$sproof."','".$place."')";
	if($con->query($insQry))
	{
		?>
        <script>
		alert("Shop Registered Successfully!");
		window.location="ShopRegistration.php";
		</script>
        <?php
	}
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>Shop Registration</title>
</head>

<body style="font-family: 'Segoe UI', sans-serif; background:linear-gradient(120deg,#fffde7,#f1f8e9); margin:0; padding:0;">

<div style="display:flex; justify-content:center; align-items:center; height:100vh;">
<form action="" method="post" enctype="multipart/form-data" 
      style="background:#fff; padding:30px; border-radius:15px; box-shadow:0px 6px 15px rgba(0,0,0,0.2); width:450px; border-top:6px solid #ff9800;">

  <h2 style="text-align:center; color:#ff9800; margin-bottom:20px;">🏪 Shop Registration</h2>
  
  <table width="100%" border="0" cellspacing="12">
    <tr>
      <td style="font-weight:bold; color:#333;">Name</td>
      <td><input type="text" name="txt_name" required 
        pattern="^[A-Z]+[a-zA-Z ]*$"
        title="Only Alphabets, Spaces and First Letter Must Be Capital Letter" 
        style="width:100%; padding:10px; border:1px solid #bbb; border-radius:8px;" /></td>
    </tr>
    <tr>
      <td style="font-weight:bold; color:#333;">Address</td>
      <td><textarea name="txt_address" rows="3" required 
        style="width:100%; padding:10px; border:1px solid #bbb; border-radius:8px;"></textarea></td>
    </tr>
    <tr>
      <td style="font-weight:bold; color:#333;">District</td>
      <td>
        <select name="sel_district" onChange="getPlace(this.value)" 
        style="width:100%; padding:10px; border:1px solid #bbb; border-radius:8px; background:#fffdf5;">
          <option>---select---</option>
          <?php
		  $selQry="select * from tbl_district";
		  $row=$con->query($selQry);
		  while($data=$row->fetch_assoc())
		  {
		  ?>
          <option value=<?php echo $data['district_id']?>><?php echo $data['district_name']?></option>
          <?php
		  }
		  ?>
        </select>
      </td>
    </tr>
    <tr>
      <td style="font-weight:bold; color:#333;">Place</td>
      <td>
        <select name="sel_place" id="sel_place"
        style="width:100%; padding:10px; border:1px solid #bbb; border-radius:8px; background:#fffdf5;">
          <option>---select---</option>
        </select>
      </td>
    </tr>
    <tr>
      <td style="font-weight:bold; color:#333;">Email</td>
      <td><input type="email" name="txt_email" required 
        style="width:100%; padding:10px; border:1px solid #bbb; border-radius:8px;" /></td>
    </tr>
    <tr>
      <td style="font-weight:bold; color:#333;">Password</td>
      <td><input type="password" name="txt_password" required
        pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" 
        title="At least 1 number, 1 uppercase, 1 lowercase and 8+ characters"
        style="width:100%; padding:10px; border:1px solid #bbb; border-radius:8px;" /></td>
    </tr>
    <tr>
      <td style="font-weight:bold; color:#333;">Contact</td>
      <td><input type="text" name="txt_contact" required 
        pattern="[7-9]{1}[0-9]{9}" 
        title="Phone number must start with 7-9 and contain 10 digits"
        style="width:100%; padding:10px; border:1px solid #bbb; border-radius:8px;" /></td>
    </tr>
    <tr>
      <td style="font-weight:bold; color:#333;">Photo</td>
      <td><input type="file" name="file_photo" required 
        style="width:100%; padding:6px; border:1px solid #bbb; border-radius:8px;" /></td>
    </tr>
    <tr>
      <td style="font-weight:bold; color:#333;">Proof</td>
      <td><input type="file" name="file_proof" required 
        style="width:100%; padding:6px; border:1px solid #bbb; border-radius:8px;" /></td>
    </tr>
    <tr>
      <td colspan="2" style="text-align:center;">
        <input type="submit" name="btn_submit" value="Register Shop" 
        style="background:#ff9800; color:#fff; padding:12px 25px; border:none; border-radius:8px; cursor:pointer; font-size:16px; font-weight:bold;"
        onmouseover="this.style.background='#e68900'" onmouseout="this.style.background='#ff9800'" />
      </td>
    </tr>
  </table>
</form>
</div>

<script src="../Assets/JQ/jQuery.js"></script> 
<script>
    function getPlace(did) {
        $.ajax({
        url:"../Assets/Ajaxpages/AjaxPlace.php?did="+did,
        success: function(html){
            $("#sel_place").html(html);
        }
        });
    }
</script>
</body>
</html>
<?php 
include('Footer.php');
?>