<?php
include('db_connect.php');
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $spec = $_POST['specialization'];
    $contact = $_POST['contact'];
    $conn->query("INSERT INTO doctor (doctor_name, specialization, contact)
                  VALUES ('$name', '$spec', '$contact')");
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM doctor WHERE doctor_id=$id");
}

$result = $conn->query("SELECT * FROM doctor");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Doctors</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Add Doctor</h2>
<form method="POST">
    <input type="text" name="name" placeholder="Doctor Name" required>
    <input type="text" name="specialization" placeholder="Specialization">
    <input type="text" name="contact" placeholder="Contact">
    <button type="submit" name="add">Save</button>
</form>

<h2>Existing Doctors</h2>
<table>
<tr><th>ID</th><th>Name</th><th>Specialization</th><th>Contact</th><th>Action</th></tr>
<?php while($row = $result->fetch_assoc()): ?>
<tr>
    <td><?php echo $row['doctor_id']; ?></td>
    <td><?php echo $row['doctor_name']; ?></td>
    <td><?php echo $row['specialization']; ?></td>
    <td><?php echo $row['contact']; ?></td>
    <td><a href="?delete=<?php echo $row['doctor_id']; ?>" onclick="return confirm('Delete this record?')">Delete</a></td>
</tr>
<?php endwhile; ?>
</table>
</body>
</html>