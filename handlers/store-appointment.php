<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "clinic management system");

if (!$conn) {
    die("Connection Error: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");

$patient_id = $_POST['patient_id'];
$date = $_POST['appointment_date'];
$notes = $_POST['notes'];

$sql = "INSERT INTO appointments (patient_id, appointment_date, notes)
        VALUES ('$patient_id', '$date', '$notes')";

if (mysqli_query($conn, $sql)) {
    $_SESSION['success'] = "Appointment Added";
} else {
    $_SESSION['errors'] = mysqli_error($conn);
}

header("Location: ../index.php");
exit();