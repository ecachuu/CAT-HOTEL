<?php
require_once "config.php";

// Get selected date from URL or use today's date
$selectedDate = $_GET['date'] ?? date('Y-m-d');

// Show success popup if redirected with msg=deleted
$showSuccess = false;
if (isset($_GET['msg']) && $_GET['msg'] === 'deleted') {
    $showSuccess = true;
}

// Get all rooms
$rooms = $conn->query("SELECT * FROM rooms");

// Get bookings on selected date keyed by room_id for easy lookup
$sqlBookings = "SELECT booking_id, room_id FROM bookings WHERE booking_date = ?";
$stmtBookings = $conn->prepare($sqlBookings);
$stmtBookings->bind_param("s", $selectedDate);
$stmtBookings->execute();
$resultBookings = $stmtBookings->get_result();

$bookingsByRoom = [];
while ($booking = $resultBookings->fetch_assoc()) {
    $bookingsByRoom[$booking['room_id']] = $booking['booking_id'];
}
$stmtBookings->close();

?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Rooms</title>
    <style>
        /* Your existing styles here */
        body {
            background-color: #f9ede2;
            font-family: Arial, sans-serif;
            padding: 20px;
        }

        h2 {
            text-align: center;
            color: #333;
        }

        .top-controls {
            display: flex;
            justify-content: center;
            margin-bottom: 20px;
        }

        .form-container {
            text-align: center;
        }

        form {
            display: inline-block;
        }

        input[type="date"] {
            padding: 8px;
            font-size: 16px;
            border: 1px solid #aaa;
            border-radius: 6px;
        }

        button[type="submit"], .delete-button {
            padding: 8px 14px;
            font-size: 16px;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        button[type="submit"] {
            background-color: #d9b89c;
            color: black;
        }

        button[type="submit"]:hover {
            background-color: #c89a7a;
        }

        .delete-button {
            background-color: #e74c3c;
            color: white;
        }

        .delete-button:hover {
            background-color: #c0392b;
        }

        table {
            border-collapse: collapse;
            width: 70%;
            margin: 0 auto 30px auto;
            background-color: #fff7f0;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        th {
            background-color: #f0cfa4;
            font-size: 17px;
            padding: 12px;
        }

        td {
            border: 1px solid #aaa;
            padding: 10px;
            text-align: center;
        }

        td:first-child {
            background-color: #fbe9d6;
            font-weight: bold;
            font-size: 16px;
        }

        .status-occupied {
            color: red;
            font-weight: bold;
        }

        .status-available {
            color: green;
            font-weight: bold;
        }

        /* Back button styles */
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
    </style>
</head>
<body>

<div class="back-button">
    <a href="admin_dashboard.php" title="Admin Dashboard">⬅</a>
</div>

<h2>Room Status for <?php echo htmlspecialchars($selectedDate); ?></h2>

<div class="top-controls">
    <div class="form-container">
        <form method="get" action="">
            <label for="date">Select Date:</label>
            <input type="date" id="date" name="date" value="<?php echo htmlspecialchars($selectedDate); ?>" required>
            <button type="submit">Check</button>
        </form>
    </div>
</div>

<table>
    <tr>
        <th style="border-top-left-radius: 8px;">Room Name</th>
        <th>Status</th>
        <th style="border-top-right-radius: 8px;">Action</th>
    </tr>

    <?php while ($room = $rooms->fetch_assoc()): ?>
        <tr>
            <td><?php echo htmlspecialchars($room['room_name']); ?></td>
            <?php 
            $isOccupied = isset($bookingsByRoom[$room['room_id']]);
            ?>
            <td class="<?php echo $isOccupied ? 'status-occupied' : 'status-available'; ?>">
                <?php echo $isOccupied ? 'Occupied ❌' : 'Available ✅'; ?>
            </td>
            <td>
                <?php if ($isOccupied): ?>
                    <form method="POST" action="delete_booking.php" onsubmit="return confirm('Are you sure you want to delete this booking?');" style="margin:0;">
                        <input type="hidden" name="booking_id" value="<?php echo $bookingsByRoom[$room['room_id']]; ?>">
                        <button type="submit" class="delete-button">Delete</button>
                    </form>
                <?php else: ?>
                    &mdash;
                <?php endif; ?>
            </td>
        </tr>
    <?php endwhile; ?>
</table>

<div class="bottom-controls" style="width: 70%; margin: 0 auto; display: flex; justify-content: flex-end;">
    <a href="add_booking.php" class="add-booking-btn" style="background-color:#d9b89c; padding:10px 20px; font-weight:bold; text-decoration:none; color:black; border-radius:8px;">➕ Add New Booking</a>
</div>

<?php if ($showSuccess): ?>
<script>
    alert("✅ Booking deleted successfully!");
</script>
<?php endif; ?>

</body>
</html>

<?php
$conn->close();
?>
