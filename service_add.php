<?php
include 'config.php';
include 'header.php';

$msg = "";

// معالجة الإرسال
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $department   = $_POST['department'];
    $service_name = $_POST['service_name'];
    $price        = $_POST['price'];

    $sql = "INSERT INTO services (department, service_name, price) 
            VALUES ('$department', '$service_name', '$price')";
    
    if ($conn->query($sql) === TRUE) {
        $msg = '<div class="alert alert-success">✅ تم إضافة الخدمة بنجاح</div>';
    } else {
        $msg = '<div class="alert alert-danger">❌ خطأ: ' . $conn->error . '</div>';
    }
}
?>

<div class="container mt-4">
    <h2 class="mb-4">➕ إضافة خدمة جديدة</h2>

    <?= $msg; ?>

    <form method="post" class="card p-4 shadow-sm">
        <div class="mb-3">
            <label class="form-label">القسم</label>
            <input type="text" name="department" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">اسم الخدمة</label>
            <input type="text" name="service_name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">السعر</label>
            <input type="number" step="0.01" name="price" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-success">💾 حفظ</button>
        <a href="services.php" class="btn btn-secondary">↩ رجوع</a>
    </form>
</div>

<?php include 'ff.php'; ?>
