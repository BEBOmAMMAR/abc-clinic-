<?php
require 'header.php';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $medical_history = $_POST['medical_history'];

    $stmt = $conn->prepare("INSERT INTO patients (name, phone, email, address, medical_history) VALUES (?,?,?,?,?)");
    $stmt->bind_param("sssss", $name, $phone, $email, $address, $medical_history);
    $stmt->execute();
    $stmt->close();
    header("Location: patients.php");
}

?>

<h2>إضافة مريض جديد</h2>
<form method="post">
    <div class="mb-3">
        <label>الاسم</label>
        <input type="text" name="name" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>الهاتف</label>
        <input type="text" name="phone" class="form-control">
    </div>
    <div class="mb-3">
        <label>البريد الإلكتروني</label>
        <input type="email" name="email" class="form-control">
    </div>
    <div class="mb-3">
        <label>العنوان</label>
        <input type="text" name="address" class="form-control">
    </div>
    <div class="mb-3">
        <label>التاريخ الطبي</label>
        <textarea name="medical_history" class="form-control"></textarea>
    </div>
    <button class="btn btn-success">حفظ</button>
</form>

<?php require 'ff.php'; ?>
