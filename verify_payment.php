<?php
require('vendor/autoload.php');
use Razorpay\Api\Api;

$key_id = "rzp_test_xxxxx";
$key_secret = "xxxxxxx";

$input = json_decode(file_get_contents("php://input"), true);

if(!$input) {
    echo json_encode(["success" => false, "message" => "No data"]);
    exit;
}

$api = new Api($key_id, $key_secret);

try {
    // Verify signature
    $attributes = [
        'razorpay_order_id' => $input['razorpay_order_id'],
        'razorpay_payment_id' => $input['razorpay_payment_id'],
        'razorpay_signature' => $input['razorpay_signature']
    ];

    $api->utility->verifyPaymentSignature($attributes);

    // If no exception, payment is valid
    echo json_encode(["success" => true]);
} catch (\Exception $e) {
    echo json_encode(["success" => false, "message" => $e->getMessage()]);
}
