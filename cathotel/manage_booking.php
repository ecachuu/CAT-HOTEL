<?php
session_start();
if (!isset($_SESSION["loggedin"]) || $_SESSION["role"] !== "admin") {
    header("Location: login.php");
    exit;
}
include 'config.php';
$conn = $link;

// Delete Booking
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM bookings WHERE id = $id");
    echo "<div class='alert alert-danger text-center'>Booking deleted.</div>";
}

// Update Booking
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $room_number = $_POST['room_number'];
    $booking_date = $_POST['booking_date'];
    $cat_ids = $_POST['cat_ids'] ?? [];

    $stmt = $conn->prepare("UPDATE bookings SET room_number = ?, booking_date = ? WHERE id = ?");
    $stmt->bind_param("isi", $room_number, $booking_date, $id);
    $stmt->execute();
    $stmt->close();

    $conn->query("DELETE FROM booking_cats WHERE booking_id = $id");
    foreach ($cat_ids as $cat_id) {
        $stmt2 = $conn->prepare("INSERT INTO booking_cats (booking_id, cat_id) VALUES (?, ?)");
        $stmt2->bind_param("ii", $id, $cat_id);
        $stmt2->execute();
        $stmt2->close();
    }

    echo "<div class='alert alert-success text-center'>Booking updated including cats.</div>";
}

$result = $conn->query("SELECT * FROM bookings");
$rooms = $conn->query("SELECT * FROM rooms");
$catsList = $conn->query("SELECT * FROM cats");

$bookingCats = [];
$catResult = $conn->query("SELECT * FROM booking_cats");
while ($row = $catResult->fetch_assoc()) {
    $bookingCats[$row['booking_id']][] = $row['cat_id'];
}

$roomOptions = [];
while ($r = $rooms->fetch_assoc()) {
    $roomOptions[$r['room_id']] = $r['room_name'];
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Manage Bookings</title>
  <meta charset="UTF-8">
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
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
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
        vertical-align: middle;
    }
    .form-check {
        margin-bottom: 5px;
    }
    button, a.btn {
        border-radius: 6px;
    }
    .btn-warning {
        background-color: #E6B17E;
        border: none;
    }
    .btn-warning:hover {
        background-color: #D19A6A;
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
<div class="container mt-5">
  <h2>Manage Bookings</h2>
  <table class="table table-bordered table-striped align-middle">
    <thead>
      <tr>
        <th>ID</th>
        <th>Customer</th>
        <th>Room</th>
        <th>Date</th>
        <th>Cat(s)</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
    <?php while ($row = $result->fetch_assoc()) {
        // Clone the cats list every time to reset pointer
        $cats = clone $catsList;
        $catsList->data_seek(0);
    ?>
      <tr>
        <form method="POST">
          <td>
            <input type="hidden" name="id" value="<?= $row['id'] ?>">
            <?= $row['id'] ?>
          </td>
          <td><?= htmlspecialchars($row['customer_name']) ?></td>
          <td>
            <select name="room_number" class="form-select">
              <?php foreach ($roomOptions as $id => $name): 
                $selected = $row['room_number'] == $id ? 'selected' : '';
              ?>
                <option value="<?= $id ?>" <?= $selected ?>><?= $name ?></option>
              <?php endforeach; ?>
            </select>
          </td>
          <td>
            <input type="date" name="booking_date" class="form-control" value="<?= $row['booking_date'] ?>">
          </td>
          <td>
            <?php while ($cat = $cats->fetch_assoc()) {
              $checked = in_array($cat['id'], $bookingCats[$row['id']] ?? []) ? 'checked' : '';
              echo "<div class='form-check'>
                      <input class='form-check-input' type='checkbox' name='cat_ids[]' value='{$cat['id']}' $checked>
                      <label class='form-check-label'>{$cat['name']} ({$cat['breed']})</label>
                    </div>";
            } ?>
          </td>
          <td>
            <button type="submit" class="btn btn-warning btn-sm">Update</button>
            <a href="?delete=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this booking?');">Delete</a>
          </td>
        </form>
      </tr>
    <?php } ?>
    </tbody>
  </table>
</div>
</body>
</html>
