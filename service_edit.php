<?php
include 'config.php';
include 'header.php';

$msg = "";

// جلب بيانات الخدمة
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $sql = "SELECT * FROM services WHERE id=$id";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $service = $result->fetch_assoc();
    } else {
        echo "<div class='alert alert-danger'>❌ الخدمة غير موجودة</div>";
        include '../footer.php';
        exit;
    }
}

// حفظ التعديل
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $department   = $_POST['department'];
    $service_name = $_POST['service_name'];
    $price        = $_POST['price'];

    $update = "UPDATE services 
               SET department='$department', service_name='$service_name', price='$price' 
               WHERE id=$id";

    if ($conn->query($update) === TRUE) {
        $msg = '<div class="alert alert-success">✅ تم تحديث الخدمة بنجاح</div>';
        // تحديث البيانات بعد التعديل
        $service['department']   = $department;
        $service['service_name'] = $service_name;
        $service['price']        = $price;
    } else {
        $msg = '<div class="alert alert-danger">❌ خطأ: ' . $conn->error . '</div>';
    }
}
?>

<div class="container mt-4">
    <h2 class="mb-4">✏ تعديل خدمة</h2>

    <?= $msg; ?>

    <form method="post" class="card p-4 shadow-sm">
        <div class="mb-3">
            <label class="form-label">القسم</label>
            <input type="text" name="department" class="form-control" value="<?= $service['department']; ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">اسم الخدمة</label>
            <input type="text" name="service_name" class="form-control" value="<?= $service['service_name']; ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">السعر</label>
            <input type="number" step="0.01" name="price" class="form-control" value="<?= $service['price']; ?>" required>
        </div>

        <button type="submit" class="btn btn-primary">💾 حفظ التغييرات</button>
        <a href="services.php" class="btn btn-secondary">↩ رجوع</a>
    </form>
</div>

<?php include 'footer.php'; ?>
