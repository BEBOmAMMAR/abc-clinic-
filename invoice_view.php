<?php
include 'config.php';
include 'header.php';

if (!isset($_GET['id'])) {
    echo "<div class='alert alert-danger'>رقم الفاتورة غير موجود.</div>";
    include 'footer.php';
    exit;
}

$invoice_id = intval($_GET['id']);

// استعلام تفاصيل الفاتورة
$sql = "SELECT i.*, p.name AS patient_name, p.phone, p.email
        FROM invoices i
        JOIN patients p ON i.patient_id = p.id
        WHERE i.id = $invoice_id";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    echo "<div class='alert alert-danger'>لم يتم العثور على الفاتورة.</div>";
    include 'footer.php';
    exit;
}

$invoice = $result->fetch_assoc();

// استعلام الخدمات المرتبطة بالفاتورة
$sql_items = "SELECT ii.price, s.service_name, s.department
              FROM invoice_items ii
              JOIN services s ON ii.service_id = s.id
              WHERE ii.invoice_id = $invoice_id";
$items = $conn->query($sql_items);
?>

<div class="container mt-4">
    <h3 class="mb-4">📄 تفاصيل الفاتورة رقم #<?= $invoice['id'] ?></h3>

    <!-- بيانات الفاتورة -->
    <div class="card mb-4">
        <div class="card-body">
            <p><strong>اسم المريض:</strong> <?= $invoice['patient_name'] ?></p>
            <p><strong>الهاتف:</strong> <?= $invoice['phone'] ?></p>
            <p><strong>البريد:</strong> <?= $invoice['email'] ?></p>
            <p><strong>الإجمالي:</strong> <?= number_format($invoice['total'], 2) ?> ج.م</p>
            <p><strong>المدفوع:</strong> <?= number_format($invoice['paid'], 2) ?> ج.م</p>
            <p><strong>المتبقي:</strong> <?= number_format($invoice['total'] - $invoice['paid'], 2) ?> ج.م</p>
            <p><strong>الحالة:</strong> 
                <?php if ($invoice['status'] == 'paid'): ?>
                    <span class="badge bg-success">مدفوعة</span>
                <?php elseif ($invoice['status'] == 'partial'): ?>
                    <span class="badge bg-warning">مدفوعة جزئياً</span>
                <?php else: ?>
                    <span class="badge bg-danger">غير مدفوعة</span>
                <?php endif; ?>
            </p>
            <p><strong>تاريخ الإنشاء:</strong> <?= $invoice['created_at'] ?></p>
        </div>
    </div>

    <!-- جدول الخدمات -->
    <h5>🦷 الخدمات المرتبطة:</h5>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>الخدمة</th>
                <th>القسم</th>
                <th>السعر</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($items->num_rows > 0): ?>
                <?php while ($row = $items->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['service_name'] ?></td>
                        <td><?= $row['department'] ?></td>
                        <td><?= number_format($row['price'], 2) ?> ج.م</td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="3" class="text-center">لا توجد خدمات مرتبطة.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <a href="invoices.php" class="btn btn-secondary mt-3">🔙 رجوع للفواتير</a>
</div>

<?php include 'footer.php'; ?>
