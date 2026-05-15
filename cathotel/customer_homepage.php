<?php
session_start();
if (!isset($_SESSION["loggedin"]) || $_SESSION["role"] !== "customer") {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Customer Dashboard</title>
    <link rel="stylesheet" href="css/bootstrap.css">
    <style>
        body { background-color: #fff5e1; font-family: Arial; padding: 20px; }

        nav {
            background-color: #d9b89c;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        nav a {
            margin: 0 15px;
            text-decoration: none;
            color: #000;
            font-weight: bold;
        }

        .auth-buttons a {
            background-color: white;
            padding: 8px 16px;
            margin-left: 10px;
            border-radius: 6px;
            font-weight: bold;
        }

        .container { max-width: 900px; margin: auto; }
        h2 { text-align: center; color: #4a4a4a; }

        .dashboard-buttons {
            margin-top: 30px;
        }

        .btn-custom {
            width: 100%;
            margin-bottom: 20px;
            background-color: #E1BF9C;
            border: none;
            color: #000;
            font-weight: bold;
        }

        .btn-custom:hover {
            background-color: #d4a97c !important;
            color: white !important;
        }
    </style>
</head>
<body>
    <nav>
        <div>
            <a href="index.php">Home</a>
            <a href="servicesprovided.php">Services</a>
            <a href="contact.php">Contact</a>
        </div>
        <div class="auth-buttons">
            <a href="logout.php">Log Out</a>
        </div>
    </nav>

    <div class="container">
        <h2>Welcome, <?php echo htmlspecialchars($_SESSION["username"]); ?>!</h2>
        <div style="text-align:center; margin: 20px 0;">
            <img src="images/kucin.jpg" height="200" width="200" alt="Cat Image" class="img-fluid">
        </div>
        <p style="text-align:center;">Here's what you can do:</p>

        <div class="row dashboard-buttons text-center justify-content-center">
            <!-- Row 1: 2 buttons -->
            <div class="col-md-3">
                <a href="choose_services.php" class="btn btn-custom btn-lg w-100"> Choose Services</a>
            </div>
            <div class="col-md-3">
                <a href="make_booking.php" class="btn btn-custom btn-lg w-100">Make Booking</a>
            </div>
        </div>

        <div class="row dashboard-buttons text-center justify-content-center">
            <!-- Row 2: 3 buttons -->
            <div class="col-md-3">
                <a href="rooms.php" class="btn btn-custom btn-lg w-100">View Available Rooms</a>
            </div>
            <div class="col-md-3">
                <a href="view_booking.php" class="btn btn-custom btn-lg w-100">View Booking History</a>
            </div>
            <div class="col-md-3">
                <a href="viewownersandcat.php" class="btn btn-custom btn-lg w-100">View Owners & Cats</a>
            </div>
        </div>
    </div>
</body>
</html>