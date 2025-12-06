<?php
include 'config.php';

if (isset($_POST['submit'])) {
    $name     = $_POST['name'];
    $price    = $_POST['price'];
    $qty      = $_POST['quantity'];
    $category = $_POST['category'];

    mysqli_query($conn, "INSERT INTO products (name,price,quantity,category)
                         VALUES ('$name','$price','$qty','$category')");
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Add Product</title>
</head>

<body>
<div class="form-container">
<h2>Add Product</h2>

<form method="POST">
    <input type="text" name="name" placeholder="Product Name" required>
    <input type="number" name="price" placeholder="Price" required>
    <input type="number" name="quantity" placeholder="Quantity" required>
    <input type="text" name="category" placeholder="Category" required>

    <button class="btn" name="submit">Add Product</button>
</form>

<a class="back" href="index.php">← Back</a>
</div>
</body>
</html>
