<?php
include '../config.php';
require('../razorpay-php/Razorpay.php');

use Razorpay\Api\Api;

$keyId = "YOUR_RAZORPAY_KEY_ID";
$keySecret = "YOUR_RAZORPAY_SECRET";

$api = new Api($keyId, $keySecret);

$booking_id = $_GET['booking_id'];
$payment_id = $_GET['payment_id'];
$order_id = $_GET['order_id'];
$signature = $_GET['signature'];

try {
    $api->utility->verifyPaymentSignature([
        "razorpay_order_id" => $order_id,
        "razorpay_payment_id" => $payment_id,
        "razorpay_signature" => $signature
    ]);

    // Update DB
    $update = $conn->prepare("UPDATE booking 
        SET status='Paid', razorpay_payment_id=?, razorpay_signature=? 
        WHERE booking_id=?");
    $update->bind_param("ssi", $payment_id, $signature, $booking_id);
    $update->execute();

    echo "<script>alert('Payment Successful!'); window.location='success.php';</script>";

} catch (Exception $e) {
    echo "<script>alert('Payment verification failed.'); window.location='failed.php';</script>";
}
?>