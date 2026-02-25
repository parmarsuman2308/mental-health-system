<?php
include "admin/db.php";

$success = "";

if(isset($_POST['book'])){
  $name    = $_POST['name'];
  $email   = $_POST['email'];
  $phone   = $_POST['phone'];
  $service = $_POST['service'];
  $date    = $_POST['date'];
  $msg     = $_POST['message'];

  $sql = "INSERT INTO appointments
          (name,email,phone,service,appointment_date,message)
          VALUES
          ('$name','$email','$phone','$service','$date','$msg')";

  if(mysqli_query($conn,$sql)){
    $success = "Appointment booked successfully!";
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Book Appointment | MindCare</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
:root{
  --teal:#2ec4b6;
  --lav:#8b7cf6;
}

/* Page Header */
.page-header{
  background:linear-gradient(135deg,#eefcf9,#f3f1ff);
  padding:120px 0 70px;
  text-align:center;
}

/* Form Card */
.form-card{
  background:rgba(255,255,255,0.95);
  backdrop-filter:blur(12px);
  padding:40px 30px;
  border-radius:25px;
  box-shadow:0 15px 35px rgba(0,0,0,0.1);
  transition:0.4s;
}
.form-card:hover{
  transform:translateY(-6px);
  box-shadow:0 20px 45px rgba(0,0,0,0.15);
}

/* Input Icons */
.input-group-text{
  background:linear-gradient(135deg,var(--teal),var(--lav));
  color:white;
  border:none;
}

/* Button */
.btn-gradient{
  background:linear-gradient(135deg,var(--teal),var(--lav));
  color:white;
  border:none;
  transition:0.3s;
}
.btn-gradient:hover{
  transform:translateY(-3px);
  box-shadow:0 8px 25px rgba(0,0,0,0.2);
}

/* Success Alert Popup */
#successAlert{
  position:fixed;
  top:20px;
  right:20px;
  z-index:1050;
  display:none;
}
</style>
</head>
<body>
<?php include "nav.php"?>

<section class="page-header">
  <div class="container">
    <h1 class="fw-bold">Book Appointment</h1>
    <p class="text-muted fs-5">We are here to listen and help 💜</p>
  </div>
</section>

<section class="py-5">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-6">

        <div class="form-card">
          <form method="post">

            <div class="mb-3 input-group">
              <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
              <input type="text" name="name" class="form-control" placeholder="Your Name" required>
            </div>

            <div class="mb-3 input-group">
              <span class="input-group-text"><i class="bi bi-envelope-fill"></i></span>
              <input type="email" name="email" class="form-control" placeholder="Email Address" required>
            </div>

            <div class="mb-3 input-group">
              <span class="input-group-text"><i class="bi bi-phone-fill"></i></span>
              <input type="text" name="phone" class="form-control" placeholder="Phone Number" required>
            </div>

            <div class="mb-3 input-group">
              <span class="input-group-text"><i class="bi bi-clipboard2-check-fill"></i></span>
              <select name="service" class="form-control" required>
                <option value="">Select Service</option>
                <option>Stress Management</option>
                <option>Anxiety & Depression</option>
                <option>Online Therapy</option>
                <option>Relationship Counseling</option>
                <option>Sleep Care</option>
              </select>
            </div>

            <div class="mb-3 input-group">
              <span class="input-group-text"><i class="bi bi-calendar-event-fill"></i></span>
              <input type="date" name="date" class="form-control" required>
            </div>

            <div class="mb-3">
              <textarea name="message" class="form-control" placeholder="Describe your concern (optional)"></textarea>
            </div>

            <button name="book" class="btn w-100 btn-gradient btn-lg">Confirm Appointment</button>

          </form>
        </div>

      </div>
    </div>
  </div>
</section>

<!-- Success Alert -->
<?php if($success){ ?>
<div id="successAlert" class="alert alert-success shadow-lg rounded-pill">
  <?= $success ?>
</div>
<script>
  const alertBox = document.getElementById("successAlert");
  alertBox.style.display = "block";
  setTimeout(()=>{ alertBox.style.display = "none"; }, 4000);
</script>
<?php } ?>

<?php include "footer.php"?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
