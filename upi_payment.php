<?php
session_start();

/* Get total amount from session */
$amount = $_SESSION['total_amount'] ?? 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>UPI Payment</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            background: #fff8f2;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .payment-card{
            width: 450px;
            background: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 6px 18px rgba(255, 140, 0, 0.15);
            text-align: center;
            border: 1px solid #ffd7b3;
        }

        h2{
            color: #d35400;
            margin-bottom: 15px;
        }

        h3{
            color: #8a5a2b;
            margin-bottom: 20px;
        }

        p{
            color: #5a3b1a;
            font-size: 16px;
        }

        .qr-img{
            width: 250px;
            margin: 20px 0;
            border-radius: 12px;
            border: 2px solid #ffd7b3;
            padding: 10px;
            background: #fffaf5;
        }

        .note{
            margin-top: 15px;
            color: #a0522d;
            font-size: 14px;
        }

        .success-btn{
            display: inline-block;
            margin-top: 20px;
            background: #ff8c00;
            color: white;
            padding: 12px 22px;
            text-decoration: none;
            border-radius: 10px;
            font-weight: bold;
            transition: 0.3s;
        }

        .success-btn:hover{
            background: #e67e00;
        }
    </style>
</head>
<body>

<div class="payment-card">
    <h2>📱 UPI Payment</h2>

    <h3>Total Amount to Pay: ₹<?php echo $amount; ?></h3>

    <p>Scan the QR code below to complete payment</p>

    <img 
        src="https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=upi://pay?pa=canteen@upi&pn=CollegeCanteen&am=<?php echo $amount; ?>&cu=INR" 
        class="qr-img"
        alt="UPI QR Code"
    >

    <p class="note">
        After payment, click below to view your receipt.
    </p>

    <!-- UPDATED BUTTON -->
    <a href="receipt.php" class="success-btn">
        🧾 Payment Completed & View Receipt
    </a>
</div>

</body>
</html>