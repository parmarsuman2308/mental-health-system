<?php
include "db.php";

/* ===============================
   UPDATE USER STATUS (SECURE)
================================ */
if (isset($_GET['id'], $_GET['status'])) {
    $id = (int)$_GET['id'];
    $status = $_GET['status'] === 'Active' ? 'Active' : 'Blocked';

    $stmt = $conn->prepare("UPDATE users SET status=? WHERE id=?");
    $stmt->bind_param("si", $status, $id);
    $stmt->execute();
}

/* ===============================
   FETCH DATA
================================ */
$users = $conn->query("SELECT * FROM users ORDER BY created_at DESC");

$totalUsers   = $conn->query("SELECT COUNT(*) FROM users")->fetch_row()[0];
$activeUsers  = $conn->query("SELECT COUNT(*) FROM users WHERE status='Active'")->fetch_row()[0];
$blockedUsers = $conn->query("SELECT COUNT(*) FROM users WHERE status='Blocked'")->fetch_row()[0];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Users | MindCare Admin</title>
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
.page-header h2{font-weight:700}

.stat-card{
  background:#fff;
  border-radius:20px;
  padding:22px;
  box-shadow:0 10px 30px rgba(0,0,0,.06);
  text-align:center;
}
.stat-card h6{color:#6c757d}
.stat-card h3{font-weight:800}

.search-box{max-width:260px}

.table{
  border-collapse:separate;
  border-spacing:0 10px;
}
.table tbody tr{
  background:#fff;
  box-shadow:0 6px 16px rgba(0,0,0,.05);
  transition:.2s ease;
}
.table tbody tr:hover{
  transform:scale(1.01);
}
.table td,.table th{
  border:none;
  vertical-align:middle;
}

tr[data-status="Blocked"]{background:#fff5f5}
tr[data-status="Active"]{background:#f0fdf4}

.badge-status{
  padding:6px 14px;
  border-radius:20px;
  font-size:.8rem;
  font-weight:600;
}
.bg-Active{background:#bbf7d0;color:#166534}
.bg-Blocked{background:#fecaca;color:#991b1b}

.avatar{
  width:40px;
  height:40px;
  border-radius:50%;
}

.action-btn{
  width:34px;
  height:34px;
  display:inline-flex;
  align-items:center;
  justify-content:center;
  border-radius:50%;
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
      <h2>Users Management</h2>
      <p class="text-muted mb-0">View & manage registered users</p>
    </div>
    <input type="text" id="searchInput" class="form-control search-box" placeholder="Search users...">
  </div>

  <!-- STATS -->
  <div class="row g-4 mb-4">
    <div class="col-md-4">
      <div class="stat-card">
        <h6>Total Users</h6>
        <h3><?= $totalUsers ?></h3>
      </div>
    </div>
    <div class="col-md-4">
      <div class="stat-card">
        <h6>Active Users</h6>
        <h3 class="text-success"><?= $activeUsers ?></h3>
      </div>
    </div>
    <div class="col-md-4">
      <div class="stat-card">
        <h6>Blocked Users</h6>
        <h3 class="text-danger"><?= $blockedUsers ?></h3>
      </div>
    </div>
  </div>

  <!-- USERS TABLE -->
  <div class="card border-0 shadow-sm">
    <div class="card-body">

      <div class="d-flex justify-content-between mb-3">
        <h5 class="mb-0 fw-bold">Users List</h5>
        <select id="statusFilter" class="form-select w-auto">
          <option value="">All Status</option>
          <option value="Active">Active</option>
          <option value="Blocked">Blocked</option>
        </select>
      </div>

      <div class="table-responsive">
        <table class="table align-middle">
          <thead class="text-muted">
            <tr>
              <th>ID</th>
              <th>User</th>
              <th>Email</th>
              <th>Joined</th>
              <th>Status</th>
              <th class="text-end">Action</th>
            </tr>
          </thead>
          <tbody>
          <?php while($row = $users->fetch_assoc()): ?>
            <tr data-status="<?= $row['status'] ?>">
              <td>#<?= $row['id'] ?></td>
              <td>
                <div class="d-flex align-items-center gap-2">
                  <img src="https://i.pravatar.cc/150?img=<?= $row['id'] ?>" class="avatar">
                  <strong><?= htmlspecialchars($row['name']) ?></strong>
                </div>
              </td>
              <td><?= htmlspecialchars($row['email']) ?></td>
              <td><?= date("d M Y", strtotime($row['created_at'])) ?></td>
              <td>
                <span class="badge-status bg-<?= $row['status'] ?>">
                  <?= $row['status'] ?>
                </span>
              </td>
              <td class="text-end">
                <button class="btn btn-outline-primary btn-sm action-btn"
                  onclick="viewUser(
                    '<?= htmlspecialchars($row['name']) ?>',
                    '<?= htmlspecialchars($row['email']) ?>',
                    '<?= date("d M Y", strtotime($row['created_at'])) ?>',
                    '<?= $row['status'] ?>'
                  )">
                  <i class="bi bi-eye"></i>
                </button>

                <?php if($row['status']=="Active"): ?>
                <a href="?id=<?= $row['id'] ?>&status=Blocked"
                   onclick="return confirm('Block this user?')"
                   class="btn btn-outline-danger btn-sm action-btn">
                   <i class="bi bi-slash-circle"></i>
                </a>
                <?php else: ?>
                <a href="?id=<?= $row['id'] ?>&status=Active"
                   onclick="return confirm('Activate this user?')"
                   class="btn btn-outline-success btn-sm action-btn">
                   <i class="bi bi-check-circle"></i>
                </a>
                <?php endif; ?>
              </td>
            </tr>
          <?php endwhile; ?>
          </tbody>
        </table>
      </div>

    </div>
  </div>

</div>

<!-- USER MODAL -->
<div class="modal fade" id="userModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow">
      <div class="modal-header">
        <h5 class="modal-title">User Details</h5>
        <button class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p><strong>Name:</strong> <span id="mName"></span></p>
        <p><strong>Email:</strong> <span id="mEmail"></span></p>
        <p><strong>Joined:</strong> <span id="mJoined"></span></p>
        <p><strong>Status:</strong> <span id="mStatus"></span></p>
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
    const rowStatus = row.dataset.status;
    row.style.display =
      text.includes(search) &&
      (status=="" || rowStatus===status)
      ? "" : "none";
  });
}

searchInput.addEventListener("keyup", filterTable);
statusFilter.addEventListener("change", filterTable);

function viewUser(name,email,joined,status){
  mName.innerText = name;
  mEmail.innerText = email;
  mJoined.innerText = joined;
  mStatus.innerText = status;
  new bootstrap.Modal(userModal).show();
}
</script>

</body>
</html>
