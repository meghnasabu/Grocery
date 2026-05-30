<?php
$Server="localhost";
$User="root";
$Password="";
$Db="db_grocerystoremanagementsystem";
 $con=mysqli_connect($Server,$User,$Password,$Db);
if(!$con)
{
	echo "Connection Error";
}

?>