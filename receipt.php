<?php
session_start();

$cart = $_SESSION['cart'] ?? [];
$total = $_SESSION['total_amount'] ?? 0;

/* Full price list */
$prices = [
    "Burger" => 80,
    "Pizza" => 120,
    "Sandwich" => 60,
    "French Fries" => 50,
    "Cold Coffee" => 40,
    "Chicken Biryani" => 130,
    "Fried Piece Biryani" => 150,
    "Chicken 65" => 150,
    "Egg Biryani" => 90,
    "Panner Biryani" => 100,
    "Manchurian Biryani" => 95,
    "Plain Dosa" => 35,
    "Onion Dosa" => 40,
    "Ghee Karam Dosa" => 45,
    "Masala Dosa" => 45,
    "Idly" => 30,
    "Puri" => 40,
    "Bonda" => 40,
    "Vada" => 40,
    "Chicken Fried Rice" => 65,
    "Chicken Noodles" => 65,
    "Chicken Manchurian" => 65,
    "Egg Fried Rice" => 55,
    "Egg Noodles" => 55,
    "Veg Fried Rice" => 50,
    "Manchurian" => 60,
    "Punugulu" => 30,
    "Samosa Chat" => 30,
    "Dahi Chat" => 30,
    "Hot Dog(Chicken)" => 70,
    "Hot Dog(Veg)" => 60,
    "Apple juice" => 30,
    "Pineapple juice" => 30,
    "Mango juice" => 30,
    "Strawberry juice" => 30,
    "Grape juice" => 30,
    "Fruit juice" => 50,
    "Musk melon juice" => 30,
    "Veg sandwich" => 70,
    "Chicken sandwich" => 80,
    "Chocolate brownie" => 80,
    "Chocolate brownie with icecream" => 120,
    "Chocolate Thickshake" => 90,
    "Vanilla Thickshake" => 80,
    "ButterScotch Thickshake" => 90,
    "Choco Oreo" => 90
];

$order_id = "ORD" . rand(1000,9999);
$date = date("d-m-Y h:i A");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Receipt</title>
    <style>
        body{
            font-family: Arial, sans-serif;
            background: #fff8f2;
            display: flex;
            justify-content: center;
            padding: 40px;
        }

        .receipt-card{
            width: 600px;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.1);
        }

        h2{
            text-align: center;
            color: #d35400;
        }

        table{
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td{
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }

        th{
            background: #ffecd9;
        }

        .total{
            margin-top: 20px;
            font-size: 22px;
            text-align: right;
            color: #d35400;
            font-weight: bold;
        }

        .status{
            margin-top: 20px;
            text-align: center;
            color: green;
            font-size: 20px;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="receipt-card">
    <h2>🧾 Payment Receipt</h2>

    <p><b>Order ID:</b> <?php echo $order_id; ?></p>
    <p><b>Date:</b> <?php echo $date; ?></p>

    <table>
        <tr>
            <th>Item</th>
            <th>Qty</th>
            <th>Price</th>
            <th>Total</th>
        </tr>

        <?php foreach($cart as $item => $qty): ?>
            <?php if($qty > 0): ?>
            <tr>
                <td><?php echo $item; ?></td>
                <td><?php echo $qty; ?></td>
                <td>₹<?php echo $prices[$item]; ?></td>
                <td>₹<?php echo $prices[$item] * $qty; ?></td>
            </tr>
            <?php endif; ?>
        <?php endforeach; ?>
    </table>

    <div class="total">
        Grand Total: ₹<?php echo $total; ?>
    </div>

    <div class="status">
        ✅ Payment Successful
    </div>
</div>

</body>
</html>