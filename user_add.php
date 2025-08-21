<?php
require 'config.php';
include 'header.php';

$message = "";

// عند الإرسال
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $role     = $_POST['role'];

    if (!empty($username) && !empty($password)) {
        // تشفير الباسورد
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $username, $hashedPassword, $role);

        if ($stmt->execute()) {
            $message = "<div class='alert alert-success'>✅ تم إضافة المستخدم بنجاح</div>";
        } else {
            $message = "<div class='alert alert-danger'>❌ خطأ: " . $conn->error . "</div>";
        }
        $stmt->close();
    } else {
        $message = "<div class='alert alert-warning'>⚠️ يرجى إدخال كل البيانات</div>";
    }
}
?>

<div class="container mt-4">
  <h3 class="mb-3">➕ إضافة مستخدم جديد</h3>
  <?= $message ?>

  <form method="POST">
    <div class="mb-3">
      <label class="form-label">اسم المستخدم</label>
      <input type="text" name="username" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">كلمة المرور</label>
      <input type="password" name="password" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">الدور</label>
      <select name="role" class="form-control" required>
        <option value="admin">مدير</option>
        <option value="doctor">طبيب</option>
        <option value="reception">استقبال</option>
      </select>
    </div>

    <button type="submit" class="btn btn-success">💾 حفظ</button>
    <a href="users.php" class="btn btn-secondary">↩️ رجوع</a>
  </form>
</div>

<?php include 'footer.php'; ?>
