<?php
include 'config.php'; // إعداد الاتصال بقاعدة البيانات
include 'header.php';
?>

<div class="container mt-5">
    <h2 class="mb-4 text-center">لوحة تحكم عيادة الأسنان</h2>
    <div class="row g-4">

        <!-- المرضى -->
        <div class="col-md-5">
            <div class="card text-center shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title">المرضى</h5>
                    <p class="card-text">إدارة بيانات المرضى بالكامل.</p>
                    <a href="patients.php" class="btn btn-primary">ادخل</a>
                </div>
            </div>
        </div>

        <!-- الخدمات -->
        <div class="col-md-4">
            <div class="card text-center shadow-sm h-200">
                <div class="card-body">
                    <h5 class="card-title">الخدمات</h5>
                    <p class="card-text">إدارة خدمات العيادة والأسعار.</p>
                    <a href="services.php" class="btn btn-primary">ادخل</a>
                </div>
            </div>
        </div>

        <!-- المواعيد -->
        <div class="col-md-3">
            <div class="card text-center shadow-sm h-150">
                <div class="card-body">
                    <h5 class="card-title">المواعيد</h5>
                    <p class="card-text">عرض وإضافة وتعديل المواعيد بسهولة.</p>
                    <a href="appointments.php" class="btn btn-primary">ادخل</a>
                </div>
            </div>
        </div>

        <!-- الفواتير -->
        <div class="col-md-5">
            <div class="card text-center shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title">الفواتير</h5>
                    <p class="card-text">إدارة الفواتير والمدفوعات.</p>
                    <a href="invoices.php" class="btn btn-primary">ادخل</a>
                </div>
            </div>
        </div>

        <!-- المستخدمون -->
        <div class="col-md-5">
            <div class="card text-center shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title">المستخدمون</h5>
                    <p class="card-text">إدارة صلاحيات المستخدمين وحساباتهم.</p>
                    <a href="users.php" class="btn btn-primary">ادخل</a>
                </div>
            </div>
        </div>

    </div>
</div>

<?php
include 'footer.php';
?>
