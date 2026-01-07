<?php
session_start();
include '../config.php';

// Redirect to login if admin not logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard | Tour Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            display: flex;
            background: #f4f6f9;
            font-family: 'Poppins', sans-serif;
        }

        .sidebar {
            width: 260px;
            background: linear-gradient(180deg, #007bff, #00d4ff);
            color: white;
            height: 100vh;
            padding: 20px;
            position: fixed;
            top: 0;
            left: 0;
            overflow-y: auto;
        }

        .sidebar h3 {
            text-align: center;
            margin-bottom: 20px;
            font-weight: bold;
        }

        .sidebar a {
            color: white;
            display: block;
            text-decoration: none;
            margin: 10px 0;
            padding: 10px;
            border-radius: 8px;
            transition: all 0.2s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background-color: rgba(255, 255, 255, 0.25);
        }

        .main-content {
            margin-left: 270px;
            padding: 40px;
            width: 100%;
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s ease;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card i {
            font-size: 36px;
            color: #007bff;
        }
    </style>
</head>

<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <h3><i class="fa-solid fa-user-shield"></i> Admin Panel</h3>
        <a href="dashboard.php" class="active"><i class="fa-solid fa-gauge"></i> Dashboard</a>
        <a href="manage_users.php"><i class="fa-solid fa-users"></i> Manage Users</a>
        <a href="manage_packages.php"><i class="fa-solid fa-suitcase-rolling"></i> Manage Packages</a>
        <a href="add_package.php"><i class="fa-solid fa-plus"></i> Add New Package</a>
        <a href="manage_shop.php"><i class="fa-solid fa-shop"></i> Manage Shop</a>
        <a href="manage_payment.php"><i class="fa-solid fa-credit-card"></i> Manage Payments</a>
        <a href="add_product.php"><i class="fa-solid fa-box-open"></i> Add Product</a>
        <a href="edit_product.php"><i class="fa-solid fa-pen-to-square"></i> Edit Product</a>
        <a href="delete_product.php"><i class="fa-solid fa-trash"></i> Delete Product</a>
        <a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <h1 class="mb-4"><i class="fa-solid fa-gauge-high"></i> Admin Dashboard</h1>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card p-4 text-center">
                    <i class="fa-solid fa-users"></i>
                    <h4 class="mt-3">Manage Users</h4>
                    <a href="manage_users.php" class="btn btn-primary mt-2">Go</a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card p-4 text-center">
                    <i class="fa-solid fa-suitcase-rolling"></i>
                    <h4 class="mt-3">Manage Packages</h4>
                    <a href="manage_packages.php" class="btn btn-primary mt-2">Go</a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card p-4 text-center">
                    <i class="fa-solid fa-shop"></i>
                    <h4 class="mt-3">Manage Shop</h4>
                    <a href="manage_shop.php" class="btn btn-primary mt-2">Go</a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card p-4 text-center">
                    <i class="fa-solid fa-plus"></i>
                    <h4 class="mt-3">Add Package</h4>
                    <a href="add_package.php" class="btn btn-primary mt-2">Go</a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card p-4 text-center">
                    <i class="fa-solid fa-box-open"></i>
                    <h4 class="mt-3">Add Product</h4>
                    <a href="add_product.php" class="btn btn-primary mt-2">Go</a>
                </div>
            </div>
        </div>
    </div>

</body>

</html>