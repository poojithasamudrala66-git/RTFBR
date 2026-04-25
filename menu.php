<?php
session_start();

$menu = [

    "🍔 Fast Food" => [
        "Burger" => 80,
        "Pizza" => 120,
        "Sandwich" => 60,
        "French Fries" => 50,
        "Veg sandwich" => 70,
        "Chicken sandwich" => 80,
        "Hot Dog(Chicken)" => 70,
        "Hot Dog(Veg)" => 60
    ],

    "🍛 Biryani Specials" => [
        "Chicken Biryani" => 130,
        "Fried Piece Biryani" => 150,
        "Egg Biryani" => 90,
        "Panner Biryani" => 100,
        "Manchurian Biryani" => 95
    ],

    "🍽 Breakfast Items" => [
        "Plain Dosa" => 35,
        "Onion Dosa" => 40,
        "Ghee Karam Dosa" => 45,
        "Masala Dosa" => 45,
        "Idly" => 30,
        "Puri" => 40,
        "Bonda" => 40,
        "Vada" => 40,
        "Punugulu" => 30
    ],

    "🍜 Chinese & Rice" => [
        "Chicken Fried Rice" => 65,
        "Chicken Noodles" => 65,
        "Chicken Manchurian" => 65,
        "Egg Fried Rice" => 55,
        "Egg Noodles" => 55,
        "Veg Fried Rice" => 50,
        "Manchurian" => 60,
        "Chicken 65" => 150
    ],

    "🥤 Juices & Drinks" => [
        "Cold Coffee" => 40,
        "Apple juice" => 30,
        "Pineapple juice" => 30,
        "Mango juice" => 30
    ]
];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Canteen Menu</title>
    <link rel="stylesheet" href="canteen.css">

    <style>
        .top-bar{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:20px;
        }

        .past-orders{
            background:#ff9800;
            padding:10px 15px;
            color:white;
            text-decoration:none;
            border-radius:8px;
        }

        .section-btn{
            width:100%;
            padding:12px;
            margin-top:15px;
            background:#ff5722;
            color:white;
            border:none;
            border-radius:8px;
            font-size:18px;
            cursor:pointer;
            text-align:left;
        }

        .food-items{
            display:none;
            margin-top:10px;
        }
    </style>

    <script>
        function toggleSection(id){
            let section = document.getElementById(id);

            if(section.style.display === "none" || section.style.display === ""){
                section.style.display = "block";
            } else {
                section.style.display = "none";
            }
        }
    </script>
</head>
<body>

<div class="container">
    <div class="menu-card">

        <div class="top-bar">
            <h2>🍽️ Canteen Menu</h2>
            <a class="past-orders" href="orders.php">🕘 Past Orders</a>
        </div>

        <form action="cart.php" method="POST">

            <?php $count = 0; ?>
            <?php foreach($menu as $section => $items): ?>
                
                <button type="button"
                        class="section-btn"
                        onclick="toggleSection('section<?php echo $count; ?>')">
                    <?php echo $section; ?>
                </button>

                <div class="food-items" id="section<?php echo $count; ?>">
                    <table>
                        <tr>
                            <th>Food Item</th>
                            <th>Price</th>
                            <th>Availability</th>
                            <th>Quantity</th>
                        </tr>

                        <?php foreach($items as $name => $price): ?>
                        <tr>
                            <td><?php echo $name; ?></td>
                            <td>₹<?php echo $price; ?></td>
                            <td>Available</td>
                            <td>
                                <input type="number"
                                       name="qty[<?php echo $name; ?>]"
                                       min="0"
                                       max="10"
                                       value="0">
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>

                <?php $count++; ?>
            <?php endforeach; ?>

            <br>
            <button class="btn" type="submit">🛒 Add to Cart</button>
        </form>

    </div>
</div>

</body>
</html>