<?php

session_start();

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
}

?>

<!DOCTYPE html>
<html>

<head>

    <title>Dashboard</title>

    <link rel="stylesheet" href="css/style.css">

</head>

<body>

<div class="container">

    <h1>Welcome, <?php echo $_SESSION['user_name']; ?> 🌿</h1>

    <p>You are successfully logged in.</p>

    <a href="book.php" class="btn">Book Appointment</a>
<a href="my_bookings.php" class="btn">
    My Bookings
</a>
    <a href="logout.php" class="btn">Logout</a>

</div>

</body>
</html>