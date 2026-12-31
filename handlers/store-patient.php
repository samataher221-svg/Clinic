<?php
session_start();

// ================== DB ==================
$conn = mysqli_connect("localhost", "root", "", "clinic management system");

if (!$conn) {
    die("Connection Error: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");

// ================== DATA ==================
$name      = $_POST['name'] ?? '';
$phone     = $_POST['phone'] ?? '';
$age       = isset($_POST['age']) ? (int)$_POST['age'] : 0;
$diagnosis = $_POST['diagnosis'] ?? '';

// ================== UPLOAD DIR ==================
$upload_dir = "../uploads/";

if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

// ================== IMAGE ==================
$image_path = NULL;

if (!empty($_FILES['image']['name']) && is_uploaded_file($_FILES['image']['tmp_name'])) {
    $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
    $image_new_name = time() . "_" . uniqid() . "." . $ext;

    $image_path = "uploads/" . $image_new_name;

    move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $image_new_name);
}

// ================== FILE ==================
$file_path = NULL;

if (!empty($_FILES['file']['name']) && is_uploaded_file($_FILES['file']['tmp_name'])) {
    $ext = pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
    $file_new_name = time() . "_" . uniqid() . "." . $ext;

    $file_path = "uploads/" . $file_new_name;

    move_uploaded_file($_FILES['file']['tmp_name'], $upload_dir . $file_new_name);
}

// ================== INSERT (🔥 آمن تمامًا) ==================
$stmt = mysqli_prepare($conn, "
    INSERT INTO patients (name, phone, age, diagnosis, image, `file`)
    VALUES (?, ?, ?, ?, ?, ?)
");

if (!$stmt) {
    die("PREPARE ERROR: " . mysqli_error($conn));
}

mysqli_stmt_bind_param(
    $stmt,
    "ssisss",
    $name,
    $phone,
    $age,
    $diagnosis,
    $image_path,
    $file_path
);

if (!mysqli_stmt_execute($stmt)) {
    die("EXECUTE ERROR: " . mysqli_stmt_error($stmt));
}

// ================== SUCCESS ==================
$_SESSION['success'] = "Patient Added Successfully";

// ================== CLOSE ==================
mysqli_stmt_close($stmt);
mysqli_close($conn);

// ================== REDIRECT ==================
header("Location: ../index.php");
exit();