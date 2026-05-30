<?php
include('Head.php');
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>User Homepage</title>
</head>
<style>
  body{
    background-image: url("../Assets/Images/White.jpg") !important;
    background-size:cover;
    min-height:800px;
  }
  form
  {
    background-color:rgb(247, 255, 255) !important;
  }
  </style>

<body align="center">

   <p style="font-size:20px; font-style:italic; color:#2c3e50; max-width:600px; margin-bottom:40px; padding:15px 20px; background:rgba(255,255,255,0.9); border-left:6px solid #e67e22; border-radius:8px; box-shadow:0 4px 12px rgba(0,0,0,0.15);">
    “Shopping made simple, because your time is precious.”  
    <br/><span style="font-size:14px; font-weight:bold; color:#e67e22;">– Marto</span>
  </p>

  <div>
    <a href="Myprofile.php"
       style="text-decoration:none; background:#3498db; color:#fff; padding:12px 25px; margin:10px; border-radius:8px; font-size:16px; transition:0.3s; box-shadow:0 4px 8px rgba(0,0,0,0.2); display:inline-block;">
       My Profile
    </a>

    <a href="LogOut.php" 
       style="text-decoration:none; background:#e74c3c; color:#fff; padding:12px 25px; margin:10px; border-radius:8px; font-size:16px; transition:0.3s; box-shadow:0 4px 8px rgba(0,0,0,0.2); display:inline-block;">
       Logout
    </a>
  </div> 

</body>
</html>
<?php

include('Footer.php');
?>