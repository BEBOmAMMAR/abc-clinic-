<?php
include 'config.php'; 
include 'header.php';

// جلب الخدمات من قاعدة البيانات
$sql = "SELECT * FROM services ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<div class="container mt-4">
    <h2 class="mb-4">إدارة الخدمات</h2>

    <!-- زر إضافة خدمة -->
    <a href="service_add.php" class="btn btn-primary mb-3">➕ إضافة خدمة جديدة</a>

    <!-- جدول عرض الخدمات -->
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>القسم</th>
                <th>الخدمة</th>
                <th>السعر</th>
                <th>تاريخ الإضافة</th>
                <th>إجراءات</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($result && $result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['id']; ?></td>
                    <td><?= htmlspecialchars($row['department']); ?></td>
                    <td><?= htmlspecialchars($row['service_name']); ?></td>
                    <td><?= number_format($row['price'], 2); ?> ج.م</td>
                    <td><?= $row['created_at']; ?></td>
                    <td>
                        <a href="service_edit.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-warning">✏ تعديل</a>
                        <a href="service_delete.php?id=<?= $row['id']; ?>" 
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('هل أنت متأكد من حذف هذه الخدمة؟');">🗑 حذف</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="6" class="text-center text-muted">⚠ لا توجد خدمات مضافة بعد</td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include 'ff.php'; ?>
