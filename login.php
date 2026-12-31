<?php session_start(); ?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<title>Login</title>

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
    right: 0;
    bottom: 0;
    min-width: 100%;
    min-height: 100%;
    z-index: -2;
    object-fit: cover;
}

/* Overlay */
.overlay {
    position: fixed;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5);
    z-index: -1;
}

/* Centering */
.center-box {
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

/* Card */
.login-card {
    width: 350px;
    padding: 30px;
    border-radius: 15px;
    backdrop-filter: blur(12px);
    background: rgba(255,255,255,0.1);
    color: white;
    box-shadow: 0 0 30px rgba(0,0,0,0.4);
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

/* Checkbox */
.form-check-label {
    color: #ddd;
}

/* Button */
.btn-success {
    background: #00c6ff;
    border: none;
}

.btn-success:hover {
    background: #0072ff;
}

/* Links */
a {
    color: #fff;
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
    <source src="login.mp4" type="video/mp4">
</video>

<div class="overlay"></div>

<div class="center-box">

<div class="login-card animate__animated animate__zoomIn">

<!-- 🔥 Logo -->
<div class="text-center mb-4">
    <i class="fa fa-hospital fa-3x text-info"></i>
    <h5 class="mt-2">Clinic System</h5>
</div>

<!-- 🔴 Errors -->
<?php if (isset($_SESSION['errors'])) : ?>
    <div class="alert alert-danger text-center animate__animated animate__shakeX">
        <?= $_SESSION['errors']; ?>
    </div>
    <?php unset($_SESSION['errors']); ?>
<?php endif; ?>

<!-- 🟢 Success -->
<?php if (isset($_SESSION['success'])) : ?>
    <div class="alert alert-success text-center animate__animated animate__fadeIn">
        <?= $_SESSION['success']; ?>
    </div>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>

<form action="handlers/login.php" method="POST">

<div class="form-group">
    <input type="email" name="email" class="form-control" placeholder="Email" required>
</div>

<div class="form-group">
    <input type="password" name="password" class="form-control" placeholder="Password" required>
</div>

<!-- ✅ Remember Me -->
<div class="form-check mt-2">
    <input type="checkbox" name="remember" class="form-check-input" id="remember">
    <label class="form-check-label" for="remember">Remember Me</label>
</div>

<button class="btn btn-success btn-block mt-3">
    <i class="fa fa-sign-in-alt"></i> Login
</button>

</form>

<a href="register.php" class="d-block text-center mt-3">
    Create new account
</a>

</div>

</div>

<!-- 👑 Signature -->
<div class="signature">
    Eng : Sameh Sobhi Ebrahem
</div>

</body>
</html>