<?php

session_start();

include("../database/connection.php");

/* Add Slot */

if(isset($_POST['add_slot']))
{
    $slot_time = $_POST['slot_time'];

    $sql = "INSERT INTO time_slots(slot_time)
            VALUES('$slot_time')";

    $result = mysqli_query($conn, $sql);

    if($result)
    {
        echo "<script>alert('Time Slot Added Successfully')</script>";
    }
    else
    {
        echo "<script>alert('Failed To Add Slot')</script>";
    }
}

?>

<!DOCTYPE html>
<html>

<head>

    <title>Manage Slots</title>

    <link rel="stylesheet" href="../css/style.css">

</head>

<body>

<div class="form-container">

    <h2>Add Time Slot 🌿</h2>

    <form method="POST">

        <input type="text"
               name="slot_time"
               placeholder="Example: 7:00 PM"
               required>

        <button type="submit"
                name="add_slot">

            Add Slot

        </button>

    </form>

    <br>

    <a href="dashboard.php" class="btn">

        Back Dashboard

    </a>

</div>

</body>
</html>