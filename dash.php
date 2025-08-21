<?php
include 'config.php';
include 'header.php';

// جلب إحصائيات سريعة
$patients_count = $conn->query("SELECT COUNT(*) as total FROM patients")->fetch_assoc()['total'];
$services_count = $conn->query("SELECT COUNT(*) as total FROM services")->fetch_assoc()['total'];
$appointments_today = $conn->query("SELECT COUNT(*) as total FROM appointments WHERE DATE(appointment_date) = CURDATE()")->fetch_assoc()['total'];
$invoices_count = $conn->query("SELECT COUNT(*) as total FROM invoices")->fetch_assoc()['total'];
?>

<div class="container mt-5">
    <h2 class="mb-4 text-center">لوحة تحكم عيادة الأسنان - ديناميكية</h2>

    <div class="row g-4">

        <!-- المرضى -->
        <div class="col-md-3">
            <div class="card text-center shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title">المرضى</h5>
                    <h2 class="mb-3"><?= $patients_count ?></h2>
                    <a href="patients.php" class="btn btn-primary">عرض / إدارة</a>
                </div>
            </div>
        </div>

        <!-- الخدمات -->
        <div class="col-md-3">
            <div class="card text-center shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title">الخدمات</h5>
                    <h2 class="mb-3"><?= $services_count ?></h2>
                    <a href="services.php" class="btn btn-primary">عرض / إدارة</a>
                </div>
            </div>
        </div>

        <!-- المواعيد اليوم -->
        <div class="col-md-3">
            <div class="card text-center shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title">مواعيد اليوم</h5>
                    <h2 class="mb-3"><?= $appointments_today ?></h2>
                    <a href="appointments.php" class="btn btn-primary">عرض / إدارة</a>
                </div>
            </div>
        </div>

        <!-- الفواتير -->
        <div class="col-md-3">
            <div class="card text-center shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title">الفواتير</h5>
                    <h2 class="mb-3"><?= $invoices_count ?></h2>
                    <a href="invoices.php" class="btn btn-primary">عرض / إدارة</a>
                </div>
            </div>
        </div>

        <!-- المستخدمون -->
        <div class="col-md-3 mt-4">
            <div class="card text-center shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title">المستخدمون</h5>
                    <a href="users.php" class="btn btn-primary mt-3">عرض / إدارة</a>
                </div>
            </div>
        </div>

    </div>

    <!-- تنبيهات ديناميكية -->
    <?php if(isset($_GET['msg'])): ?>
        <div class="alert alert-success mt-4 alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($_GET['msg']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
</div>

<?php
include 'ff.php';
?>
