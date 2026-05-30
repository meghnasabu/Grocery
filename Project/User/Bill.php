<?php
include("../Assets/Connection/Connection.php");
session_start();
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Booking Invoice</title>
<style>
    body {
        font-family: 'Arial', sans-serif;
        background-color: #f5f7fa;
        margin: 0;
        padding: 20px;
        color: #333;
    }
    .invoice-container {
        max-width: 800px;
        margin: 0 auto;
        background: white;
        box-shadow: 0 0 20px rgba(0,0,0,0.1);
        border-radius: 8px;
        overflow: hidden;
    }
    .invoice-header {
        background: linear-gradient(135deg, #4a6fa5 0%, #3a5a8a 100%);
        color: white;
        padding: 30px 40px;
        text-align: center;
    }
    .invoice-title {
        font-size: 28px;
        margin: 0 0 10px;
        font-weight: 700;
    }
    .invoice-subtitle {
        font-size: 16px;
        opacity: 0.9;
        margin: 0;
    }
    .invoice-body {
        padding: 30px 40px;
    }
    .invoice-info {
        display: flex;
        justify-content: space-between;
        margin-bottom: 30px;
        flex-wrap: wrap;
    }
    .info-block {
        flex: 1;
        min-width: 200px;
        margin-bottom: 15px;
    }
    .info-label {
        font-weight: 600;
        color: #666;
        margin-bottom: 5px;
        font-size: 14px;
    }
    .info-value {
        font-size: 16px;
    }
    .invoice-status {
        background-color: #28a745;
        color: white;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 14px;
        font-weight: 500;
        display: inline-block;
    }
    .invoice-status.pending {
        background-color: #ffc107;
        color: #212529;
    }
    .products-table {
        width: 100%;
        border-collapse: collapse;
        margin: 20px 0 30px;
    }
    .products-table th {
        background-color: #f8f9fa;
        padding: 12px 15px;
        text-align: left;
        font-weight: 600;
        border-bottom: 2px solid #eee;
    }
    .products-table td {
        padding: 15px;
        border-bottom: 1px solid #eee;
        vertical-align: top;
    }
    .product-image {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 4px;
        border: 1px solid #eee;
        margin-right: 15px;
    }
    .product-info {
        display: flex;
        align-items: center;
    }
    .product-name {
        font-weight: 600;
        margin-bottom: 5px;
    }
    .product-quantity {
        color: #666;
        font-size: 14px;
    }
    .text-right {
        text-align: right;
    }
    .text-center {
        text-align: center;
    }
    .invoice-summary {
        background-color: #f8f9fa;
        padding: 20px;
        border-radius: 6px;
        margin-top: 30px;
    }
    .summary-row {
        display: flex;
        justify-content: space-between;
        padding: 8px 0;
    }
    .summary-label {
        font-weight: 600;
    }
    .summary-value {
        font-weight: 600;
    }
    .total-row {
        border-top: 2px solid #ddd;
        margin-top: 10px;
        padding-top: 10px;
        font-size: 18px;
        color: #2c3e50;
    }
    .invoice-actions {
        margin-top: 30px;
        text-align: center;
    }
    .btn {
        display: inline-block;
        padding: 10px 20px;
        border-radius: 4px;
        text-decoration: none;
        font-weight: 500;
        transition: all 0.2s;
        margin: 0 10px;
    }
    .btn-primary {
        background-color: #4a6fa5;
        color: white;
    }
    .btn-primary:hover {
        background-color: #3a5a8a;
    }
    .print-only {
        display: none;
    }
    @media print {
        body {
            background: none;
            padding: 0;

        }
        .invoice-container {
            box-shadow: none;
            border-radius: 0;
        }
        .no-print {
            display: none;
        }
        .print-only {
            display: block;
        }
    }
    @media (max-width: 768px) {
        .invoice-header {
            padding: 20px;
        }
        .invoice-body {
            padding: 20px;
        }
        .products-table th, 
        .products-table td {
            padding: 10px 8px;
        }
        .product-info {
            flex-direction: column;
            align-items: flex-start;
        }
        .product-image {
            margin-bottom: 10px;
        }
    }
</style>
</head>

<body>
<div class="invoice-container">
    <div class="invoice-header">
        <h1 class="invoice-title">Booking Invoice</h1>
        <p class="invoice-subtitle">Thank you for your order</p>
    </div>
    
    <div class="invoice-body">
        <?php
		$i=1;
        $selQry = "select * from tbl_booking where booking_id=".$_GET['bid'];
        $res = $con->query($selQry);
        
        if ($res->num_rows == 0) {
            echo '<div style="text-align: center; padding: 50px; color: #777;">Booking not found.</div>';
        }
        
        while($booking = $res->fetch_assoc()) {
        ?>
        <div class="invoice-info">
            <div class="info-block">
                <div class="info-label">Booking ID</div>
                <div class="info-value">#<?php echo $i; ?></div>
            </div>
            <div class="info-block">
                <div class="info-label">Booking Date</div>
                <div class="info-value"><?php echo date('F j, Y, h:i A', strtotime($booking['booking_date'])) ?></div>
            </div>
            <div class="info-block">
                <div class="info-label">Status</div>
                <div class="invoice-status <?php echo $booking['booking_status'] == 2 ? '' : 'pending' ?>">
                    <?php echo $booking['booking_status'] == 2 ? 'Payment Completed' : 'Payment Pending' ?>
                </div>
            </div>
        </div>
        
        <table class="products-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th class="text-right">Price</th>
                    <th class="text-center">Qty</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $selCart = "select * from tbl_cart c inner join tbl_product p on p.product_id=c.product_id where c.booking_id='".$booking['booking_id']."'";
                $cres = $con->query($selCart);
                $subtotal = 0;
                
                while($product = $cres->fetch_assoc()) {
                    $total = $product['product_price'] * $product['cart_quantity'];
                    $subtotal += $total;
                ?>
                <tr>
                    <td>
                        <div class="product-info">
                            <img src="../Assets/Files/Shop/<?php echo $product['product_photo']?>" class="product-image" alt="<?php echo htmlspecialchars($product['product_name']) ?>">
                            <div>
                                <div class="product-name"><?php echo $product['product_name'] ?></div>
                                <div class="product-quantity">SKU: <?php echo $product['product_id'] ?></div>
                            </div>
                        </div>
                    </td>
                    <td class="text-right">₹<?php echo number_format($product['product_price'], 2) ?></td>
                    <td class="text-center"><?php echo $product['cart_quantity'] ?></td>
                    <td class="text-right">₹<?php echo number_format($total, 2) ?></td>
                </tr>
                <?php
                }
                ?>
            </tbody>
        </table>
        
        <div class="invoice-summary">
            <div class="summary-row total-row">
                <span class="summary-label">Total Amount:</span>
                <span class="summary-value">₹<?php echo number_format($booking['booking_amount'], 2) ?></span>
            </div>
        </div>
        
        <div class="invoice-actions no-print">
            <button onclick="printInvoice()" class="btn btn-primary">Print Invoice</button>
        </div>
        
        <div class="print-only">
            <p style="text-align: center; margin-top: 40px; color: #666;">
                Thank you for your business!<br>
                For any questions, please contact our customer support.
            </p>
        </div>
        <?php
        }
        ?>
    </div>
</div>

<script>
function printInvoice() {
    window.print();
}

// Auto-print if print parameter is set in URL
if(window.location.search.includes('print=true')) {
    window.addEventListener('load', function() {
        printInvoice();
    });
}
</script>
</body>
</html>