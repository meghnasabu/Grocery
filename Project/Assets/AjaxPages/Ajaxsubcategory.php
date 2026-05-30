<option value="">--select--</option>
<?php
include("../Connection/Connection.php");

$selQry="select * from tbl_subcategory where category_id='".$_GET['cid']."'";
$row=$con->query($selQry);
while($data=$row->fetch_assoc())
{
	?>
    <option value="<?php echo $data['subcategory_id']?>"><?php echo $data['subcategory_name'] ?></option>
    <?php
}


?>