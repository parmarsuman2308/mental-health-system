<?php
include "db.php";

/* ===============================
   UPDATE SETTINGS
================================ */
if(isset($_POST['save_settings'])){
  $name   = $_POST['site_name'];
  $email  = $_POST['site_email'];
  $phone  = $_POST['site_phone'];
  $status = $_POST['site_status'];

  $stmt = $conn->prepare("
    UPDATE settings 
    SET site_name=?, site_email=?, site_phone=?, site_status=?
    WHERE id=1
  ");
  $stmt->bind_param("ssss",$name,$email,$phone,$status);
  $stmt->execute();

  $msg = "Settings updated successfully";
}

/* ===============================
   CHANGE PASSWORD
================================ */
if(isset($_POST['change_pass'])){
  $old = md5($_POST['old_pass']);
  $new = md5($_POST['new_pass']);

  $check = $conn->query("SELECT * FROM admins WHERE password='$old'");
  if($check->num_rows){
    $conn->query("UPDATE admins SET password='$new'");
    $msg = "Password changed successfully";
  }else{
    $err = "Old password is incorrect";
  }
}

/* ===============================
   FETCH SETTINGS
================================ */
$settings = $conn->query("SELECT * FROM settings WHERE id=1")->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<title>Settings | MindCare Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{background:#f4f6fb;font-family:Poppins}
.main-content{margin-left:260px;padding:30px}
.card{border-radius:18px}
</style>
</head>

<body>

<?php include "nav.php"; ?>

<div class="main-content">

<h3 class="fw-bold mb-4">⚙️ Settings</h3>

<?php if(isset($msg)): ?>
<div class="alert alert-success"><?= $msg ?></div>
<?php endif; ?>

<?php if(isset($err)): ?>
<div class="alert alert-danger"><?= $err ?></div>
<?php endif; ?>

<div class="row g-4">

<!-- SITE SETTINGS -->
<div class="col-md-6">
<div class="card shadow-sm">
<div class="card-body">
<h5 class="fw-bold mb-3">Website Settings</h5>

<form method="post">
<div class="mb-3">
<label>Site Name</label>
<input type="text" name="site_name" class="form-control"
value="<?= $settings['site_name'] ?>" required>
</div>

<div class="mb-3">
<label>Support Email</label>
<input type="email" name="site_email" class="form-control"
value="<?= $settings['site_email'] ?>" required>
</div>

<div class="mb-3">
<label>Contact Phone</label>
<input type="text" name="site_phone" class="form-control"
value="<?= $settings['site_phone'] ?>">
</div>

<div class="mb-3">
<label>Site Status</label>
<select name="site_status" class="form-select">
<option value="Active" <?= $settings['site_status']=='Active'?'selected':'' ?>>Active</option>
<option value="Maintenance" <?= $settings['site_status']=='Maintenance'?'selected':'' ?>>Maintenance</option>
</select>
</div>

<button name="save_settings" class="btn btn-primary w-100">
Save Settings
</button>
</form>
</div>
</div>
</div>

<!-- PASSWORD SETTINGS -->
<div class="col-md-6">
<div class="card shadow-sm">
<div class="card-body">
<h5 class="fw-bold mb-3">Change Password</h5>

<form method="post">
<div class="mb-3">
<label>Old Password</label>
<input type="password" name="old_pass" class="form-control" required>
</div>

<div class="mb-3">
<label>New Password</label>
<input type="password" name="new_pass" class="form-control" required>
</div>

<button name="change_pass" class="btn btn-warning w-100">
Update Password
</button>
</form>
</div>
</div>
</div>

</div>
</div>

</body>
</html>
