<?php
session_start();

$payment = $_POST['payment'] ?? '';

if ($payment == "upi") {
    header("Location: upi_payment.php");
    exit();
}
elseif ($payment == "card") {
    header("Location: card_payment.php");
    exit();
}
elseif ($payment == "cash") {
    header("Location: payment_success.php");
    exit();
}
else {
    header("Location: payment.php");
    exit();
}
?>