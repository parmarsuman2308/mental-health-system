<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>About Us | MindCare</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
:root{
  --teal:#2ec4b6;
  --lav:#8b7cf6;
  --dark:#243333;
}

/* Page Header */
.page-header{
  background:linear-gradient(135deg,#eefcf9,#f3f1ff);
  padding:120px 0 80px;
  text-align:center;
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

/* Glass Card */
.glass-card{
  background:rgba(255,255,255,0.9);
  backdrop-filter:blur(15px);
  border-radius:20px;
  padding:40px;
  box-shadow:0 15px 35px rgba(0,0,0,0.08);
  transition:0.4s;
}
.glass-card:hover{
  transform:translateY(-8px);
  box-shadow:0 20px 40px rgba(0,0,0,0.15);
}

/* Value Card */
.value-card{
  background:white;
  border-radius:20px;
  padding:30px;
  text-align:center;
  box-shadow:0 12px 30px rgba(0,0,0,0.08);
  transition:0.4s;
}
.value-card:hover{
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
.value-card:hover .icon-circle{
  transform:scale(1.2);
}

/* CTA */
.about-cta{
  background:linear-gradient(135deg,var(--teal),var(--lav));
  color:white;
  border-radius:25px;
  padding:60px 30px;
  transition:0.4s;
}
.about-cta:hover{
  transform:translateY(-4px);
  box-shadow:0 12px 35px rgba(0,0,0,0.12);
}

/* Animated fade-in on scroll */
.fade-in{
  opacity:0;
  transform:translateY(20px);
  transition:0.8s;
}
.fade-in.show{
  opacity:1;
  transform:translateY(0);
}

/* Responsive spacing */
@media(max-width:768px){
  .page-header{padding:80px 0 60px;}
  .section{padding:50px 0;}
}
</style>
</head>
<body>
<?php include "nav.php"?>

<!-- HEADER -->
<section class="page-header">
  <div class="container">
    <h1 class="fw-bold display-5">
      About <span>MindCare</span>
    </h1>
    <p class="mt-3 fs-5 text-muted">
      Supporting mental wellness with empathy, care and confidentiality.
    </p>
  </div>
</section>

<!-- WHO WE ARE -->
<section class="section">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-md-6 fade-in">
        <div class="glass-card">
          <h3 class="fw-bold mb-3">Who We Are</h3>
          <p class="text-muted">
            MindCare is a mental wellness platform dedicated to helping people
            manage stress, anxiety, and emotional challenges in a safe and
            supportive environment.
          </p>
          <p class="text-muted">
            We believe mental health is as important as physical health,
            and everyone deserves access to professional support without fear
            or stigma.
          </p>
        </div>
      </div>
      <div class="col-md-6 text-center fade-in">
        <img src="videos/mh.jpeg" class="img-fluid rounded-4 shadow-lg" width="420">
      </div>
    </div>
  </div>
</section>

<!-- MISSION & VISION -->
<section class="section bg-light">
  <div class="container">
    <div class="row g-4">
      <div class="col-md-6 fade-in">
        <div class="glass-card">
          <h4 class="fw-bold">Our Mission</h4>
          <p class="text-muted">
            To provide accessible, confidential, and affordable mental health
            support using technology and compassion.
          </p>
        </div>
      </div>
      <div class="col-md-6 fade-in">
        <div class="glass-card">
          <h4 class="fw-bold">Our Vision</h4>
          <p class="text-muted">
            To create a world where mental health care is normalized, stigma-free,
            and available to everyone.
          </p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CORE VALUES -->
<section class="section">
  <div class="container">
    <h2 class="text-center fw-bold mb-5 fade-in">Our Core Values</h2>
    <div class="row g-4">

      <div class="col-md-4 fade-in">
        <div class="value-card">
          <div class="icon-circle mb-3">
            <i class="bi bi-shield-check"></i>
          </div>
          <h5>Confidentiality</h5>
          <p class="text-muted">
            Your privacy and trust are our top priorities.
          </p>
        </div>
      </div>

      <div class="col-md-4 fade-in">
        <div class="value-card">
          <div class="icon-circle mb-3">
            <i class="bi bi-heart"></i>
          </div>
          <h5>Empathy</h5>
          <p class="text-muted">
            We listen, understand, and care without judgment.
          </p>
        </div>
      </div>

      <div class="col-md-4 fade-in">
        <div class="value-card">
          <div class="icon-circle mb-3">
            <i class="bi bi-people"></i>
          </div>
          <h5>Professional Care</h5>
          <p class="text-muted">
            Support from trained and certified mental health experts.
          </p>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- CTA -->
<section class="section">
  <div class="container">
    <div class="about-cta text-center fade-in">
      <h2 class="fw-bold">Your Mental Health Matters</h2>
      <p class="mt-2 fs-5">
        Take the first step towards a healthier and happier mind.
      </p>
      <a href="appointment.php" class="btn btn-light btn-lg mt-3 rounded-pill px-5">
        Book an Appointment
      </a>
    </div>
  </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Fade-in on scroll
const faders = document.querySelectorAll('.fade-in');
window.addEventListener('scroll', ()=>{
  faders.forEach(fader=>{
    const top = fader.getBoundingClientRect().top;
    const height = window.innerHeight;
    if(top < height - 100){
      fader.classList.add('show');
    }
  });
});
</script>
<?php include "footer.php"?>
</body>
</html>
