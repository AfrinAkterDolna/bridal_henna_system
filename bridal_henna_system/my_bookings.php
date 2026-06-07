<?php

session_start();

include("database/connection.php");

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
}

$user_id = $_SESSION['user_id'];

?>

<!DOCTYPE html>
<html>

<head>

    <title>My Bookings</title>

    <link rel="stylesheet" href="css/style.css">

</head>

<body>

<div class="booking-container">

    <h1>My Appointments 🌿</h1>

    <table>

        <tr>

            <th>Category</th>

            <th>Slot Time</th>

            <th>Date</th>

            <th>Payment</th>

            <th>Status</th>

        </tr>

<?php

$sql = "SELECT bookings.*,
               categories.category_name,
               time_slots.slot_time

        FROM bookings

        JOIN categories
        ON bookings.category_id = categories.id

        JOIN time_slots
        ON bookings.slot_id = time_slots.id

        WHERE bookings.user_id='$user_id'";

$result = mysqli_query($conn, $sql);

while($row = mysqli_fetch_assoc($result))
{
?>

<tr>

    <td>
        <?php echo $row['category_name']; ?>
    </td>

    <td>
        <?php echo $row['slot_time']; ?>
    </td>

    <td>
        <?php echo $row['booking_date']; ?>
    </td>

    <td>
        <?php echo $row['payment_method']; ?>
    </td>

    <td>
        <?php echo $row['booking_status']; ?>
    </td>

</tr>

<?php
}
?>

    </table>

    <br>

    <a href="dashboard.php" class="btn">

        Back Dashboard

    </a>

</div>

</body>
</html>