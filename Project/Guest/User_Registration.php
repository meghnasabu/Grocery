<?php
include("../Assets/Connection/Connection.php");
include('Head.php');
if(isset($_POST['btn_submit']))
{
	$place=$_POST['sel_place'];
	$uname=$_POST['txt_name'];
	$uaddress=$_POST['txt_address'];
	$umail=$_POST['txt_email'];
	$upass=$_POST['txt_password'];
	$repass=$_POST['txt_retype'];
	$ucontact=$_POST['txt_contact'];
	$uphoto=$_FILES['file_photo']['name'];
	$path=$_FILES['file_photo']['tmp_name'];
	move_uploaded_file($path,"../Assets/Files/User/".$uphoto);
	
	$insQry="insert into tbl_user(user_name,user_email,user_password,user_contact,user_photo,user_address,place_id) 
	         values('".$uname."','".$umail."','".$upass."','".$ucontact."','".$uphoto."','".$uaddress."','".$place."')";
	if($con->query($insQry))
	{
		?>
        <script>
		alert("inserted");
		window.location="User_Registration.php";
		</script>
        <?php
	}
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>Grocery Store - User Register</title>
</head>

<!-- Replace grocery.jpg with your grocery background image -->
<body style="font-family: 'Segoe UI', sans-serif; 
             margin:0; padding:0; 
             background:url('../Assets/Images/User.jpg') no-repeat center center fixed; 
             background-size:cover;">

<div style="display:flex; justify-content:center; align-items:center; height:100vh; backdrop-filter: brightness(0.9);">
  <form action="" method="post" enctype="multipart/form-data" 
        style="background:rgba(255,255,255,0.95); padding:20px; border-radius:10px; 
               box-shadow:0 6px 10px rgba(0,0,0,0.3); width:420px; border-top:5px solid #28a745;">
    <h2 style="text-align:center; margin-bottom:20px; color:#28a745;">🛒 Grocery Store Registration</h2>
    
    <table width="100%" border="0" cellspacing="12">
      <tr>
        <td style="font-weight:bold; color:#333;">Name</td>
        <td><input type="text" name="txt_name" required pattern="^[A-Z]+[a-zA-Z ]*$" 
        title="Name Allows Only Alphabets,Spaces and First Letter Must Be Capital Letter"
        style="width:100%; padding:10px; border:1px solid #bbb; border-radius:8px;" /></td>
      </tr>
      <tr>
        <td style="font-weight:bold; color:#333;">Address</td>
        <td><textarea name="txt_address" required rows="3" 
        style="width:100%; padding:10px; border:1px solid #bbb; border-radius:8px;"></textarea></td>
      </tr>
      <tr>
        <td style="font-weight:bold; color:#333;">District</td>
        <td>
          <select name="sel_district" onChange="getPlace(this.value)" 
          style="width:100%; padding:10px; border:1px solid #bbb; border-radius:8px; background:#f9fff9;">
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
          <select name="sel_place" id="sel_place" style="width:100%; padding:10px; border:1px solid #bbb; border-radius:8px; background:#f9fff9;">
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
        title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters" 
        style="width:100%; padding:10px; border:1px solid #bbb; border-radius:8px;" /></td>
      </tr>
      <tr>
        <td style="font-weight:bold; color:#333;">ReType</td>
        <td><input type="password" name="txt_retype" required 
        style="width:100%; padding:10px; border:1px solid #bbb; border-radius:8px;" /></td>
      </tr>
      <tr>
        <td style="font-weight:bold; color:#333;">Contact</td>
        <td><input type="text" name="txt_contact" pattern="[7-9]{1}[0-9]{9}" 
        title="Phone number with 7-9 and remaining 9 digits" required 
        style="width:100%; padding:10px; border:1px solid #bbb; border-radius:8px;" /></td>
      </tr>
      <tr>
        <td style="font-weight:bold; color:#333;">Photo</td>
        <td><input type="file" name="file_photo" required 
        style="width:100%; padding:6px; border:1px solid #bbb; border-radius:8px;" /></td>
      </tr>
      <tr>
        <td colspan="2" style="text-align:center;">
          <input type="submit" name="btn_submit" value="Register Now" 
          style="background:#28a745; color:white; padding:12px 25px; border:none; border-radius:8px; cursor:pointer; font-size:16px; font-weight:bold;" 
          onmouseover="this.style.background='#218838'" onmouseout="this.style.background='#28a745'" />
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
include('Footer.php')
?>