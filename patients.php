<?php
require 'header.php';

// جلب كل المرضى
$result = $conn->query("SELECT * FROM patients ORDER BY created_at DESC");
?>

<div class="d-flex justify-content-between mb-3">
    <h2>المرضى</h2>
    <a href="patient_add.php" class="btn btn-success">➕ إضافة مريض جديد</a>
</div>

<table class="table table-bordered table-striped">
    <thead class="table-primary">
        <tr>
            <th>#</th>
            <th>الاسم</th>
            <th>الهاتف</th>
            <th>البريد</th>
            <th>العنوان</th>
            <th>تاريخ الإضافة</th>
            <th>الإجراءات</th>
        </tr>
    </thead>
    <tbody>
    <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['phone']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= htmlspecialchars($row['address']) ?></td>
            <td><?= $row['created_at'] ?></td>
            <td>
                <a href="patient_view.php?id=<?= $row['id'] ?>" class="btn btn-info btn-sm">عرض</a>
                <a href="patient_edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">تعديل</a>
                <a href="patient_delete.php?id=<?= $row['id'] ?>" onclick="return confirmDelete()" class="btn btn-danger btn-sm">حذف</a>
            </td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>

<?php require 'ff.php'; ?>
