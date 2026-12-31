<?php session_start(); ?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<title>Register</title>

<!-- Bootstrap -->
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">

<!-- FontAwesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

<!-- Animation -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<!-- Font -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Poppins', sans-serif;
    height: 100vh;
    overflow: hidden;
}

/* 🎬 Background Video */
.video-bg {
    position: fixed;
    width: 100%;
    height: 100%;
    object-fit: cover;
    z-index: -2;
}

/* Overlay */
.overlay {
    position: fixed;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.6);
    z-index: -1;
}

/* Center */
.center-box {
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

/* Card */
.register-card {
    width: 380px;
    padding: 35px;
    border-radius: 20px;
    backdrop-filter: blur(15px);
    background: rgba(255,255,255,0.1);
    box-shadow: 0 0 40px rgba(0,0,0,0.5);
    color: white;
    animation: glow 3s infinite alternate;
}

/* Glow effect */
@keyframes glow {
    from { box-shadow: 0 0 20px #00c6ff; }
    to { box-shadow: 0 0 40px #0072ff; }
}

/* Inputs */
.form-control {
    background: rgba(255,255,255,0.2);
    border: none;
    color: white;
}

.form-control::placeholder {
    color: #ddd;
}

/* Input group icon */
.input-group-text {
    background: rgba(0,0,0,0.3);
    border: none;
    color: #fff;
}

/* Button */
.btn-primary {
    background: linear-gradient(45deg, #00c6ff, #0072ff);
    border: none;
    transition: 0.3s;
}

.btn-primary:hover {
    transform: scale(1.05);
}

/* Links */
a {
    color: #fff;
}

/* Logo */
.logo i {
    font-size: 50px;
    color: #00c6ff;
}

/* Signature */
.signature {
    position: fixed;
    bottom: 10px;
    left: 15px;
    color: #ccc;
    font-size: 12px;
    opacity: 0.7;
}

</style>

</head>

<body>

<!-- 🎬 Video -->
<video autoplay muted loop class="video-bg">
    <source src="h2.mp4" type="video/mp4">
</video>

<div class="overlay"></div>

<div class="center-box">

<div class="register-card animate__animated animate__fadeInDown">

<!-- Logo -->
<div class="text-center logo mb-4">
    <i class="fa fa-user-plus"></i>
    <h5 class="mt-2">Create Account</h5>
</div>

<!-- Errors -->
<?php if (isset($_SESSION['errors'])) : ?>
<div class="alert alert-danger text-center animate__animated animate__shakeX">
<?= $_SESSION['errors']; ?>
</div>
<?php unset($_SESSION['errors']); endif; ?>

<!-- Success -->
<?php if (isset($_SESSION['success'])) : ?>
<div class="alert alert-success text-center animate__animated animate__fadeIn">
<?= $_SESSION['success']; ?>
</div>
<?php unset($_SESSION['success']); endif; ?>

<form action="handlers/register.php" method="POST">

<div class="input-group mb-3">
<span class="input-group-text"><i class="fa fa-user"></i></span>
<input type="text" name="name" class="form-control" placeholder="Full Name" required>
</div>

<div class="input-group mb-3">
<span class="input-group-text"><i class="fa fa-envelope"></i></span>
<input type="email" name="email" class="form-control" placeholder="Email" required>
</div>

<div class="input-group mb-3">
<span class="input-group-text"><i class="fa fa-lock"></i></span>
<input type="password" name="password" class="form-control" placeholder="Password" required>
</div>

<button class="btn btn-primary btn-block mt-3">
<i class="fa fa-user-plus"></i> Register
</button>

</form>

<a href="login.php" class="d-block text-center mt-3">
Already have an account? Login
</a>

</div>

</div>

<!-- Signature -->
<div class="signature">
    Eng : Sameh Sobhi Ebrahem
</div>

</body>
</html>