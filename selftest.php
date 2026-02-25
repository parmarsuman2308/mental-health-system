<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Self Test | MindCare</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
:root{
  --teal:#2ec4b6;
  --lav:#8b7cf6;
  --dark:#243333;
}

.page-header{
  background:linear-gradient(135deg,#eefcf9,#f3f1ff);
  padding:120px 0 70px;
  text-align:center;
}

.section{ padding:70px 0; }

.test-card{
  background:rgba(255,255,255,0.95);
  border-radius:22px;
  padding:35px 30px;
  box-shadow:0 15px 35px rgba(0,0,0,0.08);
  transition:0.4s;
}
.test-card:hover{
  transform:translateY(-6px);
  box-shadow:0 20px 45px rgba(0,0,0,0.15);
}

.option{
  border:1px solid #ddd;
  border-radius:15px;
  padding:12px 18px;
  margin-bottom:12px;
  cursor:pointer;
  transition:0.3s;
  display:flex;
  align-items:center;
}
.option input{
  margin-right:10px;
  cursor:pointer;
}
.option:hover{
  background:rgba(140,124,246,0.1);
  border-color:var(--lav);
}

.option.selected{
  border:2px solid var(--lav);
  background:rgba(140,124,246,0.15);
}

.result-box{
  display:none;
  border-radius:20px;
  padding:30px;
  margin-top:30px;
  color:white;
  text-align:center;
  box-shadow:0 12px 35px rgba(0,0,0,0.15);
  animation:fadeIn 0.5s ease-in-out;
}
.low{ background:#2ec4b6; }
.medium{ background:#f4a261; }
.high{ background:#e63946; }

@keyframes fadeIn{
  0%{opacity:0; transform:translateY(20px);}
  100%{opacity:1; transform:translateY(0);}
}

/* Buttons */
.btn-gradient{
  background:linear-gradient(135deg,#2ec4b6,#8b7cf6);
  border:none;
  transition:0.3s;
}
.btn-gradient:hover{
  transform:translateY(-3px);
  box-shadow:0 8px 20px rgba(0,0,0,0.15);
}

</style>
</head>
<body>
<?php include "nav.php"?>

<section class="page-header">
  <div class="container">
    <h1 class="fw-bold display-5">Mental Health Self Test</h1>
    <p class="text-muted fs-5">Answer honestly to understand your current mental state.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="test-card mx-auto" style="max-width:720px;">
      <form id="mentalTest">

        <!-- Questions -->
        <div class="question">
          <h6>1. How often do you feel stressed?</h6>
          <div class="option"><input type="radio" name="q1" value="0"> Rarely</div>
          <div class="option"><input type="radio" name="q1" value="1"> Sometimes</div>
          <div class="option"><input type="radio" name="q1" value="2"> Often</div>
        </div>
        <hr>

        <div class="question">
          <h6>2. Do you feel anxious without any clear reason?</h6>
          <div class="option"><input type="radio" name="q2" value="0"> No</div>
          <div class="option"><input type="radio" name="q2" value="1"> Occasionally</div>
          <div class="option"><input type="radio" name="q2" value="2"> Frequently</div>
        </div>
        <hr>

        <div class="question">
          <h6>3. How is your sleep quality?</h6>
          <div class="option"><input type="radio" name="q3" value="0"> Good</div>
          <div class="option"><input type="radio" name="q3" value="1"> Average</div>
          <div class="option"><input type="radio" name="q3" value="2"> Poor</div>
        </div>
        <hr>

        <div class="question">
          <h6>4. Do you feel emotionally exhausted?</h6>
          <div class="option"><input type="radio" name="q4" value="0"> Not at all</div>
          <div class="option"><input type="radio" name="q4" value="1"> Sometimes</div>
          <div class="option"><input type="radio" name="q4" value="2"> Almost daily</div>
        </div>
        <hr>

        <div class="question">
          <h6>5. Do you struggle with focus or motivation?</h6>
          <div class="option"><input type="radio" name="q5" value="0"> Rarely</div>
          <div class="option"><input type="radio" name="q5" value="1"> Sometimes</div>
          <div class="option"><input type="radio" name="q5" value="2"> Often</div>
        </div>

        <button type="button" class="btn btn-lg w-100 mt-4 btn-gradient" onclick="calculateResult()">
          See Result
        </button>

      </form>

      <!-- RESULT -->
      <div id="resultBox" class="result-box">
        <h4 id="resultTitle"></h4>
        <p id="resultText" class="mt-2"></p>
        <a href="appointment.php" class="btn btn-light mt-3 rounded-pill px-4">
          Talk to Expert
        </a>
      </div>

    </div>
  </div>
</section>

<script>
const options = document.querySelectorAll('.option');
options.forEach(opt=>{
  opt.addEventListener('click',()=>{
    const siblings = opt.parentNode.querySelectorAll('.option');
    siblings.forEach(sib=>sib.classList.remove('selected'));
    opt.classList.add('selected');
    opt.querySelector('input').checked = true;
  });
});

function calculateResult(){
  let total = 0;
  let questions = ['q1','q2','q3','q4','q5'];
  for(let q of questions){
    let selected = document.querySelector(`input[name="${q}"]:checked`);
    if(!selected){
      alert("Please answer all questions");
      return;
    }
    total += parseInt(selected.value);
  }

  const box = document.getElementById("resultBox");
  const title = document.getElementById("resultTitle");
  const text = document.getElementById("resultText");

  box.style.display = "block";
  box.className = "result-box";

  if(total <= 4){
    box.classList.add("low");
    title.innerText = "Low Stress Level 😊";
    text.innerText = "Your mental health looks stable. Maintain healthy habits.";
  }
  else if(total <= 8){
    box.classList.add("medium");
    title.innerText = "Moderate Stress Level 😐";
    text.innerText = "You may benefit from relaxation and self-care.";
  }
  else{
    box.classList.add("high");
    title.innerText = "High Stress Level 😟";
    text.innerText = "We strongly recommend speaking with a mental health professional.";
  }
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
