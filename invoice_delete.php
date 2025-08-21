<?php
require 'config.php';

if(!isset($_GET['id'])){
    echo "<script>alert('معرّف الفاتورة غير موجود!'); window.location='invoices.php';</script>";
    exit;
}

$invoice_id = intval($_GET['id']);

// حذف الفاتورة والعناصر المرتبطة بها
$sql = "DELETE FROM invoices WHERE id = $invoice_id";
if($conn->query($sql)){
    echo "<script>alert('تم حذف الفاتورة بنجاح'); window.location='invoices.php';</script>";
} else {
    echo "<script>alert('حدث خطأ أثناء الحذف: " . $conn->error . "'); window.location='invoices.php';</script>";
}
?>
