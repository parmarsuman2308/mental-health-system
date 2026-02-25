<footer class="pt-5 pb-4 footer-main">
  <div class="container">

    <!-- Top Gradient Line -->
    <div class="footer-line mb-5"></div>

    <div class="row g-4">

      <!-- Brand -->
      <div class="col-md-4">
        <h4 class="fw-bold mb-3 footer-brand">
          💜 MindCare
        </h4>
        <p class="text-muted">
          MindCare is a mental wellness platform dedicated to emotional balance,
          professional counseling, and self-care tools for a healthier mind.
        </p>

        <!-- Social -->
        <div class="d-flex gap-3 mt-3">
          <a href="#" class="social-icon"><i class="bi bi-facebook"></i></a>
          <a href="#" class="social-icon"><i class="bi bi-instagram"></i></a>
          <a href="#" class="social-icon"><i class="bi bi-twitter"></i></a>
          <a href="#" class="social-icon"><i class="bi bi-linkedin"></i></a>
        </div>
      </div>

      <!-- Quick Links -->
      <div class="col-md-2">
        <h6 class="fw-bold mb-3">Quick Links</h6>
        <ul class="list-unstyled footer-links">
          <li><a href="index.php">Home</a></li>
          <li><a href="about.php">About</a></li>
          <li><a href="services.php">Services</a></li>
          <li><a href="appointment.php">Appointment</a></li>
        </ul>
      </div>

      <!-- Support -->
      <div class="col-md-3">
        <h6 class="fw-bold mb-3">Support</h6>
        <ul class="list-unstyled footer-links">
          <li><a href="get-support.php">Get Support</a></li>
          <li><a href="selftest.php">Self Assessment</a></li>
          <li><a href="#">FAQs</a></li>
          <li><a href="#">Privacy Policy</a></li>
        </ul>
      </div>

      <!-- Emergency -->
      <div class="col-md-3">
        <h6 class="fw-bold mb-3 text-danger">Emergency Help</h6>
        <p class="text-muted small mb-2">
          If you are in immediate danger or emotional distress,
          please reach out right away.
        </p>
        <div class="emergency-box p-3 mb-3">
          <p class="mb-1">📞 <strong>Helpline:</strong> <span>1800-599-0019</span></p>
          <p class="mb-0">🚑 <strong>Emergency:</strong> <span>112</span></p>
        </div>

        <!-- Newsletter -->
        <h6 class="fw-bold mb-2">Subscribe</h6>
        <div class="input-group">
          <input type="email" class="form-control form-control-sm" placeholder="Email Address">
          <button class="btn btn-primary btn-sm">Subscribe</button>
        </div>
      </div>

    </div>

   
  </div>
</footer>

<style>
.footer-main{
  background:#f7f9fc;
  font-family: 'Poppins', sans-serif;
}

.footer-line{
  height:5px;
  width:80px;
  background:linear-gradient(135deg,#2ec4b6,#8b7cf6);
  border-radius:10px;
}

.footer-brand{
  color:#8b7cf6;
  font-size:1.5rem;
}

.footer-links li{
  margin-bottom:10px;
}
.footer-links a{
  text-decoration:none;
  color:#6c757d;
  transition:all .3s ease;
}
.footer-links a:hover{
  color:#8b7cf6;
  transform:translateX(5px);
}

.social-icon{
  width:40px;
  height:40px;
  border-radius:50%;
  background:white;
  display:flex;
  align-items:center;
  justify-content:center;
  color:#8b7cf6;
  box-shadow:0 6px 15px rgba(0,0,0,.1);
  transition:all .3s ease;
}
.social-icon:hover{
  transform:translateY(-5px) scale(1.1);
  background:#8b7cf6;
  color:white;
}

.emergency-box{
  background:#fff;
  border-radius:12px;
  box-shadow:0 5px 18px rgba(0,0,0,.08);
}

.input-group .form-control{
  border-radius:50px 0 0 50px;
  border:none;
}
.input-group .btn{
  border-radius:0 50px 50px 0;
  border:none;
  background:linear-gradient(135deg,#2ec4b6,#8b7cf6);
  color:white;
  transition:.3s;
}
.input-group .btn:hover{
  background:linear-gradient(135deg,#8b7cf6,#2ec4b6);
}
</style>
