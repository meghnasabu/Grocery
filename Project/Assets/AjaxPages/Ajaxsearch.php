<?php
include("../Connection/Connection.php");

// 🔹 Build query
$SelQry = "SELECT * FROM tbl_shop s 
            INNER JOIN tbl_place p ON s.place_id = p.place_id 
            WHERE shop_status = '1'";

if (!empty($_GET['pid'])) {
    $SelQry .= " AND s.place_id=" . intval($_GET['pid']);
} elseif (!empty($_GET['did'])) {
    $SelQry .= " AND p.district_id=" . intval($_GET['did']);
}

$row = $con->query($SelQry);
?>

<!-- ✅ Card Grid Wrapper -->
<div class="shop-grid">
<?php
if ($row->num_rows > 0) {
    while ($data = $row->fetch_assoc()) {
?>
    <div class="shop-card">
        <img class="shop-logo" src="../Assets/Files/Shop/<?php echo $data['shop_photo']; ?>" alt="Shop Logo" />
        
        <h3 class="shop-name"><?php echo $data['shop_name']; ?></h3>
        <p class="shop-info"><strong>Email:</strong> <?php echo $data['shop_email']; ?></p>
        <p class="shop-info"><strong>Contact:</strong> <?php echo $data['shop_contact']; ?></p>

        <div class="shop-actions">
            <!-- <a class="btn view" href="Viewshop.php?viewId=<?php echo $data['shop_id']; ?>">View More</a> -->
            <a class="btn product" href="ViewProduct.php?viewpid=<?php echo $data['shop_id']; ?>">View Products</a>
        </div>
    </div>
<?php
    }
} else {
    echo "<p class='no-result'>No shops found.</p>";
}
?>
</div>

<!-- ✅ Styling -->

