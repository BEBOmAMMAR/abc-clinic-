<?php
// مثال لتحديد الصفحة الحالية لتمييز الرابط النشط
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>عيادة الأسنان | Dental Clinic</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- أيقونات -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <!-- CSS مخصص -->
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            color: #343a40;
        }

        .navbar-brand {
            font-weight: bold;
            font-size: 1.5rem;
            color: #0d6efd !important;
        }

        .navbar-nav .nav-link {
            color: #343a40 !important;
            margin-right: 0.5rem;
        }

        .navbar-nav .nav-link.active {
            font-weight: bold;
            color: #0d6efd !important;
        }

        .container {
            padding-top: 20px;
        }

        table th, table td {
            vertical-align: middle !important;
        }

        .modal-header {
            background-color: #0d6efd;
            color: #fff;
        }

        .btn-primary-custom {
            background: linear-gradient(90deg, #0d6efd, #6610f2);
            border: none;
            color: #fff;
        }

        .btn-primary-custom:hover {
            background: linear-gradient(90deg, #6610f2, #0d6efd);
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="index.php">عيادة الأسنان</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage=='index.php'?'active':'' ?>" href="index.php">الرئيسية</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage=='patients.php'?'active':'' ?>" href="patients.php">المرضى</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage=='services.php'?'active':'' ?>" href="services.php">الخدمات</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage=='appointments.php'?'active':'' ?>" href="appointments.php">المواعيد</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage=='invoices.php'?'active':'' ?>" href="invoices.php">الفواتير</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage=='users.php'?'active':'' ?>" href="users.php">المستخدمون</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-4">
