<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: index.html");
    exit();
}

$departments = [
    "CSE",
    "DS",
    "AIML",
    "CS",
    "ECE",
    "EEE",
    "MECH",
    "EIE"
];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Faculty Departments</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            background: #fff8f2;
            margin: 0;
            padding: 30px;
        }

        h2{
            text-align: center;
            color: #d35400;
            margin-bottom: 30px;
        }

        .card-container{
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            max-width: 1000px;
            margin: auto;
        }

        .dept-link{
            text-decoration: none;
        }

        .dept-card{
            background: white;
            padding: 30px;
            text-align: center;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            border: 1px solid #ffd7b3;
            font-size: 22px;
            font-weight: bold;
            color: #d35400;
            cursor: pointer;
            transition: 0.3s;
        }

        .dept-card:hover{
            transform: scale(1.05);
            background: #fff0e1;
        }

        .back-btn{
            display: block;
            width: fit-content;
            margin: 30px auto;
            padding: 10px 20px;
            background: #ff8c00;
            color: white;
            text-decoration: none;
            border-radius: 10px;
        }

        .back-btn:hover{
            background: #e67e00;
        }
    </style>
</head>
<body>

<h2>👨‍🏫 Faculty Information</h2>

<div class="card-container">
    <?php foreach($departments as $dept): ?>
        <a class="dept-link" href="faculty_details.php?dept=<?php echo strtolower($dept); ?>">
            <div class="dept-card">
                <?php echo $dept; ?>
            </div>
        </a>
    <?php endforeach; ?>
</div>

<a href="dashboard.php" class="back-btn">⬅ Back to Dashboard</a>

</body>
</html>