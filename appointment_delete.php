<?php
include 'config.php';

// التأكد من وجود ID
if (!isset($_GET['id'])) {
    header("Location: appointments.php?msg=error");
    exit;
}

$id = intval($_GET['id']);

// حذف الموعد
$sql = "DELETE FROM appointments WHERE id = $id";

if ($conn->query($sql)) {
    header("Location: appointments.php?msg=deleted");
    exit;
} else {
    header("Location: appointments.php?msg=error");
    exit;
}
?>
