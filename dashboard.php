<?php
include "db.php";

/* ===== COUNTS ===== */
$totalAppointments = $conn->query("SELECT COUNT(*) FROM appointments")->fetch_row()[0];
$totalUsers        = $conn->query("SELECT COUNT(*) FROM users")->fetch_row()[0];
$totalTests        = $conn->query("SELECT COUNT(*) FROM self_tests")->fetch_row()[0];

/* ===== CHART DATA ===== */
$appointmentsChart = $conn->query("
  SELECT MONTH(appointment_date) AS month, COUNT(*) AS count
  FROM appointments
  WHERE YEAR(appointment_date) = YEAR(CURDATE())
  GROUP BY MONTH(appointment_date)
");

$months = [];
$counts = [];
while($row = $appointmentsChart->fetch_assoc()){
  $months[] = date("M", mktime(0,0,0,$row['month'],1));
  $counts[] = $row['count'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard | MindCare</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
:root{
  --primary:#6f42c1;
  --light:#f3ecff;
}

body{
  margin:0;
  background:#f8f9fa;
  font-family:'Poppins',sans-serif;
}



/* ===== MAIN ===== */
.main-content{
  margin-left:250px;
  padding:25px 35px;
}

/* ===== HEADER ===== */
.admin-header{
  background:#fff;
  padding:20px 25px;
  border-radius:18px;
  display:flex;
  justify-content:space-between;
  align-items:center;
  box-shadow:0 10px 30px rgba(0,0,0,.06);
  margin-bottom:30px;
}

.header-right{
  display:flex;
  align-items:center;
  gap:18px;
}

.search-box{
  display:flex;
  align-items:center;
  gap:8px;
  background:var(--light);
  padding:8px 14px;
  border-radius:30px;
}
.search-box input{
  border:none;
  outline:none;
  background:transparent;
}

.notification{
  position:relative;
  font-size:1.3rem;
}
.notification span{
  position:absolute;
  top:0;
  right:0;
  width:8px;
  height:8px;
  background:#e11d48;
  border-radius:50%;
}

.profile{
  display:flex;
  align-items:center;
  gap:8px;
}
.profile img{
  width:42px;
  border-radius:50%;
}

/* ===== STATS ===== */
.stat-card{
  border-radius:20px;
  padding:25px;
  color:#fff;
  position:relative;
  overflow:hidden;
  transition:.3s;
}
.stat-card i{
  position:absolute;
  top:15px;
  right:15px;
  font-size:2rem;
  opacity:.25;
}
.stat-card:hover{
  transform:translateY(-5px);
}

.bg1{background:linear-gradient(135deg,#6f42c1,#8b7cf6);}
.bg2{background:linear-gradient(135deg,#2ec4b6,#4dd9c3);}
.bg3{background:linear-gradient(135deg,#f59e0b,#fbbf24);}
.bg4{background:linear-gradient(135deg,#e11d48,#f43f5e);}
</style>
</head>
<body>

<?php include "nav.php"?>

<!-- ===== MAIN CONTENT ===== -->
<div class="main-content">

  <!-- HEADER -->
  <div class="admin-header">
    <div>
      <h4 class="mb-0 fw-bold">Dashboard</h4>
      <small class="text-muted">Welcome back, Admin 👋</small>
    </div>

    <div class="header-right">
      <div class="search-box">
        <i class="bi bi-search"></i>
        <input type="text" placeholder="Search...">
      </div>

      <div class="notification">
        <i class="bi bi-bell"></i>
        <span></span>
      </div>

      <div class="profile">
        <img src="https://i.pravatar.cc/40">
        <strong>Admin</strong>
      </div>
    </div>
  </div>

  <!-- STATS -->
  <div class="row g-4 mb-4">
    <div class="col-md-3">
      <div class="stat-card bg1">
        <i class="bi bi-calendar-check"></i>
        <h6>Appointments</h6>
        <h2><?= $totalAppointments ?></h2>
      </div>
    </div>
    <div class="col-md-3">
      <div class="stat-card bg2">
        <i class="bi bi-people"></i>
        <h6>Users</h6>
        <h2><?= $totalUsers ?></h2>
      </div>
    </div>
    <div class="col-md-3">
      <div class="stat-card bg3">
        <i class="bi bi-clipboard-check"></i>
        <h6>Self Tests</h6>
        <h2><?= $totalTests ?></h2>
      </div>
    </div>
    <div class="col-md-3">
      <div class="stat-card bg4">
        <i class="bi bi-bar-chart"></i>
        <h6>Reports</h6>
        <h2>10</h2>
      </div>
    </div>
  </div>

  <!-- CHARTS -->
  <div class="row g-4">
    <div class="col-md-6">
      <div class="card p-4 shadow-sm rounded-4">
        <h6>Appointments This Year</h6>
        <canvas id="appointmentsChart"></canvas>
      </div>
    </div>
    <div class="col-md-6">
      <div class="card p-4 shadow-sm rounded-4">
        <h6>User Growth</h6>
        <canvas id="usersChart"></canvas>
      </div>
    </div>
  </div>

</div>

<script>
new Chart(document.getElementById('appointmentsChart'),{
  type:'line',
  data:{
    labels:<?= json_encode($months) ?>,
    datasets:[{
      data:<?= json_encode($counts) ?>,
      borderColor:'#6f42c1',
      backgroundColor:'rgba(111,66,193,.2)',
      fill:true,
      tension:.4
    }]
  },
  options:{plugins:{legend:{display:false}}}
});

new Chart(document.getElementById('usersChart'),{
  type:'bar',
  data:{
    labels:['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
    datasets:[{
      data:[5,12,8,15,10,20,18,22,12,8,15,10],
      backgroundColor:'#2ec4b6'
    }]
  },
  options:{plugins:{legend:{display:false}}}
});
</script>

</body>
</html>
