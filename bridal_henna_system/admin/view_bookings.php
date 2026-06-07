<?php

session_start();

include("../database/connection.php");

?>

<!DOCTYPE html>
<html>

<head>

    <title>View Bookings</title>

    <link rel="stylesheet" href="../css/style.css">

</head>

<body>

<div class="booking-container">

    <h1>All Appointment Bookings 🌿</h1>

    <table>

        <tr>
            <th>User Name</th>
            <th>Category</th>
            <th>Slot Time</th>
            <th>Date</th>
            <th>Payment</th>
            <th>Status</th>
        </tr>

<?php

$sql = "SELECT bookings.*,
               users.name,
               categories.category_name,
               time_slots.slot_time

        FROM bookings

        JOIN users
        ON bookings.user_id = users.id

        JOIN categories
        ON bookings.category_id = categories.id

        JOIN time_slots
        ON bookings.slot_id = time_slots.id";

$result = mysqli_query($conn, $sql);

while($row = mysqli_fetch_assoc($result))
{
?>

<tr>

    <td><?php echo $row['name']; ?></td>

    <td><?php echo $row['category_name']; ?></td>

    <td><?php echo $row['slot_time']; ?></td>

    <td><?php echo $row['booking_date']; ?></td>

    <td><?php echo $row['payment_method']; ?></td>

    <td><?php echo $row['booking_status']; ?></td>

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