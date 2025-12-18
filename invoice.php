<?php
include('db_connect.php');
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    die("Invalid prescription id.");
}

$stmt = $conn->query("SELECT p.prescription_id, p.date_issued AS presc_date, p.notes, pt.patient_name, pt.patient_number, d.doctor_name, i.total_amount, i.date_issued AS invoice_date
                      FROM prescription p
                      JOIN patient pt ON p.patient_id = pt.patient_id
                      LEFT JOIN doctor d ON p.doctor_id = d.doctor_id
                      LEFT JOIN invoice i ON p.prescription_id = i.prescription_id
                      WHERE p.prescription_id = $id");
$head = $stmt->fetch_assoc();

$details = $conn->query("SELECT pd.*, m.medicine_name, m.price
                         FROM prescription_detail pd
                         JOIN medicine m ON pd.medicine_id = m.medicine_id
                         WHERE pd.prescription_id = $id");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Invoice</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Invoice - Prescription #<?php echo htmlspecialchars($head['prescription_id']); ?></h2>

    <p><strong>Patient:</strong> <?php echo htmlspecialchars($head['patient_name'] . " (" . $head['patient_number'] . ")"); ?></p>
    <p><strong>Doctor:</strong> <?php echo htmlspecialchars($head['doctor_name'] ?? 'N/A'); ?></p>
    <p><strong>Prescription Date:</strong> <?php echo $head['presc_date']; ?></p>
    <p><strong>Invoice Date:</strong> <?php echo $head['invoice_date'] ?? 'N/A'; ?></p>
    <p><strong>Notes:</strong> <?php echo nl2br(htmlspecialchars($head['notes'])); ?></p>

    <table>
        <thead>
            <tr><th>#</th><th>Medicine</th><th>Dosage</th><th>Qty</th><th>Unit Price</th><th>Line Total</th></tr>
        </thead>
        <tbody>
        <?php
        $i = 1;
        $grand = 0;
        while ($r = $details->fetch_assoc()):
            $line = $r['quantity'] * $r['price'];
            $grand += $line;
        ?>
            <tr>
                <td><?php echo $i++; ?></td>
                <td><?php echo htmlspecialchars($r['medicine_name']); ?></td>
                <td><?php echo htmlspecialchars($r['dosage']); ?></td>
                <td><?php echo $r['quantity']; ?></td>
                <td><?php echo number_format($r['price'], 2); ?></td>
                <td><?php echo number_format($line, 2); ?></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
        <tfoot>
            <tr><td colspan="5" style="text-align:right"><strong>Total</strong></td><td><?php echo number_format($grand, 2); ?></td></tr>
        </tfoot>
    </table>

    <p><a href="view_prescriptions.php">Back to list</a></p>
</div>
</body>
</html>