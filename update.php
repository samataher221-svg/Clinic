<?php
$conn = mysqli_connect("localhost", "root", "", "clinic management system");

if (!isset($_GET['id'])) {
    die("Invalid Request");
}

$id = (int) $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM patients WHERE id = $id");

if (!$result || mysqli_num_rows($result) == 0) {
    die("Patient not found");
}

$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<title>Edit Patient</title>

<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<style>

body {
    font-family: 'Poppins', sans-serif;
    overflow: hidden;
}

/* 🎬 الفيديو */
.video-bg {
    position: fixed;
    width: 100%;
    height: 100%;
    object-fit: cover;
    z-index: -2;
}

/* 🌑 overlay */
.overlay {
    position: fixed;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.6);
    z-index: -1;
}

/* 🧊 الكارت */
.card-custom {
    backdrop-filter: blur(15px);
    background: rgba(255,255,255,0.1);
    border-radius: 20px;
    color: #fff;
    box-shadow: 0 0 25px rgba(0,0,0,0.5);
}

/* 🧠 input */
.form-control {
    background: rgba(255,255,255,0.2);
    border: none;
    color: #fff;
}

.form-control::placeholder {
    color: #ddd;
}

.form-control:focus {
    background: rgba(255,255,255,0.3);
    box-shadow: none;
    color: #fff;
}

/* 🔥 زرار */
.btn-custom {
    border-radius: 30px;
    transition: 0.3s;
}

.btn-custom:hover {
    transform: scale(1.05);
}

/* 📍 سنتر */
.center-box {
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

</style>

</head>

<body>

<!-- 🎬 الفيديو -->
<video autoplay muted loop class="video-bg">
    <source src="h3.mp4" type="video/mp4">
</video>

<div class="overlay"></div>

<div class="center-box">

<div class="col-md-5">

<div class="card card-custom p-4 animate__animated animate__zoomIn">

<h3 class="text-center mb-4">
    <i class="fa fa-user-edit text-info"></i> Edit Patient
</h3>

<form action="handlers/update-patient.php" method="POST">

<input type="hidden" name="id" value="<?= $row['id']; ?>">

<div class="input-group mb-3">
<span class="input-group-text bg-primary text-white">
<i class="fa fa-user"></i>
</span>
<input type="text" name="name" class="form-control" value="<?= $row['name']; ?>">
</div>

<div class="input-group mb-3">
<span class="input-group-text bg-success text-white">
<i class="fa fa-phone"></i>
</span>
<input type="text" name="phone" class="form-control" value="<?= $row['phone']; ?>">
</div>

<div class="input-group mb-3">
<span class="input-group-text bg-warning text-white">
<i class="fa fa-birthday-cake"></i>
</span>
<input type="number" name="age" class="form-control" value="<?= $row['age']; ?>">
</div>

<div class="input-group mb-3">
<span class="input-group-text bg-danger text-white">
<i class="fa fa-stethoscope"></i>
</span>
<textarea name="diagnosis" class="form-control"><?= $row['diagnosis']; ?></textarea>
</div>

<button class="btn btn-info btn-block btn-custom">
    <i class="fa fa-save"></i> Update
</button>

<a href="index.php" class="btn btn-light btn-block btn-custom mt-2">
    <i class="fa fa-arrow-left"></i> Back
</a>

</form>

</div>

</div>

</div>

</body>
</html>