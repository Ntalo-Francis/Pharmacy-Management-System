<?php
include('db_connect.php');
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

if (isset($_POST['create'])) {
    $patient = $_POST['patient_id'];
    $doctor = $_POST['doctor_id'];
    $date = date('Y-m-d');
    $conn->query("INSERT INTO prescription (patient_id, doctor_id, date_issued)
                  VALUES ('$patient', '$doctor', '$date')");
    $prescription_id = $conn->insert_id;

    $total = 0;
    foreach ($_POST['medicine_id'] as $key => $med_id) {
        $dosage = $_POST['dosage'][$key];
        $qty = $_POST['quantity'][$key];

        $med = $conn->query("SELECT price, stock_quantity FROM medicine WHERE medicine_id=$med_id")->fetch_assoc();
        $price = $med['price'];
        $total += ($price * $qty);
        $new_stock = $med['stock_quantity'] - $qty;

        $conn->query("INSERT INTO prescription_detail (prescription_id, medicine_id, dosage, quantity)
                      VALUES ('$prescription_id', '$med_id', '$dosage', '$qty')");
        $conn->query("UPDATE medicine SET stock_quantity=$new_stock WHERE medicine_id=$med_id");
    }

    $conn->query("INSERT INTO invoice (prescription_id, total_amount, date_issued)
                  VALUES ('$prescription_id', '$total', '$date')");
}

$patients = $conn->query("SELECT * FROM patient");
$doctors = $conn->query("SELECT * FROM doctor");
$medicines = $conn->query("SELECT * FROM medicine");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Create Prescription</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Create Prescription</h2>
<form method="POST">
    <label>Patient</label>
    <select name="patient_id" required>
        <option value="">Select Patient</option>
        <?php while($p = $patients->fetch_assoc()): ?>
            <option value="<?php echo $p['patient_id']; ?>"><?php echo $p['patient_name']; ?></option>
        <?php endwhile; ?>
    </select>

    <label>Doctor</label>
    <select name="doctor_id" required>
        <option value="">Select Doctor</option>
        <?php while($d = $doctors->fetch_assoc()): ?>
            <option value="<?php echo $d['doctor_id']; ?>"><?php echo $d['doctor_name']; ?></option>
        <?php endwhile; ?>
    </select>

    <div id="medicine-section">
        <div>
            <select name="medicine_id[]" required>
                <option value="">Select Medicine</option>
                <?php
                $medicines->data_seek(0);
                while($m = $medicines->fetch_assoc()): ?>
                    <option value="<?php echo $m['medicine_id']; ?>"><?php echo $m['medicine_name']; ?></option>
                <?php endwhile; ?>
            </select>
            <input type="text" name="dosage[]" placeholder="Dosage" required>
            <input type="number" name="quantity[]" placeholder="Quantity" required>
        </div>
    </div>
    <button type="submit" name="create">Save Prescription</button>
</form>
</body>
</html>