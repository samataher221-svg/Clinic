<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "clinic management system");

if (!$conn) {
    die("Connection Error: " . mysqli_connect_error());
}

// 👇 ده المهم للعربي
mysqli_set_charset($conn, "utf8mb4");

$name = $_POST['name'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

// تحقق إن الإيميل مش موجود
$check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

if (mysqli_num_rows($check) > 0) {
    $_SESSION['errors'] = "Email already exists";
    header("Location: ../register.php");
    exit();
}

$sql = "INSERT INTO users (name, email, password) 
        VALUES ('$name', '$email', '$password')";

mysqli_query($conn, $sql);

$_SESSION['success'] = "Account created successfully";

header("Location: ../login.php");
exit();