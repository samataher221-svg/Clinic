<?php
session_start();

// مسح السيشن
session_unset();
session_destroy();

// حذف الكوكيز لو موجودة
if (isset($_COOKIE['user'])) {
    setcookie("user", "", time() - 3600, "/");
}

// 🔥 هنا التعديل المهم
header("Location: ../register.php"); // بدل login.php

exit();