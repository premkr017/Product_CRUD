<?php
include 'config.php';

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM products WHERE id=$id"));

if (isset($_POST['update'])) {
    $name     = $_POST['name'];
    $price    = $_POST['price'];
    $qty      = $_POST['quantity'];
    $category = $_POST['category'];

    mysqli_query($conn, 
        "UPDATE products SET 
         name='$name',
         price='$price',
         quantity='$qty',
         category='$category'
         WHERE id=$id"
    );

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Edit Product</title>
</head>

<body>
<div class="form-container">
<h2>Edit Product</h2>

<form method="POST">
    <input type="text" name="name" value="<?= $data['name'] ?>" required>
    <input type="number" name="price" value="<?= $data['price'] ?>" required>
    <input type="number" name="quantity" value="<?= $data['quantity'] ?>" required>
    <input type="text" name="category" value="<?= $data['category'] ?>" required>

    <button class="btn" name="update">Update Product</button>
</form>

<a class="back" href="index.php">← Back</a>
</div>
</body>
</html>
