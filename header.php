<?php
// استدعاء الاتصال بقاعدة البيانات
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام عيادة الأسنان</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- أيقونات Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <!-- CSS مخصص -->
    <style>
        body { padding-top: 70px; direction: rtl; text-align: right; }
        .navbar-brand { font-weight: bold; }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">عيادة الأسنان</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="patients.php">المرضى</a></li>
        <li class="nav-item"><a class="nav-link" href="services.php">الخدمات</a></li>
        <li class="nav-item"><a class="nav-link" href="appointments.php">المواعيد</a></li>
        <li class="nav-item"><a class="nav-link" href="invoices.php">الفواتير</a></li>
        <li class="nav-item"><a class="nav-link" href="users.php">المستخدمون</a></li>
      </ul>
    </div>
  </div>
</nav>
<div class="container">
