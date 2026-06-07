<?php

session_start();

include("database/connection.php");

if(isset($_POST['login']))
{
    $email = $_POST['email'];

    $password = $_POST['password'];

    $selected_role = $_POST['role'];

    $sql = "SELECT * FROM users
            WHERE email='$email'
            AND role='$selected_role'";

    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) > 0)
    {
        $row = mysqli_fetch_assoc($result);

        if(password_verify($password, $row['password']))
        {
            $_SESSION['user_id'] = $row['id'];

            $_SESSION['user_name'] = $row['name'];

            $_SESSION['role'] = $row['role'];

            /* Role Based Redirect */

            if($row['role'] == 'admin')
            {
                header("Location: admin/dashboard.php");
            }
            else
            {
                header("Location: dashboard.php");
            }
        }
        else
        {
            echo "<script>alert('Wrong Password')</script>";
        }
    }
    else
    {
        echo "<script>alert('Invalid Role or Email')</script>";
    }
}

?>

<!DOCTYPE html>
<html>

<head>

    <title>Login</title>

    <link rel="stylesheet" href="css/style.css">

</head>

<body>

<div class="form-container">

    <h2>Login 🌿</h2>

    <form method="POST">

        <input type="email"
               name="email"
               placeholder="Enter Email"
               required>

        <input type="password"
               name="password"
               placeholder="Enter Password"
               required>

        <!-- Role Selection -->

        <select name="role" required>

            <option value="">Select Role</option>

            <option value="user">User</option>

            <option value="admin">Admin</option>

        </select>

        <button type="submit"
                name="login">

            Login

        </button>

    </form>

    <p>

        Don't have an account?

        <a href="register.php">

            Register

        </a>

    </p>

</div>

</body>
</html>