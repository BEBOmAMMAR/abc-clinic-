<?php
require 'config.php';
include 'header.php';

// جلب كل المستخدمين
$result = $conn->query("SELECT * FROM users ORDER BY id DESC");
?>

<div class="container mt-4">
  <h3 class="mb-3">إدارة المستخدمين</h3>

  <!-- زر إضافة مستخدم -->
  <a href="user_add.php" class="btn btn-primary mb-3">➕ إضافة مستخدم جديد</a>

  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>#</th>
        <th>اسم المستخدم</th>
        <th>الدور</th>
        <th>تاريخ الإنشاء</th>
        <th>إجراءات</th>
      </tr>
    </thead>
    <tbody>
      <?php while($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= $row['id'] ?></td>
        <td><?= htmlspecialchars($row['username']) ?></td>
        <td>
          <?php if($row['role'] == 'admin'): ?>
            <span class="badge bg-danger">مدير</span>
          <?php elseif($row['role'] == 'doctor'): ?>
            <span class="badge bg-success">طبيب</span>
          <?php else: ?>
            <span class="badge bg-info">استقبال</span>
          <?php endif; ?>
        </td>
        <td><?= $row['created_at'] ?></td>
        <td>
          <a href="user_edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">✏️ تعديل</a>
          <a href="user_delete.php?id=<?= $row['id'] ?>" 
             class="btn btn-sm btn-danger"
             onclick="return confirm('هل أنت متأكد من حذف هذا المستخدم؟');">🗑️ حذف</a>
    
        
            </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>

<?php include 'ff.php'; ?>
