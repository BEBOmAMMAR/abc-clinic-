<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>لوحة تحكم العيادة المتطورة</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<style>
.card { cursor: pointer; transition: transform 0.2s; }
.card:hover { transform: scale(1.03); }
</style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">عيادة الأسنان</a>
  </div>
</nav>
<div class="container">
<div id="alert-placeholder"></div>

<?php
include 'config.php';
include 'header.php';
?>

<div class="row g-3" id="dashboard-cards">
  <!-- Cards سيملأها Ajax لاحقًا -->
</div>

<hr>

<div class="card p-3 mt-4">
  <h5>توزيع المواعيد حسب الطبيب</h5>
  <canvas id="appointmentsChart"></canvas>
</div>

<!-- Modals -->
<div id="modals-container"></div>

<script>
function fetchDashboard() {
  $.ajax({
    url: 'dashboard_data.php',
    dataType: 'json',
    success: function(data){
      // تحديث Cards
      let colors = ['info','success','warning','danger'];
      let cards_html = '';
      let i = 0;
      data.cards.forEach(card=>{
        cards_html += `
        <div class="col-md-3">
          <div class="card text-bg-${colors[i%4]} p-3" data-bs-toggle="modal" data-bs-target="#${card.modalId}" onclick="openPage('${card.link}')">
            <h5>${card.title}</h5>
            <h3>${card.count}</h3>
          </div>
        </div>`;
        i++;
      });
      $('#dashboard-cards').html(cards_html);

      // Modals
      let modals_html = '';
      data.modals.forEach(modal=>{
        modals_html += `
        <div class="modal fade" id="${modal.id}" tabindex="-1" aria-hidden="true">
          <div class="modal-dialog modal-lg">
            <div class="modal-content">
              <div class="modal-header"><h5 class="modal-title">${modal.title}</h5></div>
              <div class="modal-body"><ul>${modal.items.map(it=>`<li>${it}</li>`).join('')}</ul></div>
            </div>
          </div>
        </div>`;
      });
      $('#modals-container').html(modals_html);

      // Chart
      const ctx = document.getElementById('appointmentsChart').getContext('2d');
      new Chart(ctx, {
        type: 'bar',
        data: {
          labels: data.chart.labels,
          datasets: [{
            label: 'عدد المواعيد',
            data: data.chart.counts,
            backgroundColor: 'rgba(54, 162, 235, 0.6)'
          }]
        },
        options: { responsive:true, scales: { y:{ beginAtZero:true } } }
      });
    }
  });
}

function openPage(link){
  window.location.href = link;
}

// تحميل Dashboard أول مرة
fetchDashboard();

// تحديث كل 60 ثانية تلقائيًا
setInterval(fetchDashboard,60000);
</script>

<?php include 'footer.php'; ?>
