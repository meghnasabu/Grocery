<?php
include("../Assets/Connection/Connection.php");
session_start();
include('Head.php');
if(isset($_POST['btn_add']))
{
	$name=$_POST['txt_name'];
	$details=$_POST['txt_details'];
	$price=$_POST['txt_price'];
	$photo=$_FILES['file_photo']['name'];
	$path=$_FILES['file_photo']['tmp_name'];
	move_uploaded_file($path,"../Assets/Files/Shop/".$photo);
	$insQry="insert into tbl_product(product_name,product_details,product_price,product_photo,shop_id,subcategory_id) values('".$name."','".$details."','".$price."','".$photo."','".$_SESSION['sid']."','".$_POST['sel_subcategory']."')";
	if($con->query($insQry))
	{
		?>
        <script>
		alert("inserted");
		window.location="AddProduct.php";
		</script>
        <?php
	}
}

if(isset($_GET['delid']))
{
	$delQry="delete from tbl_product where product_id='".$_GET['delid']."'";
	if($con->query($delQry))
	{
		?>
        <script>
		alert("Deleted");
		window.location="AddProduct.php";
		</script>
        <?php
	}
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Add Product</title>

<style>
    body {
        font-family: Arial, sans-serif;
        background: #f9f9f9;
        padding: 20px;
    }
    h2 {
        text-align: center;
        color: #444;
    }
    table {
        border-collapse: collapse;
        width: 80%;
        margin: 20px auto;
        background: #fff;
        box-shadow: 0px 2px 8px rgba(0,0,0,0.1);
    }
    table th, table td {
        border: 1px solid #ccc;
        padding: 10px;
        text-align: center;
    }
    table th {
        background: #eee;
    }
    input[type="text"], select, input[type="file"] {
        width: 95%;
        padding: 8px;
        margin: 5px 0;
        border: 1px solid #bbb;
        border-radius: 4px;
    }
    input[type="submit"] {
        background: #28a745;
        color: #fff;
        border: none;
        padding: 10px 20px;
        border-radius: 5px;
        cursor: pointer;
    }
    input[type="submit"]:hover {
        background: #218838;
    }
    a {
        color: #007bff;
        text-decoration: none;
    }
    a:hover {
        text-decoration: underline;
    }
    img {
        border-radius: 8px;
        margin: 5px 0;
    }
</style>
</head>

<body>
<h2>Add New Product</h2>
<form action="" method="post" enctype="multipart/form-data" name="form1" id="form1">
  <table>
    <tr>
      <th>Name</th>
      <td><input type="text" name="txt_name" id="txt_name" /></td>
    </tr>
    <tr>
      <th>Details</th>
      <td><input type="text" name="txt_details" id="txt_details" /></td>
    </tr>
    <tr>
      <th>Price</th>
      <td><input type="text" name="txt_price" id="txt_price" /></td>
    </tr>
    <tr>
      <th>Photo</th>
      <td><input type="file" name="file_photo" id="file_photo" /></td>
    </tr>
    <tr>
      <th>Category</th>
      <td>
        <select name="sel_category" id="sel_category" onChange="getSubcategory(this.value)">
        <option>---Select---</option>
             <?php
		$selQry="select * from tbl_category";
		$row=$con->query($selQry);
		while($data=$row->fetch_assoc())
		{
		?>
        <option value=<?php echo $data['category_id']?>><?php echo $data['category_name']?></option>
        <?php
		}
		?>
        </select>
      </td>
    </tr>
    <tr>
      <th>Subcategory</th>
      <td>
        <select name="sel_subcategory" id="sel_subcategory">
        <option>---Select---</option>
        </select>
      </td>
    </tr>
    <tr>
      <td colspan="2" align="center">
        <input type="submit" name="btn_add" id="btn_add" value="Add" />
      </td>
    </tr>
  </table>

  <h2>Product List</h2>
  <table>
    <tr>
      <th>SI No</th>
      <th>Name</th>
      <th>Details</th>
      <th>Price</th>
      <th>Photo</th>
      <th>Action</th>
    </tr>
    <?php
	$i=0;
	$SelQry="select * from tbl_product";
	$row=$con->query($SelQry);
	while($data=$row->fetch_assoc())
	{
		$i++;
	?>
    <tr>
      <td><?php echo $i ?></td>
      <td><?php echo $data['product_name'] ?></td>
      <td><?php echo $data['product_details'] ?></td>
      <td><?php echo $data['product_price'] ?></td>
      <td><img width="120px" src="../Assets/Files/Shop/<?php echo $data['product_photo']?> "></td>
      <td><a href="AddProduct.php?delid=<?php echo $data['product_id']?>">Delete</a> | 
      <a href="Stock.php?pId=<?php echo $data['product_id']?>">Add Stock</a></td>
    </tr>
    <?php
	}
	?>
  </table>
</form>
</body>
</html>

<script src="../Assets/JQ/jQuery.js"></script> 
<script>
    function getSubcategory(cid) {
        $.ajax({
        url:"../Assets/Ajaxpages/Ajaxsubcategory.php?cid="+cid,
        success: function(html){
            $("#sel_subcategory").html(html);
        }
        });
    }
</script>
<?php
include('Footer.php');
?>
