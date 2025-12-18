<?php
include('db_connect.php');
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $type = $_POST['type'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $conn->query("INSERT INTO medicine (medicine_name, type, price, stock_quantity)
                  VALUES ('$name', '$type', '$price', '$stock')");
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM medicine WHERE medicine_id=$id");
}

$result = $conn->query("SELECT * FROM medicine");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Medicines</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Add Medicine</h2>
<form method="POST">
    <input type="text" name="name" placeholder="Medicine Name" required>
    <input type="text" name="type" placeholder="Type">
    <input type="number" step="0.01" name="price" placeholder="Price">
    <input type="number" name="stock" placeholder="Stock Quantity">
    <button type="submit" name="add">Save</button>
</form>

<h2>Existing Medicines</h2>
<table>
<tr><th>ID</th><th>Name</th><th>Type</th><th>Price</th><th>Stock</th><th>Action</th></tr>
<?php while($row = $result->fetch_assoc()): ?>
<tr>
    <td><?php echo $row['medicine_id']; ?></td>
    <td><?php echo $row['medicine_name']; ?></td>
    <td><?php echo $row['type']; ?></td>
    <td><?php echo $row['price']; ?></td>
    <td><?php echo $row['stock_quantity']; ?></td>
    <td><a href="?delete=<?php echo $row['medicine_id']; ?>" onclick="return confirm('Delete this record?')">Delete</a></td>
</tr>
<?php endwhile; ?>
</table>
</body>
</html>