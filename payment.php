<?php
session_start();

/* Get total amount from cart session */
$amount = $_SESSION['total_amount'] ?? 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Payment</title>
    <link rel="stylesheet" href="canteen.css">

    <style>
        body{
            font-family: Arial, sans-serif;
            background: #fff8f2;
            margin: 0;
            padding: 0;
        }

        .container{
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .card{
            width: 500px;
            padding: 30px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 6px 18px rgba(255, 140, 0, 0.15);
            text-align: center;
            border: 1px solid #ffd7b3;
        }

        h2{
            color: #d35400;
            margin-bottom: 10px;
        }

        p{
            color: #8a5a2b;
            margin-bottom: 20px;
        }

        .amount-box{
            background: #fff3e0;
            border: 2px solid #ffd7b3;
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 20px;
            font-size: 22px;
            font-weight: bold;
            color: #d35400;
        }

        .payment-options{
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin: 20px 0;
        }

        .pay-card{
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 18px 20px;
            border: 2px solid #ffd7b3;
            border-radius: 15px;
            cursor: pointer;
            transition: 0.3s;
            background: #fffaf5;
        }

        .pay-card:hover{
            border-color: #ff8c00;
            background: #fff0e1;
            transform: scale(1.01);
        }

        .pay-left{
            display: flex;
            align-items: center;
            gap: 15px;
            font-size: 18px;
            font-weight: 500;
            color: #5a3b1a;
        }

        .pay-card input{
            transform: scale(1.2);
            accent-color: #ff8c00;
        }

        .icon{
            font-size: 28px;
        }

        .btn{
            background: #ff8c00;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            text-decoration: none;
            font-size: 16px;
            font-weight: bold;
        }

        .btn:hover{
            background: #e67e00;
        }

        .history-btn{
            display: inline-block;
            margin-top: 15px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card">
        <h2>💳 Payment Mode</h2>
        <p>Select your payment method</p>

        <!-- EXTRA INFO: TOTAL AMOUNT -->
        <div class="amount-box">
            Total Amount to Pay: ₹<?php echo $amount; ?>
        </div>

        <form action="payment_redirect.php" method="POST">

            <div class="payment-options">

                <label class="pay-card">
                    <div class="pay-left">
                        <span class="icon">📱</span>
                        <span>UPI / Phone Payment</span>
                    </div>
                    <input type="radio" name="payment" value="upi" required>
                </label>

                <label class="pay-card">
                    <div class="pay-left">
                        <span class="icon">💳</span>
                        <span>Debit / Credit Card</span>
                    </div>
                    <input type="radio" name="payment" value="card">
                </label>

                <label class="pay-card">
                    <div class="pay-left">
                        <span class="icon">💵</span>
                        <span>Cash Payment</span>
                    </div>
                    <input type="radio" name="payment" value="cash">
                </label>

            </div>

            <button class="btn" type="submit">Pay Now</button>
        </form>

        <br>
        <a href="orders.php" class="btn history-btn">🕘 Past Orders</a>
    </div>
</div>

</body>
</html>