<?php
include("../Assets/Connection/Connection.php");
session_start();
include('Head.php');             
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>My Booking History</title>
<style>
    body {
        font-family: 'Arial', sans-serif;
        background-color: #f8f9fa;
        margin: 0;
        padding: 20px;
    }
    .booking-container {
        max-width: 1000px;
        margin: 0 auto;
    }
    .booking-card {
        background-color: white;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        margin-bottom: 30px;
        overflow: hidden;
        transition: transform 0.3s ease;
    }
    .booking-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 6px 16px rgba(0,0,0,0.12);
    }
    .booking-header {
        background: linear-gradient(135deg, #4a6fa5 0%, #3a5a8a 100%);
        color: white;
        padding: 18px 25px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
    }
    .booking-details {
        padding: 25px;
    }
    .product-item {
        display: flex;
        align-items: center;
        padding: 15px;
        border-bottom: 1px solid #f0f0f0;
        transition: background-color 0.2s;
        position: relative;
    }
    .product-item:hover {
        background-color: #f9f9f9;
    }
    .product-item:last-child {
        border-bottom: none;
    }
    .product-image {
        width: 90px;
        height: 90px;
        object-fit: cover;
        border-radius: 6px;
        margin-right: 20px;
        border: 1px solid #eee;
    }
    .product-info {
        flex-grow: 1;
    }
    .product-name {
        font-weight: 600;
        margin-bottom: 6px;
        color: #333;
        font-size: 16px;
    }
    .product-quantity {
        color: #666;
        font-size: 14px;
    }
    .product-price {
        color: #e67e22;
        font-weight: bold;
        font-size: 16px;
        min-width: 80px;
        text-align: right;
        margin-right: 20px;
    }
    .amount {
        font-size: 20px;
        font-weight: bold;
    }
    .date {
        color: rgba(255,255,255,0.8);
        font-size: 14px;
    }
    .no-bookings {
        text-align: center;
        padding: 50px;
        color: #777;
        font-size: 18px;
    }
    .payment-status {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 14px;
        font-weight: 500;
        margin-left: 15px;
    }
    .payment-completed {
        background-color: #28a745;
        color: white;
    }
    .payment-pending {
        background-color: #ffc107;
        color: #212529;
    }
    .booking-header-left {
        display: flex;
        align-items: center;
    }
    .booking-header-right {
        display: flex;
        align-items: center;
    }
    h3 {
        margin-top: 0;
        color: #444;
        padding-bottom: 10px;
        border-bottom: 1px solid #eee;
    }
    .action-link {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 4px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 500;
        transition: all 0.2s;
    }
    .view-bill {
        background-color: #17a2b8;
        color: white;
        margin-left: 15px;
    }
    .view-bill:hover {
        background-color: #138496;
    }
    .rate-product {
        background-color: #6c757d;
        color: white;
        padding: 4px 10px;
        font-size: 13px;
    }
    .rate-product:hover {
        background-color: #5a6268;
    }
    .product-actions {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        min-width: 100px;
    }
    @media (max-width: 768px) {
        .booking-header {
            flex-direction: column;
            align-items: flex-start;
        }
        .booking-header-right {
            margin-top: 10px;
        }
        .product-item {
            flex-direction: column;
            align-items: flex-start;
            padding-bottom: 25px;
        }
        .product-image {
            margin-right: 0;
            margin-bottom: 15px;
            width: 100%;
            height: auto;
            max-height: 200px;
        }
        .product-price {
            text-align: left;
            margin-top: 10px;
            margin-bottom: 10px;
        }
        .product-actions {
            position: absolute;
            right: 15px;
            bottom: 10px;
        }
        .action-link {
            margin-left: 0;
            margin-top: 5px;
        }
    }
</style>
</head>

<body>
<div class="booking-container">
    <h1 style="color: #333; margin-bottom: 30px; text-align: center;">My Bookings</h1>
    
    <?php
    $selQry = "select * from tbl_booking where booking_status > 0 and user_id=".$_SESSION['uid']." ORDER BY booking_date DESC";
    $res = $con->query($selQry);
    
    if ($res->num_rows == 0) {
        echo '<div class="no-bookings">You have no bookings yet.</div>';
    }
    
    while($booking = $res->fetch_assoc()) {
    ?>
    <div class="booking-card">
        <div class="booking-header">
            <div class="booking-header-left">
                <span class="amount">₹<?php echo number_format($booking['booking_amount'], 2) ?></span>
                <span class="payment-status <?php echo $booking['booking_status'] == 2 ? 'payment-completed' : 'payment-pending' ?>">
                    <?php echo $booking['booking_status'] == 2 ? 'Payment Completed' : 'Payment Pending' ?>
                </span>
                <a href="Bill.php?bid=<?php echo $booking['booking_id'] ?>" class="action-link view-bill">View Bill</a>
            </div>
            <div class="booking-header-right">
                <div class="date">
                    Booked on: <?php echo date('d M Y, h:i A', strtotime($booking['booking_date'])) ?>
                </div>
            </div>
        </div>
        
        <div class="booking-details">
            <h3>Ordered Products</h3>
            
            <?php
            $selCart = "select * from tbl_cart c inner join tbl_product p on p.product_id=c.product_id where c.booking_id='".$booking['booking_id']."'";
            $cres = $con->query($selCart);
            
            while($product = $cres->fetch_assoc()) {
            ?>
            <div class="product-item">
                <img src="../Assets/Files/Shop/<?php echo $product['product_photo']?>" class="product-image" alt="<?php echo htmlspecialchars($product['product_name']) ?>">
                <div class="product-info">
                    <div class="product-name"><?php echo $product['product_name'] ?></div>
                    <div class="product-quantity">Quantity: <?php echo $product['cart_quantity'] ?></div>
                </div>
                <div class="product-price">₹<?php echo number_format($product['product_price'], 2) ?></div>
                <div class="product-actions">
                    <a href="Rating.php?pid=<?php echo $product['product_id'] ?>" class="action-link rate-product">Rate Product</a>
                </div>
            </div>
            <?php
            }
            ?>
        </div>
    </div>
    <?php
    }
    ?>
</div>
</body>
</html>
<?php
include('Footer.php');
?>