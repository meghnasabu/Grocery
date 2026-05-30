<?php
include("../Assets/Connection/Connection.php");
session_start();
include('Head.php');
if (isset($_POST['btn_add']))
{
	$count=$_POST['txt_count'];
	$insQry="insert into tbl_stock(stock_quantity,stock_date,product_id) values('".$count."',curdate(),'".$_GET['pId']."')";
		if($con->query($insQry))
	{
		?>
        <script>
		alert("inserted");
		window.location="Stock.php?pId=<?php echo $_GET['pId']?>";
		</script>
        <?php
	}
}
if(isset($_GET['delid']))
{
	$delQry="delete from tbl_stock where stock_id='".$_GET['delid']."'";
	if($con->query($delQry))
	{
		?>
        <script>
		alert("Deleted");
		window.location="Stock.php?pId=<?php echo $_GET['pId']?>";
		</script>
        <?php
	}
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Product Stock</title>

<!-- ✅ Grocery Store Modern Styling -->
<style>
body{
    margin:0;
    font-family: 'Segoe UI', Arial, sans-serif;
    background:linear-gradient(135deg,#c2f0c2,#a8e6cf);
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:100vh;
}
form{
    background:#ffffff;
    padding:30px;
    border-radius:18px;
    box-shadow:0 8px 20px rgba(0,0,0,0.15);
    width:450px;
    transition:all 0.3s ease;
}
form:hover{
    transform:translateY(-4px);
    box-shadow:0 12px 24px rgba(0,0,0,0.2);
}
h2{
    text-align:center;
    color:#2d8659;
    margin-bottom:20px;
}
table{
    width:100%;
    border-collapse:collapse;
    font-size:15px;
    color:#2c3e50;
}
td{
    padding:10px;
}
input[type="text"]{
    width:100%;
    padding:10px;
    border:1px solid #b3d9b3;
    border-radius:8px;
    font-size:15px;
    outline:none;
    transition:0.3s;
}
input[type="text"]:focus{
    border-color:#2d8659;
    box-shadow:0 0 5px #2d8659;
}
input[type="submit"]{
    background:#2d8659;
    color:#fff;
    border:none;
    padding:10px 24px;
    font-size:15px;
    border-radius:8px;
    cursor:pointer;
    transition:0.3s;
}
input[type="submit"]:hover{
    background:#23904f;
}
hr{
    margin:25px 0;
    border:0;
    height:1px;
    background:#e0e0e0;
}
thead td{
    background:#2d8659;
    color:#fff;
    font-weight:bold;
}
tbody tr:nth-child(even){
    background:#f7fff7;
}
.delete-btn{
    text-decoration:none;
    background:#e74c3c;
    color:#fff;
    padding:6px 12px;
    border-radius:6px;
    font-size:14px;
    transition:0.3s;
    display:inline-block;
}
.delete-btn:hover{
    background:#c0392b;
}
</style>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <h2>Add Product Stock</h2>
  <!-- Add Stock Form -->
  <table>
    <tr>
      <td style="font-weight:bold;">Stock Count</td>
      <td><input type="text" name="txt_count" id="txt_count" /></td>
    </tr>
    <tr>
      <td colspan="2" style="text-align:center;">
        <input type="submit" name="btn_add" id="btn_add" value="Add" />
      </td>
    </tr>
  </table>

  <hr/>

  <!-- Stock List -->
  <table>
    <thead>
      <tr>
        <td>SI No</td>
        <td>Count</td>
        <td>Action</td>
      </tr>
    </thead>
    <tbody>
      <?php
      $i=0;
      $SelQry="select * from tbl_stock where product_id=".$_GET['pId'];
      $row=$con->query($SelQry);
      while($data=$row->fetch_assoc())
      {
          $i++;
      ?>
      <tr>
        <td><?php echo $i ?></td>
        <td><?php echo $data['stock_quantity']?></td>
        <td>
          <a class="delete-btn" href="Stock.php?delid=<?php echo $data['stock_id']?>&pId=<?php echo $_GET['pId']?>">Delete</a>
        </td>
      </tr>
      <?php
      }
      ?>
    </tbody>
  </table>
</form>
</body>
</html>
<?php
include('Footer.php');
?>

