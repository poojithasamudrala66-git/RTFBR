<?php
session_start();

/* Same price list */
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
?>

<!DOCTYPE html>
<html>
<head>
    <title>Past Orders</title>
    <link rel="stylesheet" href="canteen.css">
</head>
<body>

<div class="container">
    <div class="menu-card">
        <h2>🕘 Past Orders History</h2>

        <?php if(isset($_SESSION['past_orders']) && count($_SESSION['past_orders']) > 0): ?>

            <?php foreach(array_reverse($_SESSION['past_orders']) as $order): ?>
                
                <h3>📅 <?php echo $order['time']; ?></h3>

                <table>
                    <tr>
                        <th>Food Item</th>
                        <th>Quantity</th>
                    </tr>

                    <?php foreach($order['items'] as $item => $qty): ?>
                        <?php if($qty > 0): ?>
                        <tr>
                            <td><?php echo $item; ?></td>
                            <td><?php echo $qty; ?></td>
                        </tr>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </table>

                <br><br>

            <?php endforeach; ?>

        <?php else: ?>
            <p>No past orders available.</p>
        <?php endif; ?>

        <a class="btn" href="menu.php">⬅ Back to Menu</a>
    </div>
</div>

</body>
</html>