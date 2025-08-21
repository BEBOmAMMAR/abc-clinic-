<?php
require 'header.php';

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM patients WHERE id=$id");
$patient = $result->fetch_assoc();

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $medical_history = $_POST['medical_history'];

    $stmt = $conn->prepare("UPDATE patients SET name=?, phone=?, email=?, address=?, medical_history=? WHERE id=?");
    $stmt->bind_param("sssssi", $name, $phone, $email, $address, $medical_history, $id);
    $stmt->execute();
    $stmt->close();
    header("Location: patients.php");
}
?>

<h2>تعديل بيانات المريض</h2>
<form method="post">
    <div class="mb-3">
        <label>الاسم</label>
        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($patient['name']) ?>" required>
    </div>
    <div class="mb-3">
        <label>الهاتف</label>
        <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($patient['phone']) ?>">
    </div>
    <div class="mb-3">
        <label>البريد الإلكتروني</label>
        <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($patient['email']) ?>">
    </div>
    <div class="mb-3">
        <label>العنوان</label>
        <input type="text" name="address" class="form-control" value="<?= htmlspecialchars($patient['address']) ?>">
    </div>
    <div class="mb-3">
        <label>التاريخ الطبي</label>
        <textarea name="medical_history" class="form-control"><?= htmlspecialchars($patient['medical_history']) ?></textarea>
    </div>
    <button class="btn btn-warning">تحديث</button>
</form>

<?php require 'footer.php'; ?>
