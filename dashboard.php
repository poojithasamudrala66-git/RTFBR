<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: index.html");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>

    <style>
        body{
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f8; /* clean light background */
        }

        .container{
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .card{
            background: white;
            padding: 40px;
            width: 350px;
            text-align: center;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }

        h2{
            color: #333;
            margin-bottom: 10px;
        }

        p{
            color: #666;
        }

        .btn{
            display: inline-block;
            padding: 12px 20px;
            background: #455a64; /* changed to decent color */
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-weight: bold;
            margin: 8px;
        }

        .btn:hover{
            background: #37474f;
        }

        .logout{
            color: red;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card">
        <h2>Welcome <?php echo $_SESSION['username']; ?> 🎉</h2>
        <p>Login successful!</p>

        <a class="btn" href="menu.php">🍽️ Go to Canteen Menu</a>
        <br>

        <a class="btn" href="faculty.php">👨‍🏫 Faculty Info</a>
        <br><br>

        <a class="logout" href="logout.php">Logout</a>
    </div>
</div>

</body>
</html>