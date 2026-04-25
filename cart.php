<?php
session_start();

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

/* Save cart in session */
if ($_SERVER["REQUEST_METHOD"] == "POST" && !isset($_POST['update_cart'])) {
    $_SESSION['cart'] = $_POST['qty'] ?? [];
}

$cart = $_SESSION['cart'] ?? [];

/* Remove item */
if (isset($_GET['remove'])) {
    $removeItem = $_GET['remove'];
    unset($cart[$removeItem]);
    $_SESSION['cart'] = $cart;
}

/* Update cart */
if (isset($_POST['update_cart'])) {
    $cart = $_POST['qty'];
    $_SESSION['cart'] = $cart;
}

$total = 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Your Cart</title>
    <link rel="stylesheet" href="canteen.css">
</head>
<body>

<div class="container">
    <div class="menu-card">
        <h2>🛒 Your Cart</h2>

        <?php
        $hasItems = false;
        foreach ($cart as $qty) {
            if ($qty > 0) {
                $hasItems = true;
                break;
            }
        }
        ?>

        <?php if ($hasItems): ?>
            <form method="POST">
                <table>
                    <tr>
                        <th>Food Item</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Total</th>
                        <th>Action</th>
                    </tr>

                    <?php
                    foreach ($cart as $item => $qty) {
                        if ($qty > 0 && isset($prices[$item])) {
                            $price = $prices[$item];
                            $itemTotal = $price * $qty;
                            $total += $itemTotal;
                    ?>
                            <tr>
                                <td><?php echo $item; ?></td>
                                <td>₹<?php echo $price; ?></td>
                                <td>
                                    <input type="number"
                                           name="qty[<?php echo $item; ?>]"
                                           value="<?php echo $qty; ?>"
                                           min="1"
                                           max="10">
                                </td>
                                <td>₹<?php echo $itemTotal; ?></td>
                                <td>
                                    <a href="cart.php?remove=<?php echo urlencode($item); ?>" class="btn">
                                        ❌ Remove
                                    </a>
                                </td>
                            </tr>
                    <?php
                        }
                    }

                    /* SAVE TOTAL IN SESSION */
                    $_SESSION['total_amount'] = $total;
                    ?>

                    <tr>
                        <td colspan="3"><b>Grand Total</b></td>
                        <td colspan="2"><b>₹<?php echo $total; ?></b></td>
                    </tr>
                </table>

                <br>

                <button class="btn" type="submit" name="update_cart">
                    🔄 Update Cart
                </button>

                <a class="btn" href="payment.php">
                    ✅ Proceed to Payment
                </a>
            </form>

        <?php else: ?>
            <p>No items selected.</p>
            <a class="btn" href="menu.php">⬅ Back to Menu</a>
        <?php endif; ?>
    </div>
</div>

</body>
</html>