<?php
session_start();
include "db.php";

if(isset($_POST['login'])){
  $email = $_POST['email'];
  $pass  = md5($_POST['password']);

  $stmt = $conn->prepare(
    "SELECT * FROM admins WHERE email=? AND password=?"
  );
  $stmt->bind_param("ss",$email,$pass);
  $stmt->execute();
  $res = $stmt->get_result();

  if($res->num_rows==1){
    $admin = $res->fetch_assoc();
    $_SESSION['admin_id']   = $admin['id'];
    $_SESSION['admin_name'] = $admin['name'];
    header("Location: dashboard.php");
    exit;
  }else{
    $error = "Invalid email or password";
  }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Login | MindCare</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
  min-height:100vh;
  display:flex;
  align-items:center;
  justify-content:center;
  font-family:'Poppins',sans-serif;
  background:
    radial-gradient(circle at top, #eef2ff, #f8fafc);
}

/* Glass card */
.login-box{
  background:rgba(255,255,255,.85);
  backdrop-filter:blur(12px);
  width:380px;
  padding:38px;
  border-radius:22px;
  box-shadow:0 25px 60px rgba(0,0,0,.08);
}

/* Heading */
.login-box h4{
  font-weight:800;
  color:#4338ca;
}

/* Inputs */
.form-control{
  border-radius:12px;
  padding:12px 14px;
  border:1px solid #e5e7eb;
}
.form-control:focus{
  border-color:#6366f1;
  box-shadow:0 0 0 .2rem rgba(99,102,241,.15);
}

/* Button */
.btn-login{
  background:#4f46e5;
  border:none;
  border-radius:14px;
  padding:12px;
  font-weight:600;
}
.btn-login:hover{
  background:#4338ca;
}
.text-muted-small{
  font-size:.85rem;
  color:#6b7280;
}
</style>
</head>

<body>

<div class="login-box">

  <h4 class="text-center mb-1">Admin Login</h4>
  <p class="text-center text-muted-small mb-4">
    Sign in to access dashboard
  </p>

  <?php if(isset($error)): ?>
  <div class="alert alert-danger py-2"><?= $error ?></div>
  <?php endif; ?>

  <form method="post">

    <div class="mb-3">
      <label class="fw-semibold">Email</label>
      <input type="email" name="email" class="form-control"
             placeholder="admin@mindcare.com" required>
    </div>

    <div class="mb-4">
      <label class="fw-semibold">Password</label>
      <input type="password" name="password" class="form-control"
             placeholder="••••••••" required>
    </div>

    <button name="login" class="btn btn-login w-100">
      Login
    </button>

  </form>

</div>

</body>
</html>
