<?php
include 'config.php';

if (!isset($_GET['id'])) {
    die("خطأ: رقم الفاتورة غير موجود");
}
$invoice_id = intval($_GET['id']);

// جلب بيانات الفاتورة
$sql = "SELECT i.*, p.name AS patient_name, p.phone, p.email
        FROM invoices i
        JOIN patients p ON i.patient_id = p.id
        WHERE i.id = $invoice_id";
$invoice = $conn->query($sql)->fetch_assoc();

// جلب الخدمات
$sql_items = "SELECT ii.price, s.service_name, s.department
              FROM invoice_items ii
              JOIN services s ON ii.service_id = s.id
              WHERE ii.invoice_id = $invoice_id";
$items = $conn->query($sql_items);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>طباعة فاتورة #<?= $invoice_id ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { padding: 20px; }
    .invoice-box { border: 1px solid #ccc; padding: 20px; border-radius: 8px; }
  </style>
</head>
<body onload="window.print()">
  <div class="invoice-box">
    <h3 class="mb-3">عيادة الأسنان</h3>
    <h5>فاتورة رقم #<?= $invoice['id'] ?></h5>
    <p><strong>المريض:</strong> <?= $invoice['patient_name'] ?> </p>
    <p><strong>الهاتف:</strong> <?= $invoice['phone'] ?> </p>
    <p><strong>البريد:</strong> <?= $invoice['email'] ?> </p>
    <hr>
    <table class="table table-bordered">
      <thead>
        <tr>
          <th>الخدمة</th>
          <th>القسم</th>
          <th>السعر</th>
        </tr>
      </thead>
      <tbody>
        <?php while($row = $items->fetch_assoc()): ?>
          <tr>
            <td><?= $row['service_name'] ?></td>
            <td><?= $row['department'] ?></td>
            <td><?= number_format($row['price'], 2) ?> ج.م</td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
    <p><strong>الإجمالي:</strong> <?= number_format($invoice['total'], 2) ?> ج.م</p>
    <p><strong>المدفوع:</strong> <?= number_format($invoice['paid'], 2) ?> ج.م</p>
    <p><strong>المتبقي:</strong> <?= number_format($invoice['total'] - $invoice['paid'], 2) ?> ج.م</p>
    <p><strong>الحالة:</strong> <?= $invoice['status'] ?></p>
    <p><strong>تاريخ الإنشاء:</strong> <?= $invoice['created_at'] ?></p>
  </div>
</body>
</html>
