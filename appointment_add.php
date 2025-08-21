<?php
include 'config.php';
include 'header.php';


// جلب المرضى والخدمات لعرضهم في القوائم
$patients = $conn->query("SELECT id, name FROM patients ORDER BY name ASC");
$services = $conn->query("SELECT id, service_name FROM services ORDER BY service_name ASC");

// عند إرسال الفورم
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $patient_id = $_POST['patient_id'];
    $doctor = $_POST['doctor'];
    $service_id = $_POST['service_id'];
    $appointment_date = $_POST['appointment_date'];

    $sql = "INSERT INTO appointments (patient_id, doctor, service_id, appointment_date) 
            VALUES ('$patient_id', '$doctor', '$service_id', '$appointment_date')";

    if ($conn->query($sql)) {
        header("Location: appointments.php?msg=added");
        exit;
    } else {
        echo "<div class='alert alert-danger'>خطأ: " . $conn->error . "</div>";
    }
}
?>

<div class="container mt-4">
  <h2>➕ إضافة موعد جديد</h2>
  <form method="post" class="mt-3">

    <div class="mb-3">
      <label class="form-label">المريض</label>
      <select name="patient_id" class="form-select" required>
        <option value="">-- اختر المريض --</option>
        <?php while($p = $patients->fetch_assoc()): ?>
          <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['name']) ?></option>
        <?php endwhile; ?>
      </select>
    </div>

    <div class="mb-3">
      <label class="form-label">الطبيب</label>
      <input type="text" name="doctor" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">الخدمة</label>
      <select name="service_id" class="form-select" required>
        <option value="">-- اختر الخدمة --</option>
        <?php while($s = $services->fetch_assoc()): ?>
          <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['service_name']) ?></option>
        <?php endwhile; ?>
      </select>
    </div>

    <div class="mb-3">
      <label class="form-label">تاريخ ووقت الموعد</label>
      <input type="datetime-local" name="appointment_date" class="form-control" required>
    </div>
    

    <button type="submit" class="btn btn-success">✅ حفظ</button>
    <a href="appointments.php" class="btn btn-secondary">↩ رجوع</a>
  </form>
</div>

<?php include 'ff.php'; ?>
