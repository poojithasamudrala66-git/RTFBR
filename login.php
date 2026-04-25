<?php
session_start();
include "db.php";

$username = $_POST['username'];
$password = $_POST['password'];

$stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();

    if ($password === $user['password']) {
        $_SESSION['username'] = $username;
        header("Location: dashboard.php");
    } else {
        echo "Wrong password!";
    }
} else {
    echo "User not found!";
}
?>