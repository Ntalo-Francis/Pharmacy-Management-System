<?php
$servername = "localhost";
$username = "root";
$password = "";

$conn = new mysqli($servername, $username, $password);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->query("CREATE DATABASE IF NOT EXISTS pharma_db");
$conn->select_db("pharma_db");

$conn->query("
CREATE TABLE IF NOT EXISTS administrator (
    admin_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL
) ENGINE=InnoDB;
");

$conn->query("
CREATE TABLE IF NOT EXISTS patient (
    patient_id INT AUTO_INCREMENT PRIMARY KEY,
    patient_name VARCHAR(100) NOT NULL,
    patient_number VARCHAR(50) NOT NULL,
    gender VARCHAR(10),
    contact VARCHAR(20),
    address VARCHAR(255)
) ENGINE=InnoDB;
");

$conn->query("
CREATE TABLE IF NOT EXISTS doctor (
    doctor_id INT AUTO_INCREMENT PRIMARY KEY,
    doctor_name VARCHAR(100) NOT NULL,
    specialization VARCHAR(100),
    contact VARCHAR(20)
) ENGINE=InnoDB;
");

$conn->query("
CREATE TABLE IF NOT EXISTS medicine (
    medicine_id INT AUTO_INCREMENT PRIMARY KEY,
    medicine_name VARCHAR(100) NOT NULL,
    type VARCHAR(50),
    price DECIMAL(10,2),
    stock_quantity INT
) ENGINE=InnoDB;
");

$conn->query("
CREATE TABLE IF NOT EXISTS prescription (
    prescription_id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT,
    doctor_id INT,
    date_issued DATE,
    FOREIGN KEY (patient_id) REFERENCES patient(patient_id) ON DELETE CASCADE,
    FOREIGN KEY (doctor_id) REFERENCES doctor(doctor_id) ON DELETE CASCADE
) ENGINE=InnoDB;
");

$conn->query("
CREATE TABLE IF NOT EXISTS prescription_detail (
    detail_id INT AUTO_INCREMENT PRIMARY KEY,
    prescription_id INT,
    medicine_id INT,
    dosage VARCHAR(100),
    quantity INT,
    FOREIGN KEY (prescription_id) REFERENCES prescription(prescription_id) ON DELETE CASCADE,
    FOREIGN KEY (medicine_id) REFERENCES medicine(medicine_id)
) ENGINE=InnoDB;
");

$conn->query("
CREATE TABLE IF NOT EXISTS invoice (
    invoice_id INT AUTO_INCREMENT PRIMARY KEY,
    prescription_id INT,
    total_amount DECIMAL(10,2),
    date_issued DATE,
    FOREIGN KEY (prescription_id) REFERENCES prescription(prescription_id) ON DELETE CASCADE
) ENGINE=InnoDB;
");

$check_admin = $conn->query("SELECT * FROM administrator WHERE username='admin'");
if ($check_admin->num_rows == 0) {
    $password = password_hash("admin123", PASSWORD_DEFAULT);
    $conn->query("INSERT INTO administrator (username, password, email) VALUES ('admin', '$password', 'admin@example.com')");
}

echo "Database and tables created successfully.";
$conn->close();
?>