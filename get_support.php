<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Get Support | MindCare</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
:root{
  --teal:#2ec4b6;
  --lav:#8b7cf6;
  --danger:#e63946;
}

/* Header */
.page-header{
  background:linear-gradient(135deg,#eefcf9,#f3f1ff);
  padding:120px 0 70px;
  text-align:center;
}

/* Section */
.section{ padding:80px 0; }

/* Support Card */
.support-card{
  background:rgba(255,255,255,0.95);
  backdrop-filter:blur(12px);
  border-radius:25px;
  padding:35px 25px;
  text-align:center;
  box-shadow:0 12px 35px rgba(0,0,0,0.1);
  transition:.3s;
}
.support-card:hover{
  transform:translateY(-8px);
  box-shadow:0 18px 45px rgba(0,0,0,0.15);
}
.icon-circle{
  width:70px;
  height:70px;
  background:linear-gradient(135deg,var(--teal),var(--lav));
  border-radius:50%;
  display:flex;
  align-items:center;
  justify-content:center;
  color:white;
  font-size:30px;
  margin:auto;
  margin-bottom:15px;
  transition:0.3s;
}
.icon-circle:hover{
  transform:scale(1.15);
}

/* Emergency Card */
.emergency{
  background:#fff5f5;
  border-left:6px solid var(--danger);
  border-radius:25px;
  padding:40px;
  box-shadow:0 12px 35px rgba(0,0,0,0.08);
  transition:0.3s;
}
.emergency:hover{
  transform:translateY(-5px);
  box-shadow:0 18px 45px rgba(0,0,0,0.12);
}

/* CTA Button */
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
</style>
</head>
<body>
<?php include "nav.php"?>

<section class="page-header">
  <div class="container">
    <h1 class="fw-bold">Get Support</h1>
    <p class="fs-5 text-muted mt-3">
      You don’t have to face this alone. Help is available 💜
    </p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="row g-4">

      <div class="col-md-4">
        <div class="support-card">
          <div class="icon-circle">
            <i class="bi bi-calendar-check"></i>
          </div>
          <h5>Book Appointment</h5>
          <p class="text-muted">
            Schedule a private session with a mental health professional.
          </p>
          <a href="appointment.php" class="btn btn-gradient rounded-pill px-4 mt-2">
            Book Now
          </a>
        </div>
      </div>

      <div class="col-md-4">
        <div class="support-card">
          <div class="icon-circle">
            <i class="bi bi-chat-dots"></i>
          </div>
          <h5>Talk to Counselor</h5>
          <p class="text-muted">
            Chat with a trained counselor for immediate emotional support.
          </p>
          <a href="#" class="btn btn-gradient rounded-pill px-4 mt-2" data-bs-toggle="modal" data-bs-target="#chatModal">
  Start Chat
</a>

        </div>
      </div>

      <div class="col-md-4">
        <div class="support-card">
          <div class="icon-circle">
            <i class="bi bi-journal-heart"></i>
          </div>
          <h5>Self Help Resources</h5>
          <p class="text-muted">
            Explore articles, exercises and mental wellness tools.
          </p>
          <a href="services.php" class="btn btn-gradient rounded-pill px-4 mt-2">
            Explore
          </a>
        </div>
      </div>

    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="emergency text-center">
      <h3 class="fw-bold text-danger">Emergency Support</h3>
      <p class="fs-5 mt-3">
        If you or someone you know is in immediate danger or having thoughts of self-harm,
        seek help immediately.
      </p>

      <div class="row mt-4 text-center">
        <div class="col-md-4 mb-3">
          <h5>📞 National Helpline</h5>
          <p class="fw-bold">1800-599-0019</p>
          <small class="text-muted">24/7 Mental Health Helpline (India)</small>
        </div>

        <div class="col-md-4 mb-3">
          <h5>🚑 Emergency Services</h5>
          <p class="fw-bold">112</p>
          <small class="text-muted">Immediate medical help</small>
        </div>

        <div class="col-md-4 mb-3">
          <h5>💬 Suicide Prevention</h5>
          <p class="fw-bold">9152987821</p>
          <small class="text-muted">Kiran Mental Health Helpline</small>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section bg-light">
  <div class="container text-center">
    <h2 class="fw-bold">You Matter</h2>
    <p class="fs-5 text-muted mt-3">
      Seeking help is a sign of strength.  
      We are here to support you every step of the way.
    </p>
    <a href="selftest.php"
       class="btn btn-gradient btn-lg mt-3 rounded-pill px-5">
       Take Self Test
    </a>
  </div>
</section>

<!-- Chat Modal -->
<div class="modal fade" id="chatModal" tabindex="-1" aria-labelledby="chatModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-4 shadow-lg">
      <div class="modal-header bg-gradient p-3" style="background: linear-gradient(135deg,#2ec4b6,#8b7cf6); color:white;">
        <h5 class="modal-title" id="chatModalLabel">Chat with Counselor</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" style="max-height:400px; overflow-y:auto;">
        <div id="chatMessages" class="mb-3"></div>
      </div>
      <div class="modal-footer">
        <input type="text" id="chatInput" class="form-control rounded-pill me-2" placeholder="Type your message...">
        <button class="btn btn-gradient rounded-pill" onclick="sendMessage()">Send</button>
      </div>
    </div>
  </div>
</div>
<script>
function sendMessage(){
  const input = document.getElementById('chatInput');
  const msg = input.value.trim();
  if(msg === '') return;

  const chat = document.getElementById('chatMessages');
  
  // User message
  const userMsg = document.createElement('div');
  userMsg.classList.add('text-end', 'mb-2');
  userMsg.innerHTML = `<span class="badge bg-primary rounded-pill p-2">${msg}</span>`;
  chat.appendChild(userMsg);

  // Scroll to bottom
  chat.scrollTop = chat.scrollHeight;

  input.value = '';

  // Simulated counselor response
  setTimeout(() => {
    const botMsg = document.createElement('div');
    botMsg.classList.add('text-start', 'mb-2');
    botMsg.innerHTML = `<span class="badge bg-secondary rounded-pill p-2">Hi! Thanks for reaching out. How can I assist you today?</span>`;
    chat.appendChild(botMsg);
    chat.scrollTop = chat.scrollHeight;
  }, 800);
}
</script>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?php include "footer.php"?>
</body>
</html>
