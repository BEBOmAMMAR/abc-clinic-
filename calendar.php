<?php include 'header.php';

?>
<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>تقويم المواعيد</title>
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="container p-4">

    <h3 class="mb-3">📅 تقويم المواعيد</h3>
    <a href="appointment_add.php" class="btn btn-success mb-3">➕ إضافة موعد</a>
    <div id="calendar"></div>

    <!-- Modal لعرض تفاصيل الموعد -->
    <div class="modal fade" id="appointmentModal" tabindex="-1">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">تفاصيل الموعد</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body" id="appointmentDetails"></div>
        </div>
      </div>
    </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
  var calendarEl = document.getElementById('calendar');
  var calendar = new FullCalendar.Calendar(calendarEl, {
    initialView: 'dayGridMonth',
    locale: 'ar',
    events: 'appointments_api.php',
    eventClick: function(info) {
      fetch("appointment_view.php?id=" + info.event.id)
      .then(res => res.text())
      .then(data => {
        document.getElementById("appointmentDetails").innerHTML = data;
        new bootstrap.Modal(document.getElementById('appointmentModal')).show();
      });
    }
  });
  calendar.render();
});
</script>
</body>
</html>
