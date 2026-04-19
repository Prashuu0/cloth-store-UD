<?php
session_start();
include('../db.php');
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}
if (isset($_POST['add_product'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];

    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    move_uploaded_file($tmp, "../images/" . $image);

    mysqli_query($conn, "INSERT INTO products (name, price, image) VALUES ('$name', '$price', '$image')");
}
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM products WHERE id=$id");
    header("Location: products.php");
}
$products = mysqli_query($conn, "SELECT * FROM products");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Products | Admin</title>

<style>
body {
    background: #0a0a0a;
    color: white;
    font-family: 'Poppins', sans-serif;
}


.navbar {
    display: flex;
    justify-content: space-between;
    padding: 15px 30px;
    background: black;
    border-bottom: 2px solid red;
}

.navbar h2 { color: red; }

.navbar a {
    color: white;
    margin-left: 15px;
    text-decoration: none;
}

.navbar a:hover { color: red; }


.form-box {
    padding: 20px;
}

input, button {
    padding: 10px;
    margin: 10px;
    border: none;
    border-radius: 5px;
}

input {
    width: 200px;
}

button {
    background: red;
    color: white;
    cursor: pointer;
}

button:hover {
    background: darkred;
}


table {
    width: 100%;
    margin-top: 20px;
    border-collapse: collapse;
}

th, td {
    padding: 10px;
    text-align: center;
}

th {
    background: red;
}

tr:nth-child(even) {
    background: #111;
}

img {
    width: 80px;
    border-radius: 8px;
}

.delete {
    color: red;
    text-decoration: none;
}
</style>

</head>

<body>


<div class="navbar">
    <h2>Urban Drip Admin</h2>
    <div>
        <a href="dashboard.php">Dashboard</a>
        <a href="products.php">Products</a>
        <a href="users.php">Users</a>
        <a href="view_orders.php">Orders</a>
        <a href="../logout.php">Logout</a>
    </div>
</div>


<div class="form-box">
    <h2>Add Product</h2>
    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="name" placeholder="Product Name" required>
        <input type="number" name="price" placeholder="Price" required>
        <input type="file" name="image" required>
        <button type="submit" name="add_product">Add</button>
    </form>
</div>


<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Price</th>
        <th>Image</th>
        <th>Action</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($products)) { ?>
    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['name']; ?></td>
        <td>₹<?php echo $row['price']; ?></td>
        <td><img src="../images/<?php echo $row['image']; ?>"></td>
        <td>
            <a class="delete" href="products.php?delete=<?php echo $row['id']; ?>">Delete</a>
        </td>
    </tr>
    <?php } ?>
</table>

</body>
</html>