<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "clinic management system");

if (!$conn) {
    die("Connection Error: " . mysqli_connect_error());
}

// 👇 ده المهم للعربي
mysqli_set_charset($conn, "utf8mb4");

$email = trim($_POST['email']);
$password = $_POST['password'];

// تحقق من الإيميل
$sql = "SELECT * FROM users WHERE email='$email'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    $_SESSION['errors'] = "Email not found";
    header("Location: ../login.php");
    exit();
}

$user = mysqli_fetch_assoc($result);

// تحقق من الباسورد
if (!password_verify($password, $user['password'])) {
    $_SESSION['errors'] = "Wrong password";
    header("Location: ../login.php");
    exit();
}

// ✅ Login success
$_SESSION['user_id'] = $user['id'];
$_SESSION['role'] = $user['role'];

// ✅ Cookies (Remember Me)
if (isset($_POST['remember'])) {
    setcookie("user_id", $user['id'], time() + (86400 * 7), "/");
}

header("Location: ../index.php");
exit();