<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>MindCare | Mental Wellness Platform</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
:root{
  --teal:#2ec4b6;
  --lav:#8b7cf6;
  --dark:#243333;
}

/* HERO */
.hero{
  min-height: 90vh;
  background: linear-gradient(135deg,#eefcf9,#f3f1ff);
  display:flex;
  align-items:center;
}
.hero h1 span{
  background: linear-gradient(135deg,var(--teal),var(--lav));
  -webkit-background-clip:text;
  -webkit-text-fill-color:transparent;
}
.hero p{
  line-height:1.6;
}

/* Buttons */
.btn-primary-gradient{
  background: linear-gradient(135deg,var(--teal),var(--lav));
  border:none;
  transition:0.3s;
}
.btn-primary-gradient:hover{
  transform:translateY(-3px);
  box-shadow:0 8px 20px rgba(0,0,0,0.15);
}

/* Cards */
.feature-card{
  background: rgba(255,255,255,0.95);
  border-radius:22px;
  padding:30px;
  text-align:center;
  box-shadow:0 10px 30px rgba(0,0,0,0.08);
  transition:0.4s;
  backdrop-filter: blur(6px);
}
.feature-card:hover{
  transform:translateY(-8px);
  box-shadow:0 15px 35px rgba(0,0,0,0.15);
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
  margin:auto;
  transition:0.3s;
}
.feature-card:hover .icon-circle{
  transform:scale(1.15);
}

/* Stats */
.stats-card{
  background: white;
  transition: transform 0.3s, box-shadow 0.3s;
}
.stats-card:hover{
  transform: translateY(-8px);
  box-shadow: 0 15px 35px rgba(0,0,0,0.15);
}

.icon-circle{
  width:70px;
  height:70px;
  background: linear-gradient(135deg,#2ec4b6,#8b7cf6);
  border-radius:50%;
  display:flex;
  align-items:center;
  justify-content:center;
  color:white;
  margin:auto;
  transition:0.3s;
}
.stats-card:hover .icon-circle{
  transform: scale(1.2);
}

.gradient-text{
  background: linear-gradient(135deg,#2ec4b6,#8b7cf6);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
}


/* CTA */
.cta{
  background:linear-gradient(135deg,var(--teal),var(--lav));
  color:white;
  border-radius:25px;
  padding:60px 30px;
  transition:0.3s;
}
.cta:hover{
  transform:translateY(-4px);
  box-shadow:0 12px 30px rgba(0,0,0,0.12);
}

/* Video overlay subtle animation */
.hero video{
  border-radius:1rem;
  box-shadow:0 12px 35px rgba(0,0,0,0.1);
  transition:0.5s;
}
.hero video:hover{
  transform: scale(1.03);
}

/* Responsive spacing */
@media(max-width:768px){
  .hero{flex-direction:column;}
  .hero .col-md-6{margin-bottom:30px;}
}
</style>
</head>
<body>
<?php include "nav.php"?>

<!-- HERO SECTION -->
<section class="hero">
  <div class="container">
    <div class="row align-items-center">
      
      <div class="col-md-6">
        <h1 class="fw-bold display-5">
          Your <span>Mental Health</span><br> Matters
        </h1>
        <p class="mt-3 fs-5 text-muted">
          Confidential, caring and professional support for your emotional wellbeing.
        </p>

        <div class="mt-4">
          <a href="selftest.php" class="btn btn-lg btn-primary-gradient me-3">
             Take Self Test
          </a>
          <a href="appointment.php" class="btn btn-outline-dark btn-lg">
            Book Appointment
          </a>
        </div>
      </div>

      <div class="col-md-6 text-center position-relative">
        <video autoplay muted loop playsinline
               class="w-100"
               style="max-width:100%;">
          <source src="videos/1.mp4" type="video/mp4">
        </video>
        <div class="position-absolute top-0 start-0 w-100 h-100 rounded-4"
             style="background:rgba(0,0,0,0.05);">
        </div>
      </div>

    </div>
  </div>
</section>

<!-- FEATURES -->
<section class="section">
  <div class="container">
    <h2 class="text-center fw-bold mb-20">How MindCare Helps You</h2>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="feature-card">
          <div class="icon-circle mb-3">
            <i class="bi bi-heart-pulse"></i>
          </div>
          <h5>Stress Management</h5>
          <p class="text-muted">
            Learn techniques to manage daily stress and pressure.
          </p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="feature-card">
          <div class="icon-circle mb-3">
            <i class="bi bi-emoji-smile"></i>
          </div>
          <h5>Anxiety Support</h5>
          <p class="text-muted">
            Calm your thoughts with guided mental wellness programs.
          </p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="feature-card">
          <div class="icon-circle mb-3">
            <i class="bi bi-chat-dots"></i>
          </div>
          <h5>Professional Help</h5>
          <p class="text-muted">
            Connect with experienced therapists confidentially.
          </p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- STATS -->
<section class="section" style="background: linear-gradient(135deg, #eefcf9, #f3f1ff);">
  <div class="container">
    <h2 class="text-center fw-bold mb-20">Our Impact</h2>
    <div class="row g-4 justify-content-center">

      <div class="col-md-4">
        <div class="card shadow-lg border-0 rounded-4 text-center p-4 stats-card">
          <div class="icon-circle mb-3">
            <i class="bi bi-people-fill fs-2"></i>
          </div>
          <h2 class="fw-bold gradient-text counter" data-target="10000">0</h2>
          <p class="text-muted">People Helped</p>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card shadow-lg border-0 rounded-4 text-center p-4 stats-card">
          <div class="icon-circle mb-3">
            <i class="bi bi-person-badge-fill fs-2"></i>
          </div>
          <h2 class="fw-bold gradient-text counter" data-target="50">0</h2>
          <p class="text-muted">Certified Therapists</p>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card shadow-lg border-0 rounded-4 text-center p-4 stats-card">
          <div class="icon-circle mb-3">
            <i class="bi bi-clock-history fs-2"></i>
          </div>
          <h2 class="fw-bold gradient-text counter" data-target="24">0</h2>
          <p class="text-muted">Support Available</p>
        </div>
      </div>

    </div>
  </div>
</section>


<!-- CTA -->
<section class="section">
  <div class="container">
    <div class="cta text-center">
      <h2 class="fw-bold">You Are Not Alone</h2>
      <p class="mt-2 fs-5">
        Take the first step towards better mental health today.
      </p>
      <a href="appointment.php" class="btn btn-light btn-lg mt-30 rounded-pill px-5">
        Get Support Now
      </a>
    </div>
  </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
const counters = document.querySelectorAll('.counter');
counters.forEach(counter=>{
  counter.innerText = '0';
  const updateCounter = ()=>{
    const target = +counter.getAttribute('data-target');
    const current = +counter.innerText;
    const increment = target/200; // speed
    if(current < target){
      counter.innerText = Math.ceil(current + increment);
      setTimeout(updateCounter, 10);
    }else{
      counter.innerText = target;
    }
  };
  updateCounter();
});
</script>

<?php include "footer.php"?>
</body>
</html>
