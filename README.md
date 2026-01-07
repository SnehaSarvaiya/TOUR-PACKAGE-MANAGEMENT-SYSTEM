# Tour Booking System

A web-based **Tour Booking System** built with **PHP**, **MySQL**, and **Razorpay** for online payments. This project allows users to browse tours, book them, and pay securely online. Administrators can manage bookings and track payments.

---

## Features

### User Module
- Browse available tours across India
- Book a tour and view booking details
- Online payment integration using Razorpay
- Receive payment confirmation and booking details

### Admin Module
- View all bookings
- Manage users and bookings
- Track payment status

### Payment Integration
- Razorpay API integration for secure online payments
- Real-time payment verification
- Automatic redirection after payment success/failure

---

## Technologies Used

- **Frontend:** HTML, CSS, JavaScript, jQuery
- **Backend:** PHP 8+
- **Database:** MySQL
- **Payment Gateway:** Razorpay
- **Server Environment:** XAMPP / WAMP / LAMP
installation:
  steps:
    - "Clone the repository: git clone https://github.com/SnehaSarvaiya/TOUR-PACKAGE-MANAGEMENT-SYSTEM.git"
    - "Create a MySQL database (e.g., tourdb)"
    - "Import tourdb.sql using phpMyAdmin or MySQL CLI"
    - "Update config.php with database credentials"
    - "Ensure Razorpay SDK folder (razorpay-php-2.9.2) is included"
    - "Insert your Razorpay API keys in payment files"
    - "Start Apache and MySQL server (XAMPP/WAMP)"
    - "Open in browser: http://localhost/TOUR-PACKAGE-MANAGEMENT-SYSTEM/index.php"

