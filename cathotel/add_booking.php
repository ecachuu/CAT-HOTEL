<?php
session_start();
require_once "config.php";

$showSuccess = false;
$showError = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $room_id = $_POST["room_id"];
    $booking_date = $_POST["booking_date"];
    $booking_time = $_POST["booking_time"];
    $purpose = $_POST["purpose"];
    $customer_id = $_POST["customer_id"];

    // Check if customer exists
    $check = $link->prepare("SELECT id FROM customers WHERE id = ?");
    $check->bind_param("i", $customer_id);
    $check->execute();
    $check->store_result();

    if ($check->num_rows === 0) {
        $showError = "❌ Error: Customer ID not found.";
    } else {
        $stmt = $link->prepare("INSERT INTO bookings (room_id, booking_date, booking_time, purpose, customer_id) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("isssi", $room_id, $booking_date, $booking_time, $purpose, $customer_id);

        if ($stmt->execute()) {
            $showSuccess = true;
        } else {
            $showError = "❌ Error: " . $stmt->error;
        }

        $stmt->close();
    }

    $check->close();
    $link->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Booking</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #fff7f0;
            margin: 0;
            padding: 40px;
            position: relative;
            min-height: 100vh;
        }

        .form-container {
            background-color: #ffffff;
            padding: 30px 40px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            max-width: 500px;
            margin: 0 auto;
        }

        h2 {
            text-align: center;
            color: #614124;
            margin-bottom: 30px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #5e3e2f;
        }

        input[type="text"],
        input[type="number"],
        input[type="date"],
        input[type="time"] {
            width: 100%;
            padding: 10px 12px;
            margin-bottom: 20px;
            border: 1px solid #d4c4b3;
            border-radius: 8px;
            font-size: 15px;
            background-color: #fcf8f4;
        }

        input[type="submit"] {
            background-color: #d9b89c;
            color: #222;
            border: none;
            padding: 12px 18px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            width: 100%;
            transition: background-color 0.3s ease;
        }

        input[type="submit"]:hover {
            background-color: #c89a7a;
        }

        .back-button {
    position: fixed;
    top: 20px;
    left: 20px;
    z-index: 1000;
}

.back-button a {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 60px;
    height: 60px;
    font-size: 30px;
    background-color: #f2dfcc;
    border-radius: 50%;
    border: 2px solid #c2b2a3;
    color: #333;
    text-decoration: none;
    transition: background-color 0.3s, transform 0.2s;
}

.back-button a:hover {
    background-color: #dabfa6;
    transform: scale(1.1);
}

        .home-button {
    position: fixed;
    top: 20px;
    left: 20px;
    z-index: 999;
}

.home-button a {
    text-decoration: none;
    font-size: 24px;
    background-color: #eee0d1;
    padding: 10px 14px;
    border-radius: 50%;
    display: inline-block;
    border: 1px solid #c2b2a3;
    transition: background-color 0.3s;
    color: #333;
}

.home-button a:hover {
    background-color: #d2bfae;
}

    </style>
</head>
<body>
<div class="back-button">
    <a href="manage_rooms.php" title="Back">⬅</a>
</div>

<div class="form-container">
    <h2>🐾 New Booking Form</h2>

    <form method="POST" action="">
        <label>Room ID:</label>
        <input type="number" name="room_id" required>

        <label>Booking Date:</label>
        <input type="date" name="booking_date" required>

        <label>Booking Time:</label>
        <input type="time" name="booking_time" required>

        <label>Purpose:</label>
        <input type="text" name="purpose" placeholder="E.g., Grooming, Boarding..." required>

        <label>Customer ID:</label>
        <input type="number" name="customer_id" required>

        <input type="submit" name="submit" value="➕ Book Now">
    </form>
</div>

<?php if ($showSuccess): ?>
<script>
    alert("✅ Booking added successfully!");
</script>
<?php elseif (!empty($showError)): ?>
<script>
    alert("<?= $showError ?>");
</script>
<?php endif; ?>

</body>
</html>
