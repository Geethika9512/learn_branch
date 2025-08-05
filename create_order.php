<?php
session_start();
require('vendor/autoload.php');  // Composer installed Razorpay PHP SDK

use Razorpay\Api\Api;

$key_id = "YOUR_TEST_KEY_ID";       // Replace with your Razorpay Test Key ID
$key_secret = "YOUR_TEST_KEY_SECRET"; // Replace with your Razorpay Test Key Secret

$api = new Api($key_id, $key_secret);

$orderData = [
    'receipt'         => 'I4C_' . rand(1000, 9999),
    'amount'          => 100,  // Amount in paise (₹1 = 100)
    'currency'        => 'INR',
    'payment_capture' => 1
];

$order = $api->order->create($orderData);

$_SESSION['order_id'] = $order['id'];

echo json_encode([
    "order_id" => $order['id'],
    "key"      => $key_id
]);
?>
