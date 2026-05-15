<?php
session_start();
if (!isset($_SESSION["loggedin"]) || $_SESSION["role"] !== "admin") {
    header("Location: login.php");
    exit;
}

require_once "config.php";

// Initialize variables
$result = null;
$error = null;

try {
    $sql = "SELECT 
                cust.username AS owner_username,
                cat.name AS cat_name,
                cat.breed AS cat_breed,
                cat.age AS cat_age,
                book.purpose AS booking_purpose,
                book.booking_date,
                book.booking_time
            FROM bookings book
            JOIN cats cat ON book.cat_id = cat.id
            JOIN customers cust ON cat.owner_id = cust.id";
    $result = $conn->query($sql);
    
    if ($result === false) {
        throw new Exception("Database query failed: " . $conn->error);
    }
} catch (Exception $e) {
    $error = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Cat Hotel Bookings</title>
    <link rel="stylesheet" href="css/bootstrap.css">
    <style>
        body { background-color: #fff5e1; font-family: Arial, sans-serif; padding: 20px; }
        nav {
            background-color: #b38867;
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
        .container { max-width: 800px; margin: auto; }
        h2 { text-align: center; color: #4a4a4a; margin-bottom: 30px; }
        .list-group-item { 
            background: #f3e5d5; 
            border-radius: 6px; 
            margin-bottom: 10px;
            padding: 15px;
        }
        .alert { max-width: 800px; margin: 20px auto; }
        .cat-info, .booking-info { margin-top: 10px; }
    </style>
</head>
<body>

<nav>
    <div><strong>Cat Hotel Admin</strong></div>
    <div class="auth-buttons">
        <a href="admin_dashboard.php" class="btn btn-light">Back</a>
        <a href="logout.php" class="btn btn-light">Logout</a>
    </div>
</nav>

<div class="container">
    <h2>Cat Hotel Bookings</h2>

    <!-- Add Booking Button -->
    <div class="text-end mb-3">
        <a href="add_booking.php" class="btn btn-success">➕ Add Booking</a>
    </div>
    
    <!-- Error Display -->
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    
    <!-- Booking List -->
    <div class="list-group">
        <?php
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo '<div class="list-group-item">';
                echo '<h5>Owner: ' . htmlspecialchars($row['owner_username']) . '</h5>';
                echo '<div class="cat-info">';
                echo '<p><strong>Cat Name:</strong> ' . htmlspecialchars($row['cat_name']) . '</p>';
                echo '<p><strong>Breed:</strong> ' . htmlspecialchars($row['cat_breed']) . '</p>';
                echo '<p><strong>Age:</strong> ' . htmlspecialchars($row['cat_age']) . ' years</p>';
                echo '</div>';
                echo '<div class="booking-info">';
                echo '<p><strong>Purpose:</strong> ' . htmlspecialchars($row['booking_purpose']) . '</p>';
                echo '<p><strong>Date:</strong> ' . htmlspecialchars($row['booking_date']) . '</p>';
                echo '<p><strong>Time:</strong> ' . htmlspecialchars($row['booking_time']) . '</p>';
                echo '</div>';
                echo '</div>';
            }
        } else {
            echo '<div class="list-group-item">No bookings found.</div>';
        }

        // Close DB connection
        if (isset($conn)) {
            $conn->close();
        }
        ?>
    </div>
</div>

</body>
</html>
