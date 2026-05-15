<?php
session_start();
if (!isset($_SESSION["loggedin"]) || $_SESSION["role"] !== "customer") {
    header("Location: login.php");
    exit;
}
include 'config.php';

$sql = "
    SELECT 
        b.booking_id, 
        b.customer_id, 
        b.room_id AS booked_room_id, 
        b.booking_date, 
        c.name AS cat_name, 
        c.breed, 
        c.age, 
        r.room_name, 
        r.room_type, 
        r.price
    FROM bookings b
    JOIN customers cu ON b.customer_id = cu.username
    JOIN cats c ON c.owner_id = cu.id
    LEFT JOIN rooms r ON r.room_id = b.room_id
    WHERE b.customer_id = '" . $conn->real_escape_string($_SESSION["username"]) . "'
    ORDER BY b.booking_date DESC
";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>View Bookings</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
        font-family: Arial, sans-serif;
        padding: 20px;
        background-color: #EDD9C2;
    }
    h2 {
        text-align: center;
        color: #4a4a4a;
        margin-bottom: 30px;
    }
    .container {
        background: #E7CCAF;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }
    table {
        background: white;
        border-radius: 8px;
        overflow: hidden;
    }
    th {
        background-color: #C8A97E;
        color: white;
        text-align: center;
    }
    td {
        text-align: center;
    }
    tr:hover {
        background-color: #f8f1e8;
    }
  </style>
</head>
<body>
<div class="container mt-5">
  <h2>Let's view the bookings. ❤️</h2>
  <table class="table table-bordered table-striped">
    <thead>
      <tr>
        <th>ID</th>
        <th>Customer</th>
        <th>Cat</th>
        <th>Breed</th>
        <th>Age</th>
        <th>Room</th>
        <th>Type</th>
        <th>Price</th>
        <th>Date</th>
      </tr>
    </thead>
    <tbody>
    <?php while ($row = $result->fetch_assoc()) { ?>
      <tr>
        <td><?= $row['id'] ?></td>
        <td><?= htmlspecialchars($row['customer_name']) ?></td>
        <td><?= htmlspecialchars($row['cat_name']) ?></td>
        <td><?= htmlspecialchars($row['breed']) ?></td>
        <td><?= htmlspecialchars($row['age']) ?></td>
        <td><?= htmlspecialchars($row['room_name']) ?></td>
        <td><?= htmlspecialchars($row['room_type']) ?></td>
        <td>RM<?= htmlspecialchars($row['price']) ?></td>
        <td><?= htmlspecialchars($row['booking_date']) ?></td>
      </tr>
    <?php } ?>
    </tbody>
  </table>
</div>
</body>
</html>

