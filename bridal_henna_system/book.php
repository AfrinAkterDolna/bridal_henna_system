<?php

session_start();

include("database/connection.php");

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
}

/* Booking Insert */

if(isset($_POST['book_now']))
{
    $user_id = $_SESSION['user_id'];

    $category_id = $_POST['category'];

    $slot_id = $_POST['slot'];

    $booking_date = $_POST['booking_date'];

    $payment_method = $_POST['payment_method'];

    $sql = "INSERT INTO bookings(user_id, category_id, slot_id, booking_date, payment_method)
            VALUES('$user_id','$category_id','$slot_id','$booking_date','$payment_method')";

    $result = mysqli_query($conn, $sql);

    if($result)
    {
        mysqli_query($conn, "UPDATE time_slots SET status='booked' WHERE id='$slot_id'");

        $success = "Appointment Booked Successfully";
    }
    else
    {
        echo "<script>alert('Booking Failed')</script>";
    }
}

?>

<!DOCTYPE html>
<html>

<head>

    <title>Book Appointment</title>

    <link rel="stylesheet" href="css/style.css">

</head>

<body>

<div class="form-container">
   

<?php
if(isset($success))
{
?>

<div class="success-message">
    <?php echo $success; ?>
</div>

<?php
}
?>



    <h2>Book Appointment 🌿</h2>

    <form method="POST">

        <!-- Category -->

        <select name="category" required>

            <option value="">Select Category</option>

            <?php

            $category_query = mysqli_query($conn, "SELECT * FROM categories");

            while($category = mysqli_fetch_assoc($category_query))
            {
            ?>

            <option value="<?php echo $category['id']; ?>">

                <?php echo $category['category_name']; ?>
                -
                ৳<?php echo $category['price']; ?>

            </option>

            <?php
            }
            ?>

        </select>

        <!-- Time Slot -->

        <select name="slot" required>

            <option value="">Select Time Slot</option>

            <?php

            $slot_query = mysqli_query($conn,
            "SELECT * FROM time_slots WHERE status='available'");

            while($slot = mysqli_fetch_assoc($slot_query))
            {
            ?>

            <option value="<?php echo $slot['id']; ?>">

                <?php echo $slot['slot_time']; ?>

            </option>

            <?php
            }
            ?>

        </select>

        <!-- Date -->

        <input type="date" name="booking_date" required>

        <!-- Payment -->

        <select name="payment_method" required>

            <option value="">Select Payment Method</option>

            <option value="handcash">Hand Cash</option>

            <option value="online">Online Payment</option>

        </select>

        <button type="submit" name="book_now">

            Confirm Booking

        </button>

    </form>

    <br>

    <a href="dashboard.php" class="btn">

        Back to Dashboard

    </a>

</div>

</body>
</html>