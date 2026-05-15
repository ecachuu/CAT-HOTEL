<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Catnapp Inn</title>
    <link rel="stylesheet" href="css/bootstrap.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8e5d4;
            margin: 0;
            padding: 0;
        }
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
        .hero {
            background-color: #fef5ee;
            text-align: center;
            padding: 40px 20px;
        }
        .hero img {
            max-width: 150px;
            margin-bottom: 20px;
        }
        .hero h1 {
            font-size: 36px;
            margin-bottom: 10px;
        }
        .features {
            display: flex;
            justify-content: space-around;
            padding: 40px 20px;
            background-color: #e7ccaf;
        }
        .feature-box {
            text-align: center;
            padding: 20px;
        }
        .feature-box img {
            width: 50px;
            margin-bottom: 10px;
        }
        .booking-btn {
            background-color: #c8a97e;
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            font-size: 18px;
            cursor: pointer;
            margin-top: 10px;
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
        <a href="login.php">Log In</a>
        <a href="register.php">Sign Up</a>
    </div>
</nav>

<div class="hero">
    <img class="img-fluid" height=300 width=300 src="images/kucen.png"</img>
    <h1>CATNAPP INN</h1>
    <p>Your cat's comfort, our priority.</p>
    <button class="booking-btn" onclick="location.href='login.php'">Book Now!</button>
</div>
</body>
</html>