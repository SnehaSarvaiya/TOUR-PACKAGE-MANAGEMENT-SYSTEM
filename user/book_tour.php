<?php
session_start();
include '../config.php';

// -------------------------------------------------------
// 1️⃣ USER MUST BE LOGGED IN
// -------------------------------------------------------
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please login first!'); window.location.href='login.php';</script>";
    exit;
}

$user_id = $_SESSION['user_id'];

// -------------------------------------------------------
// 2️⃣ CHECK IF PACKAGE ID IS PASSED
// -------------------------------------------------------
if (!isset($_GET['package_id'])) {
    echo "<script>alert('Package ID not provided!'); window.location.href='user_home.php';</script>";
    exit;
}

$package_id = intval($_GET['package_id']);

// -------------------------------------------------------
// 3️⃣ FETCH PACKAGE DETAILS
// -------------------------------------------------------
$stmt = $conn->prepare("SELECT * FROM package WHERE PID = ?");
$stmt->bind_param("i", $package_id);
$stmt->execute();
$package = $stmt->get_result()->fetch_assoc();

if (!$package) {
    echo "<script>alert('Package not found!'); window.location.href='user_home.php';</script>";
    exit;
}

// -------------------------------------------------------
// 4️⃣ IF USER SUBMITS BOOKING FORM (POST REQUEST)
// -------------------------------------------------------
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $travel_date = $_POST['travel_date'];
    $persons = intval($_POST['persons']);
    $total_amount = $package['price'] * $persons;

    // Insert booking record
    $insert = $conn->prepare("
    INSERT INTO booking (user_id, tour_id, booking_date, number_of_guests, travel_date, status)
    VALUES (?, ?, NOW(), ?, ?, 'Pending')
");

    $insert->bind_param("iiis", $user_id, $package_id, $persons, $travel_date);
    if ($insert->execute()) {
        $booking_id = $insert->insert_id;

        // Redirect to payment page
        echo "<script>
                alert('Booking Confirmed! Redirecting to Payment...');
                window.location.href='payment.php?booking_id={$booking_id}';
              </script>";
        exit;
    } else {
        echo "<script>alert('Booking Failed!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Book Tour - Dynamic Tour Group</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container mt-5">
        <div class="card shadow-lg p-4">
            <h2 class="text-center mb-3">Book Tour Package</h2>

            <h4 class="text-primary"><?php echo $package['package_name']; ?></h4>
            <p><strong>Duration:</strong> <?php echo $package['duration']; ?></p>
            <p><strong>Price:</strong> ₹<?php echo number_format($package['price'], 2); ?></p>

            <form action="" method="POST">
                <div class="mb-3">
                    <label class="form-label">Travel Date</label>
                    <input type="date" name="travel_date" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Number of Persons</label>
                    <input type="number" name="persons" class="form-control" min="1" value="1" required>
                </div>

                <button type="submit" class="btn btn-success w-100">
                    Confirm Booking & Proceed to Payment
                </button>
            </form>
        </div>
    </div>

</body>

</html>