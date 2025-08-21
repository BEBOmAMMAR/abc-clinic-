<?php
include 'config.php';


// إضافة الفاتورة عند الإرسال
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $patient_id = $_POST['patient_id'];
    $services   = $_POST['services']; // array
    $paid       = $_POST['paid'];
    $status     = $_POST['status'];

    // حساب الإجمالي من الخدمات
    $total = 0;
    foreach ($services as $service_id) {
        $s = $conn->query("SELECT price FROM services WHERE id=$service_id")->fetch_assoc();
        $total += $s['price'];
    }

    // إضافة الفاتورة
    $stmt = $conn->prepare("INSERT INTO invoices (patient_id, total, paid, status) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("idds", $patient_id, $total, $paid, $status);
    $stmt->execute();
    $invoice_id = $stmt->insert_id;

    // إدخال العناصر
    foreach ($services as $service_id) {
        $s = $conn->query("SELECT price FROM services WHERE id=$service_id")->fetch_assoc();
        $price = $s['price'];
        $conn->query("INSERT INTO invoice_items (invoice_id, service_id, price) VALUES ($invoice_id, $service_id, $price)");
    }

    header("Location: invoices.php?msg=added");
    exit;
}

// جلب المرضى
$patients = $conn->query("SELECT id, name FROM patients ORDER BY name ASC");

// جلب الخدمات
$services = $conn->query("SELECT id, service_name, price FROM services ORDER BY service_name ASC");
?>

<?php include 'header.php'; ?>
<div class="container mt-4">
    <h3>➕ إنشاء فاتورة جديدة</h3>
    <form method="post">
        <div class="mb-3">
            <label class="form-label">اختر المريض</label>
            <select name="patient_id" class="form-select" required>
                <option value="">-- اختر --</option>
                <?php while($p = $patients->fetch_assoc()): ?>
                    <option value="<?= $p['id'] ?>"><?= $p['name'] ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">اختر الخدمات</label>
            <div class="row">
                <?php while($s = $services->fetch_assoc()): ?>
                    <div class="col-md-4">
                        <div class="form-check">
                            <input class="form-check-input service-check" type="checkbox" name="services[]" 
                                   value="<?= $s['id'] ?>" data-price="<?= $s['price'] ?>">
                            <label class="form-check-label">
                                <?= $s['service_name'] ?> (<?= number_format($s['price'],2) ?> ج.م)
                            </label>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">المبلغ المدفوع</label>
            <input type="number" step="0.01" min="0" name="paid" id="paid" class="form-control" value="0">
        </div>

        <div class="mb-3">
            <label class="form-label">الحالة</label>
            <select name="status" class="form-select" required>
                <option value="unpaid">غير مدفوع</option>
                <option value="partial">مدفوع جزئيًا</option>
                <option value="paid">مدفوع</option>
            </select>
        </div>

        <div class="alert alert-info">
            <strong>الإجمالي:</strong> <span id="total">0.00</span> ج.م
        </div>

        <button type="submit" class="btn btn-success">💾 حفظ الفاتورة</button>
        <a href="invoices.php" class="btn btn-secondary">إلغاء</a>
    </form>
</div>

<script>
// حساب الإجمالي تلقائيًا
let checks = document.querySelectorAll('.service-check');
let totalBox = document.getElementById('total');

checks.forEach(ch => {
    ch.addEventListener('change', calcTotal);
});

function calcTotal() {
    let total = 0;
    checks.forEach(ch => {
        if (ch.checked) {
            total += parseFloat(ch.dataset.price);
        }
    });
    totalBox.innerText = total.toFixed(2);
}
</script>
<?php include 'ff.php'; ?>
