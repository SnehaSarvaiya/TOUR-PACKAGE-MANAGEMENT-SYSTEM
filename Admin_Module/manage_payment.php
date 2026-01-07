<?php
session_start();
include('../config.php');

// Redirect to login if admin not logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch payment data from database
$query = "SELECT payment_id, user_id, booking_id, amount, payment_date, status 
          FROM payment
          ORDER BY payment_date DESC";

$result = $conn->query($query);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Manage Payments | Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f9;
            font-family: 'Poppins', sans-serif;
        }

        .container {
            margin-top: 50px;
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
        }

        th {
            background-color: #007bff;
            color: white;
        }

        .status-paid {
            color: green;
            font-weight: bold;
        }

        .status-pending {
            color: orange;
            font-weight: bold;
        }

        .status-failed {
            color: red;
            font-weight: bold;
        }

        a.back-link {
            text-decoration: none;
            color: #007bff;
            font-weight: 500;
        }

        a.back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="card p-4">
            <h3 class="mb-3"><i class="fa-solid fa-credit-card"></i> Manage Payments</h3>

            <a href="dashboard.php" class="back-link mb-3 d-inline-block"><i class="fa-solid fa-arrow-left"></i> Back to
                Dashboard</a>

            <table class="table table-hover table-bordered align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User Name</th>
                        <th>Amount (₹)</th>
                        <th>Payment Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "SELECT 
              p.payment_id, 
              u.name AS user_name, 
              p.amount, 
              p.payment_date, 
              p.status
          FROM payment p
          JOIN users u ON p.user_id = u.id
          ORDER BY p.payment_date DESC";

                    $result = $conn->query($query);

                    if ($result && $result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            // Determine CSS class for status
                            $statusClass = '';
                            if ($row['status'] === 'Paid') {
                                $statusClass = 'status-paid';
                            } elseif ($row['status'] === 'Pending') {
                                $statusClass = 'status-pending';
                            } else {
                                $statusClass = 'status-failed';
                            }

                            echo "<tr>
                <td>{$row['payment_id']}</td>
                <td>{$row['user_name']}</td>
                <td>{$row['amount']}</td>
                <td>{$row['payment_date']}</td>
                <td class='{$statusClass}'>{$row['status']}</td>
              </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5' class='text-center text-muted'>No payments found.</td></tr>";
                    }
                    ?>

                </tbody>
            </table>
        </div>
    </div>

</body>

</html>