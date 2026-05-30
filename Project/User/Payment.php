<?php
include("../Assets/Connection/Connection.php");
session_start();
include('Head.php');
$sel = "select * from tbl_booking where booking_id=".$_SESSION['bid'];
	$res = $con->query($sel);
	$data = $res->fetch_assoc();
if(isset($_POST['btn_payment']))
{
	$update = "update tbl_booking set booking_status=2 where booking_id=".$_SESSION['bid'];
	if($con->query($update))
	{
		?>
		<script>
        window.location = "Loader.html";
        </script>
		<?php
	}
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grocery Mart - Payment</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
</head>
<style>
    body {
        font-family: 'Poppins', sans-serif;
        background-color: #f5f7fa;
        margin: 0;
        padding: 0;
    }

    .container {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        padding: 20px;
    }

    .pay-card {
        background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
        padding: 30px;
        border-radius: 15px;
        width: 100%;
        max-width: 500px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        border: 1px solid #e0e6ed;
    }

    .pay-header {
        text-align: center;
        margin-bottom: 30px;
    }

    .pay-header i {
        color: #4CAF50;
        font-size: 36px;
        margin-bottom: 15px;
    }

    .pay-title {
        font-size: 24px;
        font-weight: 600;
        color: #2d3748;
        margin-bottom: 5px;
    }

    .pay-subtitle {
        font-size: 14px;
        color: #718096;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-label {
        display: block;
        margin-bottom: 8px;
        font-size: 14px;
        font-weight: 500;
        color: #4a5568;
    }

    .text-box {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 14px;
        transition: all 0.3s;
        background-color: #f8fafc;
    }

    .text-box:focus {
        outline: none;
        border-color: #4CAF50;
        box-shadow: 0 0 0 2px rgba(76, 175, 80, 0.2);
    }

    .form-row {
        display: flex;
        gap: 15px;
    }

    .form-col {
        flex: 1;
    }

    .total-amount {
        background-color: #f0fff4;
        padding: 15px;
        border-radius: 8px;
        margin: 20px 0;
        text-align: center;
        font-weight: 600;
        color: #2d3748;
        border: 1px dashed #c6f6d5;
    }

    .total-amount span {
        color: #4CAF50;
        font-size: 18px;
    }

    .button-pay {
        width: 100%;
        padding: 15px;
        background-color: #4CAF50;
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s;
        margin-top: 10px;
    }

    .button-pay:hover {
        background-color: #3d8b40;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .payment-methods {
        display: flex;
        justify-content: center;
        gap: 20px;
        margin-top: 30px;
    }

    .payment-methods i {
        font-size: 36px;
        color: #718096;
        transition: all 0.3s;
    }

    .payment-methods i:hover {
        color: #4CAF50;
        transform: scale(1.1);
    }

    .grocery-icon {
        color: #4CAF50;
        margin-right: 10px;
    }

    .card-preview {
        background: linear-gradient(135deg, #4CAF50 0%, #2E7D32 100%);
        color: white;
        padding: 20px;
        border-radius: 10px;
        margin-bottom: 20px;
        position: relative;
        height: 180px;
        overflow: hidden;
    }

    .card-preview::before {
        content: "";
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200px;
        height: 200px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
    }

    .card-preview::after {
        content: "";
        position: absolute;
        bottom: -30%;
        right: -20%;
        width: 150px;
        height: 150px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
    }

    .card-chip {
        width: 40px;
        height: 30px;
        background: #ffc107;
        border-radius: 5px;
        margin-bottom: 20px;
    }

    .card-number {
        font-size: 18px;
        letter-spacing: 2px;
        margin-bottom: 30px;
        font-family: monospace;
    }

    .card-details {
        display: flex;
        justify-content: space-between;
        font-size: 14px;
    }

    .card-name, .card-expiry {
        text-transform: uppercase;
    }
</style>

<body>
    <div class="container">
        <form action="" method="post" class="pay-card">
            <div class="pay-header">
                <i class="fa fa-shopping-cart"></i>
                <h1 class="pay-title">Grocery Mart Payment</h1>
                <p class="pay-subtitle">Secure checkout for your grocery order</p>
            </div>

            <div class="card-preview">
                <div class="card-chip"></div>
                <div class="card-number" id="cardPreview">•••• •••• •••• ••••</div>
                <div class="card-details">
                    <div class="card-name" id="namePreview">CARDHOLDER NAME</div>
                    <div class="card-expiry" id="expiryPreview">••/••</div>
                </div>
            </div>

            <div class="form-group">
                <label for="credit-card" class="form-label">Card Number</label>
                <input type="text" id="credit-card" required autocomplete="off" 
                       placeholder="1234 5678 9012 3456" title="Enter Correct Card Number" 
                       maxlength="19" name="txtacno" class="text-box">
            </div>

            <div class="form-group">
                <label for="card-name" class="form-label">Cardholder Name</label>
                <input type="text" id="card-name" name="txtname" required autocomplete="off" 
                       pattern="[a-zA-z ]{3,15}" title="Enter Correct Name" minlength="3" 
                       placeholder="John Doe" class="text-box">
            </div>

            <div class="form-row">
                <div class="form-col">
                    <label for="credit-card-exp" class="form-label">Expiry Date</label>
                    <input type="text" id="credit-card-exp" name="txtexpdate" required 
                           autocomplete="off" placeholder="MM/YY" pattern="[0-9/]{5,5}" 
                           title="Enter Correct Date" minlength="5" maxlength="5" class="text-box">
                </div>
                <div class="form-col">
                    <label for="credit-card-ccv" class="form-label">CVV</label>
                    <input type="text" id="credit-card-ccv" name="txtccv" required 
                           autocomplete="off" placeholder="123" pattern="[0-9]{3,3}" 
                           title="Enter Correct CVV" minlength="3" maxlength="3" class="text-box">
                </div>
            </div>

            <div class="total-amount">
                Total Amount: <span>₹<?php echo $data['booking_amount']; ?></span>
            </div>

            <button type="submit" name="btn_payment" class="button-pay">
                <i class="fa fa-lock grocery-icon"></i> Pay Securely
            </button>

            <div class="payment-methods">
                <i class="fa fa-cc-visa"></i>
                <i class="fa fa-cc-mastercard"></i>
                <i class="fa fa-cc-amex"></i>
                <i class="fa fa-cc-discover"></i>
            </div>
        </form>
    </div>
</body>

</html>
<script src="https://cdnjs.cloudflare.com/ajax/libs/inputmask/5.0.6/jquery.inputmask.min.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const creditCardInput = document.getElementById("credit-card");
        const creditCardExp = document.getElementById("credit-card-exp");
        const creditCardCcv = document.getElementById("credit-card-ccv");
        const cardNameInput = document.getElementById("card-name");
        
        // Card preview elements
        const cardPreview = document.getElementById("cardPreview");
        const namePreview = document.getElementById("namePreview");
        const expiryPreview = document.getElementById("expiryPreview");

        creditCardInput.addEventListener("input", function () {
            const inputValue = this.value.replace(/\D/g, ''); // Remove all non-digits
            const formattedValue = formatCreditCard(inputValue);
            this.value = formattedValue;
            
            // Update card preview
            if (inputValue.length > 0) {
                const visibleDigits = inputValue.substring(0, 4);
                const maskedDigits = '•••• •••• •••• '.substring(0, 14 - Math.min(inputValue.length, 12));
                cardPreview.textContent = visibleDigits + maskedDigits;
            } else {
                cardPreview.textContent = '•••• •••• •••• ••••';
            }
        });

        cardNameInput.addEventListener("input", function () {
            namePreview.textContent = this.value.toUpperCase() || 'CARDHOLDER NAME';
        });

        creditCardExp.addEventListener("input", function () {
            const inputValue = this.value.replace(/\D/g, ''); // Remove all non-digits
            const formattedValue = formatExpirationDate(inputValue);
            this.value = formattedValue;
            
            // Update expiry preview
            if (inputValue.length > 0) {
                const visibleDigits = inputValue.substring(0, 4);
                const maskedDigits = '••/••'.substring(0, 5 - Math.min(inputValue.length, 4));
                expiryPreview.textContent = visibleDigits.substring(0, 2) + '/' + visibleDigits.substring(2, 4) || '••/••';
            } else {
                expiryPreview.textContent = '••/••';
            }
        });

        // Function to validate expiration date
        function validateExpirationDate(inputValue) {
            const month = inputValue.slice(0, 2); // Extract month (assuming format MMYY)
            const year = inputValue.slice(2, 4); // Extract year (assuming format MMYY)

            // Get current date
            const currentDate = new Date();
            const currentYear = currentDate.getFullYear() % 100; // Get last two digits of current year
            const currentMonth = currentDate.getMonth() + 1; // getMonth() returns 0-11, so add 1

            // Validate month is between 1 and 12
            const isValidMonth = /^\d{2}$/.test(month) && parseInt(month, 10) >= 1 && parseInt(month, 10) <= 12;

            // Validate year is equal to or greater than current year
            const isValidYear = /^\d{2}$/.test(year) && parseInt(year, 10) >= currentYear;

            let isValidDate = false;

            if (isValidMonth && isValidYear) {
                const expYear = parseInt(year, 10);
                const expMonth = parseInt(month, 10);

                if (expYear > currentYear || (expYear === currentYear && expMonth >= currentMonth)) {
                    isValidDate = true;
                }
            }

            if (!isValidDate) {
                alert('Invalid expiration date. Please enter a valid future date.');
                document.getElementById("credit-card-exp").value = '';
            }
        }

        // Event listener for onchange
        creditCardExp.addEventListener("change", function () {
            const inputValue = this.value.replace(/\D/g, ''); // Remove all non-digits
            validateExpirationDate(inputValue);
        });

        creditCardCcv.addEventListener("input", function () {
            const inputValue = this.value.replace(/\D/g, ''); // Remove all non-digits
            const formattedValue = formatCVV(inputValue);
            this.value = formattedValue;
        });
    });

    function formatCreditCard(value) {
        const groups = value.match(/(\d{1,4})/g) || [];
        return groups.join(' ');
    }

    function formatExpirationDate(value) {
        const groups = value.match(/(\d{1,2})/g) || [];
        if (groups.length > 1) {
            return groups[0] + (groups[1] ? '/' + groups[1] : '');
        }
        return value;
    }

    function formatCVV(value) {
        return value.slice(0, 3);
    }
</script>
<?php
include('Footer.php');
?>