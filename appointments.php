<?php
include 'config.php';
include 'header.php';

// استعلام يجلب المواعيد + اسم المريض + اسم الخدمة
$sql = "SELECT a.id, p.name AS patient_name, a.doctor, s.service_name, a.appointment_date
        FROM appointments a
        JOIN patients p ON a.patient_id = p.id
        JOIN services s ON a.service_id = s.id
        ORDER BY a.appointment_date DESC";

$result = $conn->query($sql);
?>

<div class="container mt-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2>إدارة المواعيد</h2>
    <a href="appointment_add.php" class="btn btn-primary">➕ إضافة موعد</a>
  </div>

  <?php if (isset($_GET['msg']) && $_GET['msg'] == 'deleted'): ?>
    <div class="alert alert-success">تم حذف الموعد بنجاح ✅</div>
  <?php elseif (isset($_GET['msg']) && $_GET['msg'] == 'error'): ?>
    <div class="alert alert-danger">حدث خطأ أثناء العملية ❌</div>
  <?php endif; ?>

  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>#</th>
        <th>المريض</th>
        <th>الطبيب</th>
        <th>الخدمة</th>
        <th>تاريخ الموعد</th>
        <th>إجراءات</th>
      </tr>
    </thead>
    <tbody>
      <?php if ($result && $result->num_rows > 0): ?>
        <?php while($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['patient_name']) ?></td>
            <td><?= htmlspecialchars($row['doctor']) ?></td>
            <td><?= htmlspecialchars($row['service_name']) ?></td>
            <td><?= date('Y-m-d H:i', strtotime($row['appointment_date'])) ?></td>
            <td>
              <a href="appointment_view.php?id=<?= $row['id'] ?>" class="btn btn-info btn-sm">👁 عرض</a>
              <a href="appointment_edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">✏ تعديل</a>
              <a href="appointment_delete.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm"
                 onclick="return confirm('هل أنت متأكد من حذف هذا الموعد؟')">🗑 حذف</a>
            </td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="6" class="text-center">لا توجد مواعيد مسجلة</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?php include 'ff.php'; ?>
