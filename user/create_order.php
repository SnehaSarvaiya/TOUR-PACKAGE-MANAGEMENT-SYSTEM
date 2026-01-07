<?php
// Must be first line
header('Content-Type: application/json');
error_reporting(E_ERROR | E_PARSE); // hide warnings/notices

include '../config.php';
require_once '../razorpay-php-2.9.2/Razorpay.php';

use Razorpay\Api\Api;

// Razorpay keys
$keyId = "rzp_test_S0tEgxgwGeTjrW";
$keySecret = "ouGNUQNyamk7JWoMs4JLtlVa";

if (!isset($_POST['booking_id'])) {
    echo json_encode(["error" => "Booking ID missing"]);
    exit;
}

$booking_id = (int) $_POST['booking_id'];

// Fetch booking amount
$stmt = $conn->prepare("SELECT amount FROM booking WHERE booking_id = ?");
$stmt->bind_param("i", $booking_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(["error" => "Invalid booking"]);
    exit;
}

$row = $result->fetch_assoc();
$amount = $row['amount'] * 100; // convert to paise

$api = new Api($keyId, $keySecret);

try {
    $order = $api->order->create([
        'receipt' => 'BOOK_' . $booking_id,
        'amount' => $amount,
        'currency' => 'INR',
        'payment_capture' => 1
    ]);

    echo json_encode([
        "key" => $keyId,
        "order_id" => $order['id'],
        "amount" => $amount
    ]);

} catch (Exception $e) {
    echo json_encode(["error" => $e->getMessage()]);
}
exit;
