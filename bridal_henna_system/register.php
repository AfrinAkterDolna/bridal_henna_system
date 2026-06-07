<?php
include("database/connection.php");

if(isset($_POST['register']))
{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users(name, email, password)
            VALUES('$name', '$email', '$hashed_password')";

    $result = mysqli_query($conn, $sql);

    if($result)
    {
        echo "<script>alert('Registration Successful')</script>";
    }
    else
    {
        echo "<script>alert('Registration Failed')</script>";
    }
}
?>

<!DOCTYPE html>
<html>

<head>

    <title>User Registration</title>

    <link rel="stylesheet" href="css/style.css">

</head>

<body>

<div class="form-container">

    <h2>Create Account</h2>

    <form method="POST">

        <input type="text" name="name" placeholder="Enter Your Name" required>

        <input type="email" name="email" placeholder="Enter Your Email" required>

        <input type="password" name="password" placeholder="Enter Password" required>

        <button type="submit" name="register">Register</button>

    </form>

    <p>
        Already have an account?
        <a href="login.php">Login</a>
    </p>

</div>

</body>
</html>