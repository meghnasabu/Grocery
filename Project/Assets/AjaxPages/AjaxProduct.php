<?php
include("../Connection/Connection.php");
?>
<div class="product-container">
  <?php
  $i=0;
  $SelQry="select * from tbl_product s inner join tbl_subcategory p on s.subcategory_id=p.subcategory_id inner join tbl_category c on p.category_id=c.category_id where shop_id='".$_GET['shop']."'";
  
  if($_GET['sid']!= '') {
    $SelQry = $SelQry." and s.subcategory_id=".$_GET['sid'];
  }
  else if($_GET['cid']!= '') {
    $SelQry = $SelQry." and p.category_id=".$_GET['cid'];
  }
  
  $rows=$con->query($SelQry);
  
  while($data=$rows->fetch_assoc()) {
    $i++;
    
    // Calculate rating
    $average_rating = 0;
    $total_review = 0;
    $five_star_review = 0;
    $four_star_review = 0;
    $three_star_review = 0;
    $two_star_review = 0;
    $one_star_review = 0;
    $total_user_rating = 0;
    
    $query = "SELECT * FROM tbl_rating where product_id = '".$data["product_id"]."' ORDER BY rating_id DESC";
    $result = $con->query($query);
    
    while($row = $result->fetch_assoc()) {
      if($row["rating_count"] == '5') $five_star_review++;
      if($row["rating_count"] == '4') $four_star_review++;
      if($row["rating_count"] == '3') $three_star_review++;
      if($row["rating_count"] == '2') $two_star_review++;
      if($row["rating_count"] == '1') $one_star_review++;
      
      $total_review++;
      $total_user_rating += $row["rating_count"];
    }
    
    $average_rating = $total_review > 0 ? $total_user_rating / $total_review : 0;
  ?>
  
  <div class="product-card">
    <img src="../Assets/Files/Shop/<?php echo $data['product_photo']?>" class="product-image" alt="<?php echo $data['product_name']?>">
    
    <div class="product-info">
      <div class="product-name"><?php echo $data['product_name']?></div>
      <div class="product-details"><?php echo $data['product_details']?></div>
      <div class="product-price">₹<?php echo $data['product_price']?></div>
      
      <div class="product-category">
        <?php echo $data['category_name']?> / <?php echo $data['subcategory_name']?>
      </div>
      
      <div class="product-rating">
        <?php
        $full_stars = floor($average_rating);
        $has_half_star = ($average_rating - $full_stars) >= 0.5;
        
        for ($j = 1; $j <= 5; $j++) {
          if ($j <= $full_stars) {
            echo '<i class="fas fa-star star" style="color:#FC3"></i>';
          } elseif ($j == $full_stars + 1 && $has_half_star) {
            echo '<i class="fas fa-star-half-alt star" style="color:#FC3"></i>';
          } else {
            echo '<i class="far fa-star star" style="color:#999"></i>';
          }
        }
        
        if ($total_review > 0) {
          echo ' <span style="font-size:12px;color:#666">('.number_format($average_rating, 1).')</span>';
        }
        ?>
      </div>
      
      <a href="#" class="add-to-cart" onclick="AddtoCart(<?php echo $data['product_id']?>)">Add to Cart</a>
    </div>
  </div>
  
  <?php
  }
  ?>
</div>