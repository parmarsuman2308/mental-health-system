<div class="sidebar p-3 bg-white shadow-sm" style="width:250px;position:fixed;height:100%;border-right:1px solid #eee; transition:0.3s;">
  <div class="text-center mb-4">
    <h4 class="fw-bold mb-0" style="color:#6f42c1;">💜 MindCare</h4>
    <small class="text-muted">Admin Panel</small>
  </div>
  <nav class="nav flex-column">
    <a href="dashboard.php" class="nav-link d-flex align-items-center mb-2 px-3 py-2 rounded sidebar-link active">
      <i class="bi bi-speedometer2 me-2 fs-5"></i> Dashboard
    </a>
    <a href="appointments.php" class="nav-link d-flex align-items-center mb-2 px-3 py-2 rounded sidebar-link">
      <i class="bi bi-calendar-check me-2 fs-5"></i> Appointments
    </a>
    <a href="users.php" class="nav-link d-flex align-items-center mb-2 px-3 py-2 rounded sidebar-link">
      <i class="bi bi-people me-2 fs-5"></i> Users
    </a>
    <a href="selftests.php" class="nav-link d-flex align-items-center mb-2 px-3 py-2 rounded sidebar-link">
      <i class="bi bi-clipboard-check me-2 fs-5"></i> Self Tests
    </a>
    <a href="settings.php" class="nav-link d-flex align-items-center mb-2 px-3 py-2 rounded sidebar-link">
      <i class="bi bi-gear me-2 fs-5"></i> Settings
    </a>
    <a href="logout.php"
   onclick="return confirm('Are you sure you want to logout?')"
   class="btn btn-outline-danger btn-sm d-flex align-items-center gap-1 logout-btn">
  <i class="bi bi-box-arrow-right"></i> Logout
</a>


  </nav>
</div>

<style>
.sidebar-link {
  color: #6c757d;
  font-weight: 500;
  transition: 0.3s;
  position: relative;
}
.sidebar-link:hover {
  background: linear-gradient(135deg, #2ec4b6, #8b7cf6);
  color: white;
  box-shadow: 0 4px 20px rgba(0,0,0,0.1);
  transform: translateX(5px);
}
.sidebar-link.active {
  background: #8b7cf6;
  color: white;
}
.sidebar-link.active::before {
  content: '';
  position: absolute;
  left: 0;
  top: 0;
  width: 5px;
  height: 100%;
  background: #2ec4b6;
  border-radius: 0 5px 5px 0;
}
.sidebar i {
  transition: transform 0.3s;
}
.sidebar-link:hover i {
  transform: rotate(10deg) scale(1.1);
}
.logout-btn{
  border-radius:14px;
  padding:6px 14px;
  font-weight:600;
  transition:.2s ease;
}
.logout-btn:hover{
  background:#fee2e2;
  color:#991b1b;
}

</style>
