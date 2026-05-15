<?php
// delete_booking.php
require_once "config.php"; // adjust if your DB connection file is named differently

if (isset($_GET['id'])) {
    $booking_id = intval($_GET['id']); // clean ID input

    // Prepare delete query
    $stmt = $link->prepare("DELETE FROM bookings WHERE booking_id = ?");
    $stmt->bind_param("i", $booking_id);

    if ($stmt->execute()) {
        // Redirect back with success
        header("Location: manage_rooms.php?msg=deleted");
        exit;
    } else {
        echo "❌ Error deleting booking: " . $stmt->error;
    }

    $stmt->close();
    $link->close();
} else {
    echo "❗ Booking ID not found.";
}
?>
