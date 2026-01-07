<?php
session_start();
include '../config.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_name = $_SESSION['user_name'];

// Fetch tour packages
$query = "SELECT * FROM package ORDER BY PID DESC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>User Home - Dynamic Tour Group</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background: #f7f7f7;
            font-family: 'Poppins', sans-serif;
        }

        .navbar {
            background-color: #212529;
        }

        .navbar-brand {
            font-weight: bold;
            color: #ffc107 !important;
        }

        .card {
            transition: 0.3s;
            border-radius: 10px;
        }

        .card:hover {
            transform: scale(1.03);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .btn-book {
            background-color: #ffc107;
            color: #212529;
            font-weight: 600;
        }

        .btn-book:hover {
            background-color: #ffcd39;
        }

        .welcome {
            background-color: #ffc107;
            color: #212529;
            padding: 15px;
            border-radius: 8px;
            font-weight: 600;
            text-align: center;
            margin: 20px auto;
            width: 60%;
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="#">Dynamic Tour Group</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item mx-2"><a class="nav-link active" href="user_home.php">Home</a></li>
                    <li class="nav-item mx-2"><a class="nav-link" href="shop.php">Store</a></li>
                    <li class="nav-item mx-2"><a class="nav-link" href="../tour_packages/tour.php">Tours</a></li>
                    <li class="nav-item mx-2"><a class="nav-link" href="logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Welcome Message -->
    <div class="welcome">
        Welcome back, <?= htmlspecialchars($user_name); ?> 👋 Explore our latest tour packages below!
    </div>

    <!-- Tour Packages -->
    <div class="container mt-4">
        <div class="row">
            <?php
            // Fetch all tour packages
            $query = "SELECT PID, package_name, type_of_tour, package_pic, duration, price FROM package";
            $result = $conn->query($query);

            if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "
        <div class='col-md-4 mb-4'>
            <div class='card shadow-sm h-100'>
                <img src='{$row['package_pic']}' class='card-img-top' alt='{$row['package_name']}' style='height: 200px; object-fit: cover;'>
                <div class='card-body'>
                    <h5 class='card-title text-dark'>{$row['package_name']}</h5>
                    <p class='text-muted mb-1'><i class='fa-solid fa-tag'></i> {$row['type_of_tour']}</p>
                    <p><i class='fa-solid fa-clock'></i> {$row['duration']}</p>
                    <p class='fw-bold text-success'>₹ {$row['price']}</p>
                    <a href='book_tour.php?package_id={$row['PID']}' class='btn btn-primary w-100'>
                        <i class='fa-solid fa-plane'></i> Book Now
                    </a>
                </div>
            </div>
        </div>";
                }
            } else {
                echo "<div class='text-center text-muted'>No tour packages available.</div>";
            }
            ?>

        </div>
    </div>

    <footer class="bg-dark text-white text-center py-3 mt-5">
        © <?= date("Y"); ?> Dynamic Tour Group. All Rights Reserved.
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>