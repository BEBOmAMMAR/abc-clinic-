<?php
include 'config.php';
include 'header.php';

if (!isset($_GET['id'])) {
    echo "<div class='alert alert-danger m-3'>⚠ لا يوجد معرف للموعد.</div>";
    include 'footer.php';
    exit;
}

$id = intval($_GET['id']);

$sql = "SELECT a.id, a.doctor, a.appointment_date, a.created_at,
               p.name AS patient_name, p.phone, p.email,
               s.service_name, s.price
        FROM appointments a
        JOIN patients p ON a.patient_id = p.id
        JOIN services s ON a.service_id = s.id
        WHERE a.id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo "<div class='alert alert-warning m-3'>⚠ لم يتم العثور على الموعد.</div>";
    include 'footer.php';
    exit;
}

$row = $result->fetch_assoc();
?>

<div class="container mt-4">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h5>📅 تفاصيل الموعد</h5>
        </div>
        <div class="card-body">
            <p><strong>👤 المريض:</strong> <?= htmlspecialchars($row['patient_name']) ?></p>
            <p><strong>📞 الهاتف:</strong> <?= htmlspecialchars($row['phone'] ?? '-') ?></p>
            <p><strong>✉️ البريد:</strong> <?= htmlspecialchars($row['email'] ?? '-') ?></p>
            <hr>
            <p><strong>👨‍⚕️ الطبيب:</strong> <?= htmlspecialchars($row['doctor']) ?></p>
            <p><strong>🛠 الخدمة:</strong> <?= htmlspecialchars($row['service_name']) ?> (<?= number_format($row['price'],2) ?>)</p>
            <p><strong>📅 التاريخ:</strong> <?= date("Y-m-d H:i", strtotime($row['appointment_date'])) ?></p>
            <p><strong>🕒 تاريخ التسجيل:</strong> <?= date("Y-m-d H:i", strtotime($row['created_at'])) ?></p>
        </div>
        <div class="card-footer text-end">
            <a href="appointments.php" class="btn btn-secondary">⬅ رجوع</a>
            <a href="appointment_edit.php?id=<?= $row['id'] ?>" class="btn btn-primary">✏ تعديل</a>
            <a href="appointment_delete.php?id=<?= $row['id'] ?>" class="btn btn-danger"
               onclick="return confirm('هل أنت متأكد من حذف هذا الموعد؟')">🗑 حذف</a>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
