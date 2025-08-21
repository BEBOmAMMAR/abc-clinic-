<?php
include 'config.php';
include 'header.php';

// التأكد من وجود ID
if (!isset($_GET['id'])) {
    header("Location: appointments.php");
    exit;
}

$id = intval($_GET['id']);

// جلب بيانات الموعد
$appointment = $conn->query("SELECT * FROM appointments WHERE id = $id");
if ($appointment->num_rows == 0) {
    echo "<div class='alert alert-danger'>❌ لم يتم العثور على الموعد.</div>";
    include 'footer.php';
    exit;
}
$app = $appointment->fetch_assoc();

// جلب المرضى والخدمات لعرضهم في القوائم
$patients = $conn->query("SELECT id, name FROM patients ORDER BY name ASC");
$services = $conn->query("SELECT id, service_name FROM services ORDER BY service_name ASC");

// عند حفظ التعديلات
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $patient_id = $_POST['patient_id'];
    $doctor = $_POST['doctor'];
    $service_id = $_POST['service_id'];
    $appointment_date = $_POST['appointment_date'];

    $sql = "UPDATE appointments 
            SET patient_id='$patient_id', doctor='$doctor', service_id='$service_id', appointment_date='$appointment_date'
            WHERE id=$id";

    if ($conn->query($sql)) {
        header("Location: appointments.php?msg=updated");
        exit;
    } else {
        echo "<div class='alert alert-danger'>خطأ: " . $conn->error . "</div>";
    }
}
?>

<div class="container mt-4">
  <h2>✏ تعديل موعد</h2>
  <form method="post" class="mt-3">

    <div class="mb-3">
      <label class="form-label">المريض</label>
      <select name="patient_id" class="form-select" required>
        <option value="">-- اختر المريض --</option>
        <?php while($p = $patients->fetch_assoc()): ?>
          <option value="<?= $p['id'] ?>" <?= ($app['patient_id'] == $p['id']) ? 'selected' : '' ?>>
            <?= htmlspecialchars($p['name']) ?>
          </option>
        <?php endwhile; ?>
      </select>
    </div>

    <div class="mb-3">
      <label class="form-label">الطبيب</label>
      <input type="text" name="doctor" class="form-control" value="<?= htmlspecialchars($app['doctor']) ?>" required>
    </div>

    <div class="mb-3">
      <label class="form-label">الخدمة</label>
      <select name="service_id" class="form-select" required>
        <option value="">-- اختر الخدمة --</option>
        <?php while($s = $services->fetch_assoc()): ?>
          <option value="<?= $s['id'] ?>" <?= ($app['service_id'] == $s['id']) ? 'selected' : '' ?>>
            <?= htmlspecialchars($s['service_name']) ?>
          </option>
        <?php endwhile; ?>
      </select>
    </div>

    <div class="mb-3">
      <label class="form-label">تاريخ ووقت الموعد</label>
      <input type="datetime-local" name="appointment_date" class="form-control" 
             value="<?= date('Y-m-d\TH:i', strtotime($app['appointment_date'])) ?>" required>
    </div>

    <button type="submit" class="btn btn-primary">💾 حفظ التعديلات</button>
    <a href="appointments.php" class="btn btn-secondary">↩ رجوع</a>
  </form>
</div>

<?php include 'footer.php'; ?>
