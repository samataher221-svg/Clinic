<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "clinic management system");

if (!$conn) {
    die("Connection Error: " . mysqli_connect_error());
}

// 👇 ده المهم للعربي
mysqli_set_charset($conn, "utf8mb4");

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    die("Access Denied ❌");
}

$id = (int) $_POST['id'];

$name = $_POST['name'];
$phone = $_POST['phone'];
$age = $_POST['age'];
$diagnosis = $_POST['diagnosis'];

$sql = "UPDATE patients 
        SET name='$name', phone='$phone', age='$age', diagnosis='$diagnosis' 
        WHERE id=$id";

mysqli_query($conn, $sql);

$_SESSION['success'] = "Patient Updated";

header("Location: ../index.php");
exit();
