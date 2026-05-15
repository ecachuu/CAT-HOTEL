<?php
session_start();
if (!isset($_SESSION["loggedin"]) || $_SESSION["role"] !== "customer") {
    header("Location: login.php");
    exit;
}
require_once 'config.php';

// Get all cats owned by this user
$catsResult = $conn->query("SELECT * FROM cats WHERE name = '" . $_SESSION['username'] . "'");
$cats = [];
while ($row = $catsResult->fetch_assoc()) {
    $cats[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Make Booking</title>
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
        margin-bottom: 20px;
    }
    form {
        max-width: 700px;
        margin: auto;
        background: #E7CCAF;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }
    .form-group {
        margin-bottom: 15px;
    }
    .form-group:focus-within {
        background-color: #F3E5D5;
        border-radius: 4px;
        padding: 5px;
    }
    label {
        font-weight: bold;
        display: block;
        margin-bottom: 5px;
    }
    input[type="text"], input[type="date"], select {
        width: 100%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 4px;
    }
    .button-container {
        text-align: center;
        margin-top: 20px;
    }
    button {
        background-color: #C8A97E;
        color: white;
        border: none;
        padding: 12px 20px;
        margin: 5px;
        font-size: 16px;
        border-radius: 6px;
        cursor: pointer;
        transition: background 0.3s ease;
    }
    button:hover {
        background-color: #B18B6A;
    }
  </style>
</head>
<body>

  <h2>Let's make a booking with us. ❤️ </h2>

  <form method="POST" action="process_booking.php">
    <div class="form-group">
      <label>Customer Name</label>
      <input type="text" name="customer_name" class="form-control" value="<?php echo htmlspecialchars($_SESSION['username']); ?>" readonly>
    </div>

    <div class="form-group">
      <label>Room</label>
      <select name="room_number" class="form-select" required>
        <option value="">-- Select Room --</option>
        <option value="1">Standard Room – RM50</option>
        <option value="2">Deluxe Room – RM80</option>
        <option value="3">Luxury Room – RM120</option>
      </select>
    </div>

    <div class="form-group">
      <label>Booking Date</label>
      <input type="date" name="booking_date" class="form-control" required>
    </div>

    <div class="form-group">
      <label>Number of Cats (Max 3)</label>
      <select id="numCats" class="form-select" required>
        <option value="">-- Select Number of Cats --</option>
        <option value="1">1 Cat</option>
        <option value="2">2 Cats</option>
        <option value="3">3 Cats</option>
      </select>
    </div>

    <div class="form-group" id="catSelectionGroup">
      <!-- Cat selections will be shown here -->
    </div>

    <div class="button-container">
      <button type="submit">Book Now</button>
      <button type="reset" onclick="location.reload()">Reset</button>
    </div>
  </form>

  <script>
    const catOptions = `
      <?php foreach ($cats as $cat): ?>
        <option value="<?php echo $cat['id']; ?>">
          <?php echo "{$cat['name']} ({$cat['breed']}, {$cat['age']} yrs)"; ?>
        </option>
      <?php endforeach; ?>
    `.trim();

    const catGroup = document.getElementById('catSelectionGroup');
    const numCats = document.getElementById('numCats');

    numCats.addEventListener('change', function () {
        catGroup.innerHTML = ''; // Clear previous selections
        const count = parseInt(this.value);
        for (let i = 1; i <= count; i++) {
            const label = document.createElement('label');
            label.textContent = `Choice ${i}`;
            label.classList.add('mt-2');

            const select = document.createElement('select');
            select.name = 'cat_ids[]';
            select.classList.add('form-select', 'cat-select');

            select.innerHTML = `<option value="">-- Select Cat --</option>` + catOptions;
            catGroup.appendChild(label);
            catGroup.appendChild(select);
        }
    });

    // Prevent duplicate cat selections
    document.addEventListener('change', function () {
        const selects = document.querySelectorAll('.cat-select');
        const values = Array.from(selects).map(s => s.value);

        selects.forEach(select => {
            const currentValue = select.value;
            Array.from(select.options).forEach(option => {
                if (
                    option.value !== '' &&
                    values.includes(option.value) &&
                    option.value !== currentValue
                ) {
                    option.disabled = true;
                } else {
                    option.disabled = false;
                }
            });
        });
    });
  </script>

</body>
</html>
