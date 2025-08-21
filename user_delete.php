<?php
require 'config.php';

$id = $_GET['id'] ?? 0;

if ($id > 0) {
    // تجهيز وحذف المستخدم
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        // رجوع للصفحة الرئيسية للمستخدمين
        header("Location: users.php?msg=deleted");
        exit;
    } else {
        die("❌ خطأ: " . $conn->error);
    }
} else {
    die("❌ المستخدم غير موجود");
}
