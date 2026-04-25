<?php
include "db.php";

$email = $_POST['email'];

$stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo "Email found! (Password reset feature can be added)";
} else {
    echo "Email not registered!";
}
?>