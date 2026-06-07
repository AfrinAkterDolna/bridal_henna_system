<?php

session_start();

if(!isset($_SESSION['user_id']))
{
    header("Location: ../login.php");
}

if($_SESSION['role'] != 'admin')
{
    echo "Access Denied";
    exit();
}

?>

<!DOCTYPE html>
<html>

<head>

    <title>Admin Dashboard</title>

    <link rel="stylesheet" href="../css/style.css">

</head>

<body>

<div class="container">

    <h1>Admin Dashboard 🌿</h1>

    <p>Welcome Admin</p>

    <a href="manage_categories.php" class="btn">
        Manage Categories
    </a>

    <a href="manage_slots.php" class="btn">
        Manage Slots
    </a>

    <a href="view_bookings.php" class="btn">
        View Bookings
    </a>

    <a href="../logout.php" class="btn">
        Logout
    </a>

</div>

</body>
</html>