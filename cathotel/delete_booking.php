<?php
session_start();
require_once "config.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['booking_id'])) {
    $booking_id = intval($_POST['booking_id']);

    // Optional: Validate booking_id > 0
    if ($booking_id > 0) {
        // Delete booking
        $stmt = $link->prepare("DELETE FROM bookings WHERE booking_id = ?");
        $stmt->bind_param("i", $booking_id);
        
        if ($stmt->execute()) {
            $stmt->close();
            $link->close();

            // Redirect back with success message (optionally keep the date param)
            // You can pass the date to redirect if you want, example:
            // header("Location: manage_rooms.php?date=YYYY-MM-DD&msg=deleted");
            // For now, redirect without date:
            header("Location: manage_rooms.php?msg=deleted");
            exit;
        } else {
            $error = "Failed to delete booking: " . $stmt->error;
            $stmt->close();
        }
    } else {
        $error = "Invalid booking ID.";
    }
} else {
    $error = "Invalid request.";
}

// If error, show message and back link
?>

<!DOCTYPE html>
<html>
<head>
    <title>Delete Booking Error</title>
</head>
<body>
    <h2>Error</h2>
    <p><?php echo htmlspecialchars($error ?? "Unknown error."); ?></p>
    <p><a href="manage_rooms.php">Go Back</a></p>
</body>
</html>
