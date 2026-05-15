<?php
session_start();
if (!isset($_SESSION["loggedin"]) || $_SESSION["role"] !== "admin") {
    header("Location: login.php");
    exit;
}
include 'config.php';

// Handle deletion
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM bookings WHERE booking_id = $id");
    echo "<div class='alert alert-danger text-center'>Booking deleted.</div>";
}

// Fetch all bookings with JOINs
$sql = "SELECT 
            b.booking_id,
            b.booking_date,
            b.booking_time,
            b.purpose,
            b.customer_id,
            c.name AS cat_name,
            c.breed AS cat_breed,
            r.room_name,
            r.room_type
        FROM bookings b
        JOIN cats c ON b.cat_id = c.id
        JOIN rooms r ON b.room_id = r.room_id";

$result = $conn->query($sql);
$bookings = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $bookings[] = $row;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>All Bookings</title>
  <meta charset="UTF-8">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
        background-color: #F3E5D3;
        font-family: Arial, sans-serif;
        padding: 30px;
    }
    .container {
        background-color: #FFF9F0;
        padding: 20px;
        border-radius: 10px;
    }
    h2 {
        text-align: center;
        margin-bottom: 20px;
        color: #5C4033;
    }
    table {
        background: white;
        border-radius: 10px;
        overflow: hidden;
    }
    th {
        background-color: #C8A97E;
        color: white;
    }
    td, th {
        text-align: center;
        vertical-align: middle;
    }
    .btn-danger {
        background-color: #D46A6A;
        border: none;
    }
    .btn-danger:hover {
        background-color: #B45353;
    }
  </style>
</head>
<body>

<div class="container">
  <h2>All Bookings</h2>

  <?php if (count($bookings) === 0): ?>
    <div class="alert alert-warning text-center">No bookings found.</div>
  <?php else: ?>
    <table class="table table-bordered table-striped">
      <thead>
        <tr>
          <th>ID</th>
          <th>Customer ID</th>
          <th>Room</th>
          <th>Date</th>
          <th>Time</th>
          <th>Purpose</th>
          <th>Cat</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($bookings as $row): ?>
        <tr>
          <td><?= $row['booking_id'] ?></td>
          <td><?= htmlspecialchars($row['customer_id']) ?></td>
          <td><?= htmlspecialchars($row['room_name']) ?> (<?= $row['room_type'] ?>)</td>
          <td><?= $row['booking_date'] ?></td>
          <td><?= $row['booking_time'] ?></td>
          <td><?= htmlspecialchars($row['purpose']) ?></td>
          <td><?= htmlspecialchars($row['cat_name']) ?> (<?= $row['cat_breed'] ?>)</td>
          <td>
            <a href="?delete=<?= $row['booking_id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this booking?')">Delete</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</div>

</body>
</html>
