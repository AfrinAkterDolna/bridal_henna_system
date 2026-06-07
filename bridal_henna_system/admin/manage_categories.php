<?php

session_start();

include("../database/connection.php");

/* Add Category */

if(isset($_POST['add_category']))
{
    $category_name = $_POST['category_name'];

    $price = $_POST['price'];

    $sql = "INSERT INTO categories(category_name, price)
            VALUES('$category_name','$price')";

    $result = mysqli_query($conn, $sql);

    if($result)
    {
        $success = "Category Added Successfully";
    }
    else
    {
        echo "<script>alert('Failed To Add Category')</script>";
    }
}

?>

<!DOCTYPE html>
<html>

<head>

    <title>Manage Categories</title>

    <link rel="stylesheet" href="../css/style.css">

</head>

<body>

<div class="form-container">

    <h2>Add New Category 🌿</h2>

    <form method="POST">

        <input type="text"
               name="category_name"
               placeholder="Category Name"
               required>

        <input type="number"
               name="price"
               placeholder="Price"
               required>

        <button type="submit"
                name="add_category">

            Add Category

        </button>

    </form>

    <br>

    <a href="dashboard.php" class="btn">

        Back Dashboard

    </a>

</div>

</body>
</html>