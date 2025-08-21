<?php
require 'header.php';

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM patients WHERE id=$id");
$patient = $result->fetch_assoc();
?>

<h2>تفاصيل المريض</h2>
<table class="table table-bordered">
    <tr><th>الاسم</th><td><?= htmlspecialchars($patient['name']) ?></td></tr>
    <tr><th>الهاتف</th><td><?= htmlspecialchars($patient['phone']) ?></td></tr>
    <tr><th>البريد</th><td><?= htmlspecialchars($patient['email']) ?></td></tr>
    <tr><th>العنوان</th><td><?= htmlspecialchars($patient['address']) ?></td></tr>
    <tr><th>التاريخ الطبي</th><td><?= nl2br(htmlspecialchars($patient['medical_history'])) ?></td></tr>
    <tr><th>تاريخ الإضافة</th><td><?= $patient['created_at'] ?></td></tr>
</table>

<a href="patients.php" class="btn btn-secondary">عودة للمرضى</a>
<a href="patient_edit.php?id=<?= $patient['id'] ?>" class="btn btn-warning">تعديل</a>

<?php require 'footer.php'; ?>
