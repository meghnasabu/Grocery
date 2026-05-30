<?php
include('Head.php');
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>shop homepage</title>
</head>

<body style="margin:0; font-family:Arial, sans-serif; background:linear-gradient(135deg,#ffecd2,#fcb69f); color:#333; display:flex; flex-direction:column; justify-content:center; align-items:center; height:100vh; text-align:center;">

  <h1 style="font-size:36px; color:#2c3e50; margin-bottom:10px; text-shadow:2px 2px 4px rgba(0,0,0,0.2);">
    Hai welcome to <span style="color:#e67e22;">Grocery World</span>
  </h1>

  <!-- Quote Section -->
  <p style="font-size:18px; font-style:italic; color:#555; max-width:600px; margin:10px auto; padding:15px 20px; background:rgba(255,255,255,0.7); border-radius:10px; box-shadow:0 4px 10px rgba(0,0,0,0.1);">
       “Dear Shop Partners, your growth is our success – keep serving with quality, and together we’ll build a stronger Grocery World.”
  </p>

  <div style="margin-top:20px;">
    <a href="MyProfileShop.php" 
       style="text-decoration:none; background:#3498db; color:#fff; padding:12px 25px; margin:10px; border-radius:8px; font-size:16px; transition:0.3s; box-shadow:0 4px 8px rgba(0,0,0,0.2); display:inline-block;">
       My Profile
    </a>
    <a href="AddProduct.php" 
       style="text-decoration:none; background:#2ecc71; color:#fff; padding:12px 25px; margin:10px; border-radius:8px; font-size:16px; transition:0.3s; box-shadow:0 4px 8px rgba(0,0,0,0.2); display:inline-block;">
       Add Stock
    </a>
  </div>

</body>
</html>
<?php
include('Footer.php');
?>

