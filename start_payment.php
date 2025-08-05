<?php
session_start();

$_SESSION['fullName'] = $_POST['fullName'];
$_SESSION['email']    = $_POST['email'];
$_SESSION['phone']    = $_POST['phone'];

// Redirect to the Razorpay payment page
header("Location: payment.php");
exit();
?>
