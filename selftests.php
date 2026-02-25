<?php
include "db.php";

/* ===============================
   FETCH SELF TESTS WITH USER
================================ */
$sql = "
SELECT 
  st.id,
  st.score,
  st.result,
  st.created_at,
  u.name AS user_name,
  u.email
FROM self_tests st
JOIN users u ON u.id = st.user_id
ORDER BY st.created_at DESC
";

$tests = $conn->query($sql);

/* ===============================
   STATS
================================ */
$totalTests = $conn->query("SELECT COUNT(*) FROM self_tests")->fetch_row()[0];
$lowTests   = $conn->query("SELECT COUNT(*) FROM self_tests WHERE result='Low'")->fetch_row()[0];
$mediumTests= $conn->query("SELECT COUNT(*) FROM self_tests WHERE result='Medium'")->fetch_row()[0];
$highTests  = $conn->query("SELECT COUNT(*) FROM self_tests WHERE result='High'")->fetch_row()[0];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Self Tests | MindCare Admin</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
body{
  background:#f4f6fb;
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
.stat-card{
  background:#fff;
  border-radius:18px;
  padding:22px;
  box-shadow:0 10px 25px rgba(0,0,0,.06);
  text-align:center;
}
.stat-card h6{color:#6c757d}
.stat-card h3{font-weight:800}

.table{
  border-collapse:separate;
  border-spacing:0 10px;
}
.table tbody tr{
  background:#fff;
  box-shadow:0 6px 16px rgba(0,0,0,.05);
}
.table td,.table th{
  border:none;
  vertical-align:middle;
}

.badge-status{
  padding:6px 14px;
  border-radius:20px;
  font-size:.8rem;
  font-weight:600;
}
.bg-Low{background:#bbf7d0;color:#166534}
.bg-Medium{background:#fde68a;color:#92400e}
.bg-High{background:#fecaca;color:#991b1b}

.score-pill{
  padding:6px 14px;
  border-radius:16px;
  font-weight:600;
  background:#eef2ff;
  color:#4338ca;
}

@media(max-width:992px){
  .main-content{margin-left:0}
}
</style>
</head>

<body>

<?php include "nav.php"; ?>

<div class="main-content">

  <!-- HEADER -->
  <div class="page-header">
    <div>
      <h2>Self Tests</h2>
      <p class="text-muted mb-0">User mental health self-assessment results</p>
    </div>
    <input type="text" id="searchInput" class="form-control w-25" placeholder="Search user...">
  </div>

  <!-- STATS -->
  <div class="row g-4 mb-4">
    <div class="col-md-3">
      <div class="stat-card">
        <h6>Total Tests</h6>
        <h3><?= $totalTests ?></h3>
      </div>
    </div>
    <div class="col-md-3">
      <div class="stat-card">
        <h6>Low Risk</h6>
        <h3 class="text-success"><?= $lowTests ?></h3>
      </div>
    </div>
    <div class="col-md-3">
      <div class="stat-card">
        <h6>Medium Risk</h6>
        <h3 class="text-warning"><?= $mediumTests ?></h3>
      </div>
    </div>
    <div class="col-md-3">
      <div class="stat-card">
        <h6>High Risk</h6>
        <h3 class="text-danger"><?= $highTests ?></h3>
      </div>
    </div>
  </div>

  <!-- TABLE -->
  <div class="card border-0 shadow-sm">
    <div class="card-body">

      <div class="d-flex justify-content-between mb-3">
        <h5 class="fw-bold mb-0">Self Test Records</h5>
        <select id="resultFilter" class="form-select w-auto">
          <option value="">All Results</option>
          <option value="Low">Low</option>
          <option value="Medium">Medium</option>
          <option value="High">High</option>
        </select>
      </div>

      <div class="table-responsive">
        <table class="table align-middle">
          <thead class="text-muted">
            <tr>
              <th>#</th>
              <th>User</th>
              <th>Email</th>
              <th>Score</th>
              <th>Result</th>
              <th>Date</th>
            </tr>
          </thead>
          <tbody>
          <?php if($tests->num_rows>0): ?>
          <?php while($row=$tests->fetch_assoc()): ?>
            <tr data-result="<?= $row['result'] ?>">
              <td>#<?= $row['id'] ?></td>
              <td><?= htmlspecialchars($row['user_name']) ?></td>
              <td><?= htmlspecialchars($row['email']) ?></td>
              <td><span class="score-pill"><?= $row['score'] ?>/100</span></td>
              <td>
                <span class="badge-status bg-<?= $row['result'] ?>">
                  <?= $row['result'] ?>
                </span>
              </td>
              <td><?= date("d M Y",strtotime($row['created_at'])) ?></td>
            </tr>
          <?php endwhile; ?>
          <?php else: ?>
            <tr>
              <td colspan="6" class="text-center py-5 text-muted">
                No self test records found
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
const resultFilter = document.getElementById("resultFilter");
const rows = document.querySelectorAll("tbody tr");

function filterTable(){
  const search = searchInput.value.toLowerCase();
  const result = resultFilter.value;

  rows.forEach(row=>{
    const text = row.innerText.toLowerCase();
    const rowResult = row.dataset.result;
    row.style.display =
      text.includes(search) &&
      (result=="" || rowResult===result)
      ? "" : "none";
  });
}

searchInput.addEventListener("keyup",filterTable);
resultFilter.addEventListener("change",filterTable);
</script>

</body>
</html>
