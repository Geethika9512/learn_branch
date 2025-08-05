<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
header('Content-Type: application/json');

require('PHPMailer/src/PHPMailer.php');
require('PHPMailer/src/SMTP.php');
require('PHPMailer/src/Exception.php');
use PHPMailer\PHPMailer\PHPMailer;

$data = json_decode(file_get_contents('php://input'), true);
$payment_id = $data['payment_id'] ?? '';

if (empty($_SESSION['fullName']) || empty($_SESSION['email']) || empty($_SESSION['phone'])) {
    echo json_encode(['success' => false, 'message' => 'Session expired']);
    exit;
}

$name  = $_SESSION['fullName'];
$email = $_SESSION['email'];
$phone = $_SESSION['phone'];

$con = new mysqli("localhost", "root", "", "db1");
if ($con->connect_error) {
    echo json_encode(['success' => false, 'message' => 'DB error']);
    exit;
}

$stmt = $con->prepare("INSERT INTO i4c (name, email, phone, payment_id) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $name, $email, $phone, $payment_id);
$stmt->execute();
$Id = $stmt->insert_id;
$stmt->close();
$con->close();

// ✅ Send email
$mail = new PHPMailer(true);
try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'geethika9512@gmail.com';
    $mail->Password = 'YOUR_APP_PASSWORD';
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

    $mail->setFrom('geethika@gmail.com', 'Tech fest 2025');
    $mail->addAddress($email, $name);
    $mail->isHTML(true);
    $mail->Subject = "I4C 2025 Registration Confirmation";
    $mail->Body = "Dear $name,<br>Your registration is confirmed.<br>ID: I4C2025-$Id";

    $mail->send();
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Mail error: '.$e->getMessage()]);
    exit;
}

echo json_encode(['success' => true]);
exit;
