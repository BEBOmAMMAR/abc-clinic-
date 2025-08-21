<?php
include 'config.php';
include 'header.php';

// استعلام الفواتير + بيانات المريض
$sql = "SELECT i.id, i.total, i.paid, i.status, i.created_at, 
               p.name AS patient_name
        FROM invoices i
        JOIN patients p ON i.patient_id = p.id
        ORDER BY i.created_at DESC";
$result = $conn->query($sql);
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>🧾 قائمة الفواتير</h4>
        <a href="invoice_add.php" class="btn btn-success">➕ إضافة فاتورة</a>
    </div>

    <?php if (isset($_GET['msg']) && $_GET['msg'] == 'deleted'): ?>
        <div class="alert alert-success">✅ تم حذف الفاتورة بنجاح.</div>
    <?php elseif (isset($_GET['msg']) && $_GET['msg'] == 'error'): ?>
        <div class="alert alert-danger">❌ حدث خطأ أثناء الحذف.</div>
    <?php endif; ?>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>👤 المريض</th>
                <th>💰 الإجمالي</th>
                <th>💵 المدفوع</th>
                <th>📊 الحالة</th>
                <th>📅 التاريخ</th>
                <th>⚙️ الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= htmlspecialchars($row['patient_name']) ?></td>
                        <td><?= number_format($row['total'], 2) ?></td>
                        <td><?= number_format($row['paid'], 2) ?></td>
                        <td>
                            <?php if ($row['status'] == 'paid'): ?>
                                <span class="badge bg-success">مدفوعة</span>
                            <?php elseif ($row['status'] == 'partial'): ?>
                                <span class="badge bg-warning text-dark">مدفوعة جزئياً</span>
                            <?php else: ?>
                                <span class="badge bg-danger">غير مدفوعة</span>
                            <?php endif; ?>
                        </td>
                        <td><?= date("Y-m-d H:i", strtotime($row['created_at'])) ?></td>
                        <td>
                            <a href="invoice_view.php?id=<?= $row['id'] ?>" class="btn btn-info btn-sm">👁 عرض</a>
                            <a href="invoice_edit.php?id=<?= $row['id'] ?>" class="btn btn-primary btn-sm">✏ تعديل</a>
                            <a href="invoice_delete.php?id=<?= $row['id'] ?>" 
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('هل أنت متأكد من حذف هذه الفاتورة؟')">🗑 حذف</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="7" class="text-center">⚠ لا توجد فواتير.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include 'ff.php'; ?>
