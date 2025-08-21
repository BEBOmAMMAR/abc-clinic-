<?php
include 'config.php';
require 'navabar.php';


$invoice_id = $_GET['id'] ?? 0;

// جلب بيانات الفاتورة الحالية
$invoice = $conn->query("SELECT * FROM invoices WHERE id=$invoice_id")->fetch_assoc();
if (!$invoice) {
    die("فاتورة غير موجودة!");
}

// جلب الخدمات المرتبطة بالفاتورة
$selected_services = [];
$res = $conn->query("SELECT service_id FROM invoice_items WHERE invoice_id=$invoice_id");
while ($row = $res->fetch_assoc()) {
    $selected_services[] = $row['service_id'];
}

// جلب المرضى والخدمات
$patients = $conn->query("SELECT id, name FROM patients ORDER BY name ASC");
$services = $conn->query("SELECT id, service_name, price FROM services ORDER BY service_name ASC");

// حفظ التعديلات
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $patient_id = $_POST['patient_id'];
    $services_new = $_POST['services'] ?? [];
    $paid = $_POST['paid'];
    $status = $_POST['status'];

    // حساب الإجمالي الجديد
    $total = 0;
    foreach ($services_new as $s_id) {
        $s = $conn->query("SELECT price FROM services WHERE id=$s_id")->fetch_assoc();
        $total += $s['price'];
    }

    // تحديث الفاتورة
    $stmt = $conn->prepare("UPDATE invoices SET patient_id=?, total=?, paid=?, status=? WHERE id=?");
    $stmt->bind_param("iddsi", $patient_id, $total, $paid, $status, $invoice_id);
    $stmt->execute();

    // حذف العناصر القديمة
    $conn->query("DELETE FROM invoice_items WHERE invoice_id=$invoice_id");

    // إدخال العناصر الجديدة
    foreach ($services_new as $s_id) {
        $s = $conn->query("SELECT price FROM services WHERE id=$s_id")->fetch_assoc();
        $price = $s['price'];
        $conn->query("INSERT INTO invoice_items (invoice_id, service_id, price) VALUES ($invoice_id, $s_id, $price)");
    }

    header("Location: invoices.php?msg=updated");
    exit;
}
?>

<?php include 'header.php'; ?>
<div class="container mt-4">
    <h3>✏️ تعديل الفاتورة #<?= $invoice_id ?></h3>
    <form method="post">
        <div class="mb-3">
            <label class="form-label">اختر المريض</label>
            <select name="patient_id" class="form-select" required>
                <option value="">-- اختر --</option>
                <?php while($p = $patients->fetch_assoc()): ?>
                    <option value="<?= $p['id'] ?>" <?= $invoice['patient_id']==$p['id']?'selected':'' ?>>
                        <?= $p['name'] ?>
                    </option>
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
                                   value="<?= $s['id'] ?>" data-price="<?= $s['price'] ?>"
                                   <?= in_array($s['id'], $selected_services)?'checked':'' ?>>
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
            <input type="number" step="0.01" min="0" name="paid" id="paid" class="form-control" value="<?= $invoice['paid'] ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">الحالة</label>
            <select name="status" class="form-select" required>
                <option value="unpaid" <?= $invoice['status']=='unpaid'?'selected':'' ?>>غير مدفوع</option>
                <option value="partial" <?= $invoice['status']=='partial'?'selected':'' ?>>مدفوع جزئيًا</option>
                <option value="paid" <?= $invoice['status']=='paid'?'selected':'' ?>>مدفوع</option>
            </select>
        </div>

        <div class="alert alert-info">
            <strong>الإجمالي:</strong> <span id="total">0.00</span> ج.م
        </div>

        <button type="submit" class="btn btn-success">💾 حفظ التعديلات</button>
        <a href="invoices.php" class="btn btn-secondary">إلغاء</a>
    </form>
</div>

<script>
// حساب الإجمالي تلقائيًا
let checks = document.querySelectorAll('.service-check');
let totalBox = document.getElementById('total');

function calcTotal() {
    let total = 0;
    checks.forEach(ch => {
        if (ch.checked) total += parseFloat(ch.dataset.price);
    });
    totalBox.innerText = total.toFixed(2);
}

// تهيئة الإجمالي عند التحميل
calcTotal();

checks.forEach(ch => ch.addEventListener('change', calcTotal));
</script>
<?php include 'footer.php'; ?>
