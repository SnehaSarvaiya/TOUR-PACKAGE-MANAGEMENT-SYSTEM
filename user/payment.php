<?php
include '../config.php';

if (!isset($_GET['booking_id'])) {
  die("Booking ID missing");
}

$booking_id = (int) $_GET['booking_id'];

// Fetch booking amount
$stmt = $conn->prepare("SELECT amount FROM booking WHERE booking_id = ?");
$stmt->bind_param("i", $booking_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
  die("Invalid booking");
}

$row = $result->fetch_assoc();
$amount = $row['amount'];
?>

<!DOCTYPE html>
<html>

<head>
  <title>Payment</title>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
  <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
</head>

<body>
  <h2>Pay for Your Tour</h2>
  <p><strong>Amount:</strong> ₹
    <?php echo $amount; ?>
  </p>

  <button id="payBtn" style="padding:10px 25px; background:black; color:white; cursor:pointer;">
    Pay with Razorpay
  </button>

  <script>
    $(document).ready(function () {
      $("#payBtn").click(function () {
        $.ajax({
          url: "create_order.php",
          method: "POST",
          data: { booking_id: <?php echo json_encode($booking_id); ?> },
          dataType: "json",
          success: function (data) {
            if (data.error) {
              alert(data.error);
              return;
            }

            var options = {
              key: data.key,
              amount: data.amount,
              currency: "INR",
              name: "Tour Booking",
              description: "Payment for Tour",
              order_id: data.order_id,
              handler: function (response) {
                window.location.href = "verify_payment.php?payment_id="
                  + response.razorpay_payment_id
                  + "&order_id=" + response.razorpay_order_id
                  + "&signature=" + response.razorpay_signature
                  + "&booking_id=<?php echo $booking_id; ?>";
              },
              theme: { color: "#3399cc" }
            };

            var rzp1 = new Razorpay(options);
            rzp1.open();
          },
          error: function (err) {
            alert("Something went wrong. Please try again.");
            console.log(err.responseText);
          }
                });
    });
        });
  </script>
</body>

</html>