<?php
include("../Assets/Connection/Connection.php");
include('Head.php');
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>User Viewproduct</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
<style>
  .product-container {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    padding: 20px;
    justify-content: center;
  }
  
  .product-card {
    width: 280px;
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    transition: transform 0.3s ease;
    background: white;
  }
  
  .product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 12px rgba(0,0,0,0.15);
  }
  
  .product-image {
    width: 100%;
    height: 200px;
    object-fit: cover;
    border-bottom: 1px solid #eee;
  }
  
  .product-info {
    padding: 15px;
  }
  
  .product-name {
    font-size: 18px;
    font-weight: bold;
    margin-bottom: 8px;
    color: #333;
  }
  
  .product-details {
    font-size: 14px;
    color: #666;
    margin-bottom: 10px;
    height: 40px;
    overflow: hidden;
    text-overflow: ellipsis;
  }
  
  .product-price {
    font-size: 16px;
    font-weight: bold;
    color: #e53935;
    margin-bottom: 10px;
  }
  
  .product-category {
    font-size: 12px;
    color: #888;
    margin-bottom: 5px;
  }
  
  .product-rating {
    margin: 10px 0;
    text-align: center;
  }
  
  .add-to-cart {
    display: block;
    width: 100%;
    padding: 8px;
    background-color: #4CAF50;
    color: white;
    text-align: center;
    text-decoration: none;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    transition: background-color 0.3s;
  }
  
  .add-to-cart:hover {
    background-color: #388E3C;
  }
  
  .star {
    font-size: 18px;
    margin: 0 2px;
  }
</style>
</head>

<body onload="getProduct()">
<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1">
    <tr>
      <td>Category</td>
      <td><label for="sel_category"></label>
        <select name="sel_category" id="sel_category" onChange="getSubcategory(this.value),getProduct()">
        <option value="">---Select---</option>
                     <?php
		$selQry="select * from tbl_category";
		$row=$con->query($selQry);
		while($data=$row->fetch_assoc())
		{
		?>
        <option
        value=<?php echo $data['category_id']?>><?php echo $data['category_name']?></option>
        <?php
		}
		?>
      </select></td>
      <td>Subcategory</td>
      <td><label for="sel_subcategory"></label>
        <select name="sel_subcategory" id="sel_subcategory" onchange="getProduct()">
        <option value="">---Select---</option>
      </select></td>
    </tr>
  </table>
  <p>&nbsp;</p>
  <div id="result"></div>
</form>
</body>
</html>
<script src="../Assets/JQ/jQuery.js"></script> 


<script>
    function getSubcategory(cid) 
    {

        $.ajax({
        url:"../Assets/Ajaxpages/Ajaxsubcategory.php?cid="+cid,
        success: function(html){
            $("#sel_subcategory").html(html);
        }
        });
    }
	 function getProduct() 
    {

        var cid = document.getElementById('sel_category').value;
		var sid = document.getElementById('sel_subcategory').value;
		var shid = <?php echo $_GET['viewpid']; ?>;
		$.ajax({
        url:"../Assets/Ajaxpages/AjaxProduct.php?sid="+sid+"&cid="+cid+"&shop="+shid,
        success: function(html){
            $("#result").html(html);
        }
        });
    }
 	function AddtoCart(pid)
	{

		$.ajax({url:"../Assets/AjaxPages/AjaxAddCart.php?id="+ pid,
		success:function(result)
		{
			alert(result)
		}});
	}
	
	</script>
  <?php
include('Footer.php');
?>