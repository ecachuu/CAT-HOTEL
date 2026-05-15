<?php
session_start();
if (!isset($_SESSION["loggedin"]) || $_SESSION["role"] !== "admin") {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="css/bootstrap.css">
    <style>
        body { background-color: #f9ede2; font-family: Arial; padding: 20px; }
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
		.auth-buttons a {
            background-color: white;
            padding: 8px 16px;
            margin-left: 10px;
            border-radius: 6px;
            font-weight: bold;
        }
        .container { max-width: 800px; margin: auto; }
        h2 { text-align: center; color: #333; }
        ul { list-style-type: none; padding: 0; }
        li { margin: 12px 0; background: #e6cfb0; padding: 12px 20px; border-radius: 6px; }
    </style>
</head>
<body>
	<nav>
		<div>
			<a href="index.php">Home</a>
		</div>
		<div class="auth-buttons">
			<a href="logout.php">Log Out</a>
		</div>
	</nav>
	
    <div class="container">
	
        <h2>Hello, Admin <?php echo htmlspecialchars($_SESSION["username"]); ?> !</h2>
		<div style="text-align:center; margin: 20px 0;">
			<img src="images/kucing.jpg" height="350" width="350" alt="Cat Image" class="img-fluid">
		</div>
        <p>Administrative controls:</p>
        <ul>
            <li><a href="manage_rooms.php">Manage Rooms</a></li>
            <li><a href="manage_services.php">Manage Services</a></li>
            <li><a href="manage_promotions.php">Manage Promotions</a></li>
            <li><a href="view_all_bookings.php">View All Bookings</a></li>
            <li><a href="view_owner_cat_info.php">View Owner & Cat Info</a></li>
        </ul>
    </div>
</body>
</html>