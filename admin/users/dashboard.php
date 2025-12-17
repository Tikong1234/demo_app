<!DOCTYPE html>
<html>
<head>
  <title>Dashboard</title>

  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- jQuery Mobile -->
  <link rel="stylesheet" href="../../css/themes/default/jquery.mobile-1.4.5.min.css"/>
  <script src="../../js/jquery.js"></script>
  <script src="../../js/jquery.mobile-1.4.5.min.js"></script>

  <!-- Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>

<?php
include "../../includes/connect.php";

$totalUsers = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) AS total FROM users"))['total'];

$maleUsers = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) AS total FROM users WHERE gender='Male'"))['total'];

$femaleUsers = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) AS total FROM users WHERE gender='Female'"))['total'];
?>

<div data-role="page" id="dashboard">

  <!-- ✅ SIDEBAR PANEL -->
  <?php include "../../includes/sidebar.php"; ?>

  <!-- HEADER -->
  <div data-role="header" data-position="fixed">
    <a href="#sidebar"
       class="ui-btn ui-btn-left ui-icon-bars ui-btn-icon-notext">
      Menu
    </a>
    <h1>Dashboard</h1>
  </div>

  <!-- CONTENT -->
  <div role="main" class="ui-content">

    <h2>System Overview</h2>

    <!-- DASHBOARD GRID -->
    <div class="ui-grid-b ui-responsive">

      <div class="ui-block-a">
        <div class="ui-bar ui-bar-a" style="text-align:center">
          <h3>Total Users</h3>
          <h1><?php echo $totalUsers; ?></h1>
        </div>
      </div>

      <div class="ui-block-b">
        <div class="ui-bar ui-bar-b" style="text-align:center">
          <h3>Male</h3>
          <h1><?php echo $maleUsers; ?></h1>
        </div>
      </div>

      <div class="ui-block-c">
        <div class="ui-bar ui-bar-a" style="text-align:center">
          <h3>Female</h3>
          <h1><?php echo $femaleUsers; ?></h1>
        </div>
      </div>

    </div>

    <br>

    <!-- 📊 CHART -->
    <h3>User Gender Statistics</h3>

    <div style="max-width:400px; margin:auto;">
      <canvas id="genderChart"></canvas>
    </div>

  </div>

  <!-- FOOTER -->
  <div data-role="footer" data-position="fixed">
    <h4>Mobile Application Development</h4>
  </div>

</div>

<!-- CHART SCRIPT -->
<script>
$(document).on("pageshow", "#dashboard", function () {

  const ctx = document.getElementById('genderChart');

  if (!ctx) return;

  new Chart(ctx, {
    type: 'doughnut',
    data: {
      labels: ['Male', 'Female'],
      datasets: [{
        data: [<?php echo $maleUsers; ?>, <?php echo $femaleUsers; ?>],
        backgroundColor: ['#1E88E5', '#E91E63']
      }]
    },
    options: {
      responsive: true,
      plugins: {
        legend: { position: 'bottom' }
      }
    }
  });

});
</script>

</body>
</html>
