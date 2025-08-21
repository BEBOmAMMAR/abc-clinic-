<?php
$servername = "localhost";   // غالبًا localhost
$username   = "root";        // اسم المستخدم
$password   = "";            // الباسورد (افتراضيًا فاضي في XAMPP/WAMP)
$dbname     = "bmr";   // اسم قاعدة البيانات (غيّره حسب اللي عندك)

// إنشاء الاتصال
$conn = new mysqli($servername, $username, $password, $dbname);

// فحص الاتصال
if ($conn->connect_error) {
    die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
}

// ضبط الترميز UTF-8 عشان يقبل العربي
$conn->set_charset("utf8");
?>
