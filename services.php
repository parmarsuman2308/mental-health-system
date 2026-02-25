<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Services | MindCare</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
:root{
  --teal:#2ec4b6;
  --lav:#8b7cf6;
  --dark:#243333;
}

/* Header */
.page-header{
  background:linear-gradient(135deg,#eefcf9,#f3f1ff);
  padding:120px 0 80px;
}
.page-header h1 span{
  background:linear-gradient(135deg,var(--teal),var(--lav));
  -webkit-background-clip:text;
  -webkit-text-fill-color:transparent;
}

/* Section */
.section{
  padding:80px 0;
}

/* Service Card */
.service-card{
  background:white;
  border-radius:22px;
  padding:35px;
  box-shadow:0 12px 35px rgba(0,0,0,0.08);
  transition:.3s;
  height:100%;
}
.service-card:hover{
  transform:translateY(-8px);
}
.icon-circle{
  width:65px;
  height:65px;
  background:linear-gradient(135deg,var(--teal),var(--lav));
  border-radius:50%;
  display:flex;
  align-items:center;
  justify-content:center;
  color:white;
  font-size:28px;
  margin-bottom:20px;
}

/* Process */
.process-step{
  background:white;
  border-radius:20px;
  padding:30px;
  text-align:center;
  box-shadow:0 10px 30px rgba(0,0,0,0.08);
}
.step-number{
  width:45px;
  height:45px;
  background:linear-gradient(135deg,var(--teal),var(--lav));
  color:white;
  border-radius:50%;
  display:flex;
  align-items:center;
  justify-content:center;
  font-weight:bold;
  margin:auto;
}
</style>
</head>
<body>
    <?php include "nav.php" ?>
<section class="page-header text-center">
  <div class="container">
    <h1 class="fw-bold display-5">
      Our <span>Services</span>
    </h1>
    <p class="mt-3 fs-5 text-muted">
      Professional mental health support tailored to your needs.
    </p>
  </div>
</section>
<section class="section">
  <div class="container">
    <div class="row g-4">

      <div class="col-md-4">
        <div class="service-card">
          <div class="icon-circle">
            <i class="bi bi-heart-pulse"></i>
          </div>
          <h5>Stress Management</h5>
          <p class="text-muted">
            Learn effective techniques to manage daily stress, work pressure and burnout.
          </p>
          <a href="appointment.php" class="text-decoration-none">
            Get Support →
          </a>
        </div>
      </div>

      <div class="col-md-4">
        <div class="service-card">
          <div class="icon-circle">
            <i class="bi bi-emoji-frown"></i>
          </div>
          <h5>Anxiety & Depression</h5>
          <p class="text-muted">
            Professional help to overcome anxiety, fear and depressive thoughts.
          </p>
          <a href="appointment.php" class="text-decoration-none">
            Talk to Expert →
          </a>
        </div>
      </div>

      <div class="col-md-4">
        <div class="service-card">
          <div class="icon-circle">
            <i class="bi bi-chat-dots"></i>
          </div>
          <h5>Online Therapy</h5>
          <p class="text-muted">
            Confidential video and chat-based therapy sessions from home.
          </p>
          <a href="appointment.php" class="text-decoration-none">
            Book Session →
          </a>
        </div>
      </div>

      <div class="col-md-4">
        <div class="service-card">
          <div class="icon-circle">
            <i class="bi bi-person-hearts"></i>
          </div>
          <h5>Relationship Counseling</h5>
          <p class="text-muted">
            Improve communication, trust and emotional connection.
          </p>
          <a href="appointment.php" class="text-decoration-none">
            Start Healing →
          </a>
        </div>
      </div>

      <div class="col-md-4">
        <div class="service-card">
          <div class="icon-circle">
            <i class="bi bi-moon-stars"></i>
          </div>
          <h5>Sleep & Lifestyle Care</h5>
          <p class="text-muted">
            Improve sleep quality, routine and overall mental balance.
          </p>
          <a href="appointment.php" class="text-decoration-none">
            Improve Sleep →
          </a>
        </div>
      </div>

      <div class="col-md-4">
        <div class="service-card">
          <div class="icon-circle">
            <i class="bi bi-people"></i>
          </div>
          <h5>Group Therapy</h5>
          <p class="text-muted">
            Heal together through guided group support sessions.
          </p>
          <a href="appointment.php" class="text-decoration-none">
            Join Group →
          </a>
        </div>
      </div>

    </div>
  </div>
</section>
<section class="section bg-light">
  <div class="container">
    <h2 class="text-center fw-bold mb-5">How It Works</h2>

    <div class="row g-4">

      <div class="col-md-3">
        <div class="process-step">
          <div class="step-number mb-3">1</div>
          <h6>Self Assessment</h6>
          <p class="text-muted">
            Take a quick mental health test.
          </p>
        </div>
      </div>

      <div class="col-md-3">
        <div class="process-step">
          <div class="step-number mb-3">2</div>
          <h6>Choose Service</h6>
          <p class="text-muted">
            Select the support you need.
          </p>
        </div>
      </div>

      <div class="col-md-3">
        <div class="process-step">
          <div class="step-number mb-3">3</div>
          <h6>Book Appointment</h6>
          <p class="text-muted">
            Schedule a session easily.
          </p>
        </div>
      </div>

      <div class="col-md-3">
        <div class="process-step">
          <div class="step-number mb-3">4</div>
          <h6>Start Healing</h6>
          <p class="text-muted">
            Begin your mental wellness journey.
          </p>
        </div>
      </div>

    </div>
  </div>
</section>
<section class="section">
  <div class="container">
    <div class="text-center p-5 rounded-4"
         style="background:linear-gradient(135deg,#2ec4b6,#8b7cf6);color:white;">
      <h2 class="fw-bold">Need Immediate Support?</h2>
      <p class="fs-5 mt-2">
        Our experts are here to listen and help.
      </p>
      <a href="appointment.php" class="btn btn-light btn-lg mt-3 rounded-pill px-5">
        Book Appointment
      </a>
    </div>
  </div>
</section>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?php include "footer.php" ?>
</body>
</html>