 <?php
session_start();
require('vendor/autoload.php');

use Razorpay\Api\Api;

// ✅ Razorpay API keys
$key    = "YOUR_RAZORPAY_KEY_ID";
$secret = "YOUR_RAZORPAY_SECRET";

// ✅ Initialize Razorpay API
$api = new Api($key, $secret);

// ✅ Create order data array (Correct Syntax)
$orderData = [
    'receipt'         => 'I4C_' . rand(1000, 9999), // Unique receipt ID
    'amount'          => 100,                       // Amount in paise (₹1)
    'currency'        => 'INR',
    'payment_capture' => 1                          // Auto capture
];

// ✅ Create order
$order = $api->order->create($orderData);

// ✅ Save order_id for later use
$_SESSION['order_id'] = $order['id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payment - I4C 2025</title>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
</head>
<body>
    <h2>Redirecting to Razorpay...</h2>

    <script>
        var options = {
            "key": "<?= $key ?>",
            "amount": "100",  // in paise
            "currency": "INR",
            "name": "IEEE I4C 2025",
            "description": "Event Registration",
            "order_id": "<?= $order['id'] ?>",
            "handler": function (response) {
                // ✅ Send payment_id to server
                fetch("paymentSuccess.php", {
                    method: "POST",
                    headers: { "Content-Type": "application/json" },
                    body: JSON.stringify({ payment_id: response.razorpay_payment_id })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        window.location.href = "thankyou.html";
                    } else {
                        alert("Error: " + data.message);
                    }
                });
            },
            "theme": {
                "color": "#3399cc"
            }
        };
        var rzp = new Razorpay(options);
        rzp.open();
    </script>
</body>
</html>
