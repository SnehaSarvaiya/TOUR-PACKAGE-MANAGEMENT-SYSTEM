<?php
session_start();
include_once 'config.php'; // optional – if your config is in the same directory
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Dynamic Tour Group</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <!-- Font Awesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />

  <style>
    body {
      background-image: url('tour_packages/assets/bg.jpeg');
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      background-attachment: fixed;
      height: 100vh;
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      color: #fff;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      position: relative;
      overflow: hidden;
    }

    /* Dark translucent overlay */
    .overlay {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.55);
      backdrop-filter: blur(2px);
      z-index: 0;
    }

    /* Centered container */
    .main-container {
      position: relative;
      z-index: 2;
      background: rgba(255, 255, 255, 0.1);
      padding: 50px 30px;
      border-radius: 20px;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.4);
      max-width: 600px;
      width: 90%;
    }

    .main-container h1 {
      font-size: 2.2rem;
      font-weight: 700;
      color: #ffc107;
      margin-bottom: 10px;
      text-shadow: 0 0 10px rgba(255, 193, 7, 0.8);
    }

    .main-container p {
      font-size: 1.1rem;
      margin-bottom: 30px;
      color: #f8f9fa;
    }

    /* Buttons */
    .btn-custom {
      border: none;
      color: #fff;
      padding: 12px 30px;
      font-size: 1rem;
      margin: 10px;
      border-radius: 50px;
      transition: all 0.3s ease;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      text-decoration: none;
    }

    .btn-user {
      background: #0d6efd;
    }

    .btn-admin {
      background: #dc3545;
    }

    .btn-register {
      background: #198754;
    }

    .btn-custom:hover {
      transform: scale(1.08);
      filter: brightness(1.2);
      box-shadow: 0 0 20px rgba(255, 255, 255, 0.3);
    }

    /* Responsive tweaks */
    @media (max-width: 768px) {
      .main-container {
        padding: 35px 20px;
      }

      .main-container h1 {
        font-size: 1.8rem;
      }

      .btn-custom {
        width: 100%;
      }
    }
  </style>
</head>

<body>

  <div class="overlay"></div>

  <div class="main-container">
    <h1><i class="fa-solid fa-globe"></i> Dynamic Tour Group</h1>
    <p>Discover, Explore, and Book your next adventure with ease!</p>

    <div class="d-flex flex-column flex-md-row justify-content-center">
      <a href="user/login.php" class="btn btn-custom btn-user">
        <i class="fa-solid fa-user"></i> User Login
      </a>
      <a href="Admin_Module/login.php" class="btn btn-custom btn-admin">
        <i class="fa-solid fa-user-shield"></i> Admin Login
      </a>
      <a href="user/register.php" class="btn btn-custom btn-register">
        <i class="fa-solid fa-user-plus"></i> Register
      </a>
    </div>
  </div>

</body>

</html>