<?php
include('db_connect.php');
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    if ($id > 0) {
        $conn->query("DELETE FROM prescription WHERE prescription_id = $id");
    }
}

$sql = "SELECT p.prescription_id, p.date_issued, pt.patient_name, pt.patient_number, d.doctor_name, i.total_amount
        FROM prescription p
        JOIN patient pt ON p.patient_id = pt.patient_id
        LEFT JOIN doctor d ON p.doctor_id = d.doctor_id
        LEFT JOIN invoice i ON p.prescription_id = i.prescription_id
        ORDER BY p.date_issued DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Prescriptions</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="topbar">
    <a href="add_patient.php">Manage Patients</a> |
    <a href="create_prescription.php">Create Prescription</a> |
    <a href="add_doctor.php">Manage Doctors</a> |
    <a href="add_medicine.php">Manage Medicines</a> |
    <a href="logout.php">Logout</a>
</div>

<div class="container">
    <h2>Prescriptions</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Date</th>
                <th>Patient</th>
                <th>Doctor</th>
                <th>Total</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['prescription_id']; ?></td>
                <td><?php echo $row['date_issued']; ?></td>
                <td><?php echo htmlspecialchars($row['patient_name'] . " (" . $row['patient_number'] . ")"); ?></td>
                <td><?php echo htmlspecialchars($row['doctor_name'] ?? 'N/A'); ?></td>
                <td><?php echo isset($row['total_amount']) ? number_format($row['total_amount'], 2) : '0.00'; ?></td>
                <td>
                    <a href="invoice.php?id=<?php echo $row['prescription_id']; ?>">View Invoice</a> |
                    <a href="create_prescription.php?edit=<?php echo $row['prescription_id']; ?>">Edit</a> |
                    <a href="?delete=<?php echo $row['prescription_id']; ?>" onclick="return confirm('Delete this prescription and related records?')">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>