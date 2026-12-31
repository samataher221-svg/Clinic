<?php
session_start();

// الاتصال بالداتا بيز
$conn = mysqli_connect("localhost", "root", "", "clinic management system");

if (!$conn) {
    die("Connection Error: " . mysqli_connect_error());
}

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    die("Access Denied ❌");
}

// التأكد إن id موجود
if (!isset($_GET['id'])) {
    die("Invalid Request");
}

$id = (int) $_GET['id'];

// تنفيذ الحذف
$sql = "DELETE FROM patients WHERE id = $id";

if (mysqli_query($conn, $sql)) {
    $_SESSION['success'] = "Patient Deleted Successfully";
} else {
    $_SESSION['errors'] = "Error: " . mysqli_error($conn);
}

// رجوع للصفحة الرئيسية
header("Location: ../index.php");
exit();
