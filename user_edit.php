<?php
require 'config.php';
include 'header.php';

$message = "";
$id = $_GET['id'] ?? 0;

// جلب بيانات المستخدم الحالي
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$user) {
    die("<div class='alert alert-danger'>❌ المستخدم غير موجود</div>");
}

// عند الإرسال
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $role     = $_POST['role'];
    $password = trim($_POST['password']);

    if (!empty($password)) {
        // إذا فيه باسورد جديد → نعمل تحديث مع التشفير
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET username=?, password=?, role=? WHERE id=?");
        $stmt->bind_param("sssi", $username, $hashedPassword, $role, $id);
    } else {
        // بدون تغيير الباسورد
        $stmt = $conn->prepare("UPDATE users SET username=?, role=? WHERE id=?");
        $stmt->bind_param("ssi", $username, $role, $id);
    }

    if ($stmt->execute()) {
        $message = "<div class='alert alert-success'>✅ تم تعديل بيانات المستخدم</div>";
        // تحديث بيانات العرض
        $user['username'] = $username;
        $user['role']     = $role;
    } else {
        $message = "<div class='alert alert-danger'>❌ خطأ: " . $conn->error . "</div>";
    }
    $stmt->close();
}
?>

<div class="container mt-4">
  <h3 class="mb-3">✏️ تعديل مستخدم</h3>
  <?= $message ?>

  <form method="POST">
    <div class="mb-3">
      <label class="form-label">اسم المستخدم</label>
      <input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">كلمة المرور (اتركه فارغ لو مش عايز تغيّره)</label>
      <input type="password" name="password" class="form-control">
    </div>

    <div class="mb-3">
      <label class="form-label">الدور</label>
      <select name="role" class="form-control" required>
        <option value="admin" <?= $user['role']=='admin'?'selected':'' ?>>مدير</option>
        <option value="doctor" <?= $user['role']=='doctor'?'selected':'' ?>>طبيب</option>
        <option value="reception" <?= $user['role']=='reception'?'selected':'' ?>>استقبال</option>
      </select>
    </div>

    <button type="submit" class="btn btn-primary">💾 حفظ التعديلات</button>
    <a href="users.php" class="btn btn-secondary">↩️ رجوع</a>
  </form>
</div>

<?php include 'footer.php'; ?>
