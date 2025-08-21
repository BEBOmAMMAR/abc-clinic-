<?php
$host = "localhost";
$user = "root";  // أو اسم المستخدم الخاص بك
$pass = "";      // كلمة المرور الخاصة بك
$dbname = "BMR";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// تعيين الترميز UTF-8 لدعم العربية
$conn->set_charset("utf8mb4");
?>
