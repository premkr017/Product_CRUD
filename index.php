<?php
include 'config.php';
$result = mysqli_query($conn, "SELECT * FROM products");
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Product List</title>
</head>

<body>
<div class="container">

<h1>Product List</h1>

<a class="btn" href="add.php">+ Add Product</a>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Price</th>
        <th>Qty</th>
        <th>Category</th>
        <th>Action</th>
    </tr>

    <?php while ($p = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?= $p['id'] ?></td>
        <td><?= $p['name'] ?></td>
        <td><?= $p['price'] ?></td>
        <td><?= $p['quantity'] ?></td>
        <td><?= $p['category'] ?></td>

        <td>
            <a class="edit" href="edit.php?id=<?= $p['id'] ?>">Edit</a>
            <a class="delete" href="delete.php?id=<?= $p['id'] ?>">Delete</a>
        </td>
    </tr>
    <?php } ?>

</table>

</div>
</body>
</html>
