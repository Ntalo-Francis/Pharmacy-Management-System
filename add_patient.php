<?php
include('db_connect.php');
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $number = $_POST['number'];
    $gender = $_POST['gender'];
    $contact = $_POST['contact'];
    $address = $_POST['address'];

    $conn->query("INSERT INTO patient (patient_name, patient_number, gender, contact, address)
                  VALUES ('$name', '$number', '$gender', '$contact', '$address')");
}

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $number = $_POST['number'];
    $gender = $_POST['gender'];
    $contact = $_POST['contact'];
    $address = $_POST['address'];

    $conn->query("UPDATE patient SET patient_name='$name', patient_number='$number',
                  gender='$gender', contact='$contact', address='$address' WHERE patient_id=$id");
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM patient WHERE patient_id=$id");
}

$result = $conn->query("SELECT * FROM patient");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Patients</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Add Patient</h2>
<form method="POST">
    <input type="text" name="name" placeholder="Full Name" required>
    <input type="text" name="number" placeholder="Patient Number" required>
    <input type="text" name="gender" placeholder="Gender">
    <input type="text" name="contact" placeholder="Contact">
    <input type="text" name="address" placeholder="Address">
    <button type="submit" name="add">Save</button>
</form>

<h2>Existing Patients</h2>
<table>
<tr><th>ID</th><th>Name</th><th>Number</th><th>Gender</th><th>Contact</th><th>Address</th><th>Action</th></tr>
<?php while($row = $result->fetch_assoc()): ?>
<tr>
    <td><?php echo $row['patient_id']; ?></td>
    <td><?php echo $row['patient_name']; ?></td>
    <td><?php echo $row['patient_number']; ?></td>
    <td><?php echo $row['gender']; ?></td>
    <td><?php echo $row['contact']; ?></td>
    <td><?php echo $row['address']; ?></td>
    <td>
        <a href="?delete=<?php echo $row['patient_id']; ?>" onclick="return confirm('Delete this record?')">Delete</a>
    </td>
</tr>
<?php endwhile; ?>
</table>
</body>
</html>