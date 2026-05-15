<?php
session_start();
if (!isset($_SESSION["loggedin"]) || $_SESSION["role"] !== "customer") {
    header("Location: login.php");
    exit;
}
// Include config file
require_once "config.php";

$selectedDate = $_GET['date'] ?? date('Y-m-d');

// Get all rooms
$rooms = $conn->query("SELECT * FROM rooms");

// Get occupied room IDs on selected date
$occupied = [];
$result = $conn->query("SELECT room_id FROM bookings WHERE booking_date = '$selectedDate'");
while ($row = $result->fetch_assoc()) {
    $occupied[] = $row['room_id'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Available Rooms</title>
    <link rel="stylesheet" href="css/bootstrap.css">
	
	<style>
		body {
			font-family: Arial, sans-serif;
			text-align: center;
			background: #E1BF9C;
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
		.room-container {
			display: grid;
			grid-template-columns: repeat(4, 1fr);
			gap: 20px;
			padding: 20px;
		}
		
		.room {
			background: #fff
			border: #ccc
			padding : 20px;
			border-radius: 10px;
			cursor: pointer;
			}
			
		.occupied {
			background-color: #EDD9C2;
		}
			
		.available {
			background-color: #EDD9C2;
		}
		
		.room-info {
			display: none;
			position: fixed;
			top: 20%;
			left: 30%;
			background: chocolate;
			border: 2px solid #333;
			padding: 20px;
			border-radius: 10px;
			z-index: 100;
			}
			
		table {
			margin: auto; 
			table-align: center;
			background-color: #fff;
			border-collapse: collapse;
			border-radius: 10px;
			overflow: hidden;
			box-shadow: 0 2px 10px rgba(0,0,0,0.1);
		}

		th, td {
			text-align: center;
			padding: 12px 20px;
		}

		input[type="date"] {
			font-size: 18px;
			padding: 10px 15px;
			width: 250px;
			border: 2px solid #000;
			border-radius: 8px;
			text-align: center;
		}
	</style>
</head>
<body>
	<nav>
		<div>
			<a href="customer_homepage.php">Homepage</a>
			<a href="contactcustomer.php">Contact</a>
		</div>
	</nav>
	<h2>Room Status for <?= $selectedDate ?></h2>
	<form method="GET">
		<input type="date" name="date" value="<?= $selectedDate ?>" onchange="this.form.submit()" />
	</form>

	<table border="1" cellpadding="10">
		<style> text-align: center </style>
		<tr><th>Room</th><th>Status</th></tr>
		<?php while ($room = $rooms->fetch_assoc()): ?>
			<tr>
				<td><?= $room['room_name'] ?></td>
				<td style="color: <?= in_array($room['room_id'], $occupied) ? 'red' : 'green' ?>">
					<?= in_array($room['room_id'], $occupied) ? 'Occupied ❌' : 'Available ✅' ?>
				</td>
			</tr>
		<?php endwhile; ?>
	</table>
</body>
</html>
	