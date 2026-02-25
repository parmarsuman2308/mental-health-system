<?php
include "db.php";

// Update appointment status
if (isset($_GET['id'], $_GET['status'])) {
    $id = (int)$_GET['id'];
    $status = $_GET['status'];
    $conn->query("UPDATE appointments SET status='$status' WHERE id=$id");
}

// Fetch appointments
$appointments = $conn->query("SELECT * FROM appointments ORDER BY appointment_date DESC");

// Stats
$total      = $conn->query("SELECT COUNT(*) FROM appointments")->fetch_row()[0];
$pending    = $conn->query("SELECT COUNT(*) FROM appointments WHERE status='Pending'")->fetch_row()[0];
$confirmed  = $conn->query("SELECT COUNT(*) FROM appointments WHERE status='Confirmed'")->fetch_row()[0];
$cancelled  = $conn->query("SELECT COUNT(*) FROM appointments WHERE status='Cancelled'")->fetch_row()[0];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Appointments | MindCare Admin</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
body{
  background:#f8f9fa;
  font-family:'Poppins',sans-serif;
}
.main-content{
  margin-left:260px;
  padding:25px;
}
.page-header{
  display:flex;
  justify-content:space-between;
  align-items:center;
  margin-bottom:25px;
}
.page-header h2{
  font-weight:600;
}
.search-box{
  max-width:260px;
}
.stat-card{
  border-radius:18px;
  padding:20px;
  text-align:center;
  box-shadow:0 8px 20px rgba(0,0,0,0.05);
}
.stat-card h6{color:#6c757d;}
.stat-card h3{font-weight:700;}

.badge-status{
  padding:6px 12px;
  border-radius:12px;
  font-size:.85rem;
}
.bg-Pending{background:#fde68a;color:#92400e;}
.bg-Confirmed{background:#bbf7d0;color:#166534;}
.bg-Cancelled{background:#fecaca;color:#991b1b;}

.table thead{
  background:#f1f5f9;
}
.table tbody tr:hover{
  background:#f9fafb;
}

@media(max-width:992px){
  .main-content{margin-left:0;}
}
</style>
</head>

<body>

<?php include "nav.php"; ?>

<div class="main-content">

  <!-- Header -->
  <div class="page-header">
    <div>
      <h2>Appointments</h2>
      <p class="text-muted mb-0">Manage all client appointments</p>
    </div>
    <input type="text" id="searchInput" class="form-control search-box" placeholder="Search name / email">
  </div>

  <!-- Summary Cards -->
  <div class="row g-4 mb-4">
    <div class="col-md-3">
      <div class="stat-card bg-white">
        <h6>Total</h6>
        <h3><?= $total ?></h3>
      </div>
    </div>
    <div class="col-md-3">
      <div class="stat-card bg-white">
        <h6>Pending</h6>
        <h3 class="text-warning"><?= $pending ?></h3>
      </div>
    </div>
    <div class="col-md-3">
      <div class="stat-card bg-white">
        <h6>Confirmed</h6>
        <h3 class="text-success"><?= $confirmed ?></h3>
      </div>
    </div>
    <div class="col-md-3">
      <div class="stat-card bg-white">
        <h6>Cancelled</h6>
        <h3 class="text-danger"><?= $cancelled ?></h3>
      </div>
    </div>
  </div>

  <!-- Table Card -->
  <div class="card border-0 shadow-sm">
    <div class="card-body">

      <div class="d-flex justify-content-between mb-3">
        <h5 class="mb-0">Appointments List</h5>
        <select id="statusFilter" class="form-select w-auto">
          <option value="">All Status</option>
          <option value="Pending">Pending</option>
          <option value="Confirmed">Confirmed</option>
          <option value="Cancelled">Cancelled</option>
        </select>
      </div>

      <div class="table-responsive">
        <table class="table align-middle">
          <thead>
            <tr>
              <th>#</th>
              <th>Name</th>
              <th>Email</th>
              <th>Service</th>
              <th>Date</th>
              <th>Status</th>
              <th class="text-end">Action</th>
            </tr>
          </thead>
          <tbody>
          <?php if($appointments->num_rows > 0): ?>
            <?php while($row = $appointments->fetch_assoc()): ?>
            <tr>
              <td><?= $row['id'] ?></td>
              <td><?= htmlspecialchars($row['name']) ?></td>
              <td><?= htmlspecialchars($row['email']) ?></td>
              <td><?= htmlspecialchars($row['service']) ?></td>
              <td><?= $row['appointment_date'] ?></td>
              <td>
                <span class="badge-status bg-<?= $row['status'] ?>">
                  <?= $row['status'] ?>
                </span>
              </td>
              <td class="text-end">
                <div class="dropdown">
                  <button class="btn btn-light btn-sm dropdown-toggle" data-bs-toggle="dropdown">
                    Action
                  </button>
                  <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                      <a class="dropdown-item text-success"
                         href="?id=<?= $row['id'] ?>&status=Confirmed">
                         <i class="bi bi-check-circle"></i> Confirm
                      </a>
                    </li>
                    <li>
                      <a class="dropdown-item text-danger"
                         href="?id=<?= $row['id'] ?>&status=Cancelled">
                         <i class="bi bi-x-circle"></i> Cancel
                      </a>
                    </li>
                  </ul>
                </div>
              </td>
            </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr>
              <td colspan="7" class="text-center py-5">
                <i class="bi bi-calendar-x fs-1 text-muted"></i>
                <p class="text-muted mt-2">No appointments found</p>
              </td>
            </tr>
          <?php endif; ?>
          </tbody>
        </table>
      </div>

    </div>
  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
const searchInput = document.getElementById("searchInput");
const statusFilter = document.getElementById("statusFilter");
const rows = document.querySelectorAll("tbody tr");

function filterTable(){
  const search = searchInput.value.toLowerCase();
  const status = statusFilter.value;

  rows.forEach(row=>{
    const text = row.innerText.toLowerCase();
    const rowStatus = row.querySelector(".badge-status")?.innerText;
    row.style.display =
      text.includes(search) &&
      (status=="" || rowStatus===status)
      ? "" : "none";
  });
}

searchInput.addEventListener("keyup", filterTable);
statusFilter.addEventListener("change", filterTable);
</script>

</body>
</html>
