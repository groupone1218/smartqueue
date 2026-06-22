<?php
use yii\helpers\Url;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital Queue Display | SmartQueue</title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800;14..32,900&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', 'Arial', sans-serif;
            background: linear-gradient(135deg, #0a0f1c 0%, #0f1a2a 100%);
            color: white;
            text-align: center;
            min-height: 100vh;
            padding: 2rem 1rem;
        }

        /* Main container */
        .display-container {
            max-width: 900px;
            margin: 0 auto;
        }


        /* Hero header - rangi ya kijani/teal kutoka code ya pili */
        .hero-header {
            background: linear-gradient(135deg, #0f6b5e 0%, #1a8a74 100%);
            border-radius: 32px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 20px 35px -10px rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .hero-header h1 {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 0.3rem;
        }

        .hero-header p {
            opacity: 0.85;
            font-size: 0.85rem;
        }

        /* NOW SERVING CARD - muundo kama payment plan card */
        .now-serving-card {
            background: linear-gradient(135deg, #1a2a3a 0%, #0f1a25 100%);
            border-radius: 40px;
            padding: 2rem;
            margin-bottom: 2rem;
            border: 1px solid rgba(26, 138, 116, 0.3);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
        }

        .now-serving-label {
            font-size: 1.2rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 3px;
            color: #1a8a74;
            margin-bottom: 1rem;
        }

 @keyframes zoomToken {

    from {
        transform: scale(1);
    }

    to {
        transform: scale(1.06);
    }

}

.now-serving-number{
    animation: zoomToken 1s infinite alternate;
}

        .now-serving-divider {
            width: 80px;
            height: 3px;
            background: linear-gradient(90deg, transparent, #1a8a74, transparent);
            margin: 1rem auto;
        }

        /* WAITING LIST CARD */
        .waiting-card {
            background: rgba(15, 25, 35, 0.8);
            backdrop-filter: blur(10px);
            border-radius: 32px;
            padding: 1.8rem;
            border: 1px solid rgba(26, 138, 116, 0.2);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        .waiting-header {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
        }

        .waiting-header i {
            color: #f59e0b;
        }

        .waiting-badge {
            background: rgba(245, 158, 11, 0.2);
            padding: 0.25rem 0.75rem;
            border-radius: 40px;
            font-size: 0.8rem;
            font-weight: 500;
            color: #fbbf24;
        }

        /* Token grid - mtindo wa kisasa */
        .tokens-grid {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 1rem;
            margin-top: 1rem;
        }

        .token-item {
            background: linear-gradient(135deg, #1e2a3a 0%, #16202c 100%);
            border-radius: 60px;
            padding: 0.8rem 1.8rem;
            font-size: 1.5rem;
            font-weight: 700;
            font-family: monospace;
            letter-spacing: 1px;
            border: 1px solid rgba(26, 138, 116, 0.3);
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
        }

        .token-item:hover {
            transform: translateY(-2px);
            border-color: #1a8a74;
            box-shadow: 0 5px 15px rgba(26, 138, 116, 0.2);
        }

        .token-item i {
            color: #f59e0b;
            font-size: 1.2rem;
        }

        /* Empty state */
        .empty-waiting {
            padding: 2rem;
            color: #6b7c93;
        }

        .empty-waiting i {
            font-size: 3rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }

        /* Auto-refresh indicator */
        .refresh-indicator {
            margin-top: 2rem;
            font-size: 0.7rem;
            color: #5a6e85;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .refresh-dot {
            width: 8px;
            height: 8px;
            background: #1a8a74;
            border-radius: 50%;
            animation: pulse 1.5s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 0.3; transform: scale(0.8); }
            50% { opacity: 1; transform: scale(1.2); }
        }

        /* Footer */
        .footer-note {
            text-align: center;
            margin-top: 2rem;
            padding-top: 1rem;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            font-size: 0.7rem;
            color: #5a6e85;
        }

        /* Responsive */
        @media (max-width: 600px) {
            .now-serving-number {
                font-size: 70px;
            }
            .token-item {
                font-size: 1rem;
                padding: 0.5rem 1.2rem;
            }
            .hero-header h1 {
                font-size: 1.3rem;
            }
        }
        .announcement{

margin:30px 0;

font-size:26px;

font-weight:600;

color:#FFD54F;

animation:blink 1.2s infinite;

}

@keyframes blink{

50%{

opacity:.4;

}

}
@keyframes zoomToken{

0%{
transform:scale(1);
}

50%{
transform:scale(1.05);
}

100%{
transform:scale(1);
}

}

.now-serving-number{

animation:zoomToken 1.2s infinite;

}

#clock{

font-size:20px;
font-weight:bold;
margin-top:8px;

}

#today{

font-size:15px;
opacity:.8;

}

.doctor-name{

margin-top:15px;
font-size:24px;
font-weight:600;

}
    </style>
</head>

<body>
    <div style="margin-bottom:20px;">
        <div class="container-fluid py-3">

    <a href="<?= Url::to(['/receptionist/index']) ?>"
       class="btn btn-outline-success">

        <i class="bi bi-arrow-left"></i>

        Back 

    </a>

</div>

<button id="enableVoice"
style="
position:fixed;
top:20px;
right:20px;
z-index:9999;
padding:10px 20px;
border:none;
border-radius:10px;
background:#16a34a;
color:white;
font-weight:bold;
cursor:pointer;">
🔊 Enable Voice
</button>

</div>

<div class="display-container">
    <div id="clock"
style="
font-size:42px;
font-weight:bold;
margin-bottom:20px;
color:#fff;
">
</div>
<div id="today"
style="
font-size:20px;
opacity:.8;
margin-bottom:30px;
">
</div>
<img src="<?= Yii::getAlias('@web') ?>/images/logo.png"
height="80">
    <!-- HERO - rangi ya kijani/teal kama code ya pili -->
    <div class="hero-header">
        <h1>
            <i class="fas fa-hospital-user me-2"></i> SMARTQUEUE

MziRAy Hospital

Live Queue Display
        </h1>
        <p><i class="fas fa-tv me-1"></i> Live Queue Display • Real-time updates</p>
    </div>

    <!-- NOW SERVING SECTION - muundo kama payment plan card -->
    <div class="now-serving-card">
        <div class="now-serving-label">
            <i class="fas fa-stethoscope me-2"></i> NOW SERVING
        </div>
        <div class="now-serving-number" id="currentToken">
    <?= $nowServing ? $nowServing->token_number : "—" ?>
</div>
        <div class="now-serving-divider"></div>


       <?php if ($nowServing): ?>

<div style="margin-top:25px;">

    <div style="
        display:inline-block;
        background:#0f6b5e;
        padding:18px 35px;
        border-radius:20px;
        min-width:380px;
    ">

        <div class="doctor-name">
Doctor:
<span id="doctorName">
<?= $nowServing ? $nowServing->doctor->name : "" ?>
</span>
</div>

    </div>
  

</div>
  <div class="announcement">

📢 Please prepare your hospital card before entering the doctor's room.

</div>


        <?php else: ?>


            <div style="font-size: 0.9rem; opacity: 0.7; margin-top: 0.5rem;">
                <i class="fas fa-clock me-1"></i> Waiting for next patient
            </div>
        <?php endif; ?>
    </div>

    <!-- WAITING LIST SECTION -->
    <div class="waiting-card">
        <div class="waiting-header">
            <i class="fas fa-clock"></i>
            WAITING LIST (<?= count($waiting) ?>)
            <?php if (!empty($waiting)): ?>
                <span class="waiting-badge"><?= count($waiting) ?> patients</span>
            <?php endif; ?>
        </div>

        <?php if (!empty($waiting)): ?>
            <div class="tokens-grid">
                <?php foreach ($waiting as $q): ?>
                    <div class="token-item">
                        <i class="fas fa-ticket-alt"></i>
                        <div class="token-item">

<div style="font-size:14px;color:#aaa;">
TOKEN
</div>

<div style="font-size:34px;">
<?= $q->token_number ?>
</div>

</div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-waiting">
                <i class="fas fa-check-circle"></i>
                <p>No patients waiting</p>
                <small>All patients have been served</small>
            </div>
        <?php endif; ?>
    </div>

    <!-- AUTO-REFRESH INDICATOR -->
    <div class="refresh-indicator">
        <div class="refresh-dot"></div>
        <span>Auto-refreshing every 5 seconds</span>
        <i class="fas fa-sync-alt fa-fw" style="font-size: 0.65rem; opacity: 0.6;"></i>
    </div>

    <!-- FOOTER -->
    <div class="footer-note">

<div id="today"></div>

<div id="clock"></div>

</div>

</div>

<!-- AUTO-REFRESH SCRIPT - LOGIC HAIJABADILISHWA -->
<script>

window.speechSynthesis.onvoiceschanged = function () {
    speechSynthesis.getVoices();
};

const currentToken = "<?= $nowServing ? $nowServing->token_number : '' ?>";
const currentDoctor = "<?= $nowServing ? $nowServing->doctor->name : '' ?>";

let lastToken = localStorage.getItem("lastCalledToken");

const bell = new Audio("<?= Yii::getAlias('@web') ?>/sounds/ding.mp3");

function speak(text, callback = null){

    const speech = new SpeechSynthesisUtterance(text);

    speech.lang = "en-US";
    speech.rate = 0.85;
    speech.pitch = 1;
    speech.volume = 1;

    const voices = speechSynthesis.getVoices();

    speech.voice =
        voices.find(v => v.name.toLowerCase().includes("female")) ||
        voices.find(v => v.lang === "en-US") ||
        voices[0];

    if(callback){
        speech.onend = callback;
    }

    speechSynthesis.speak(speech);

}

function announce(token, doctor){

    bell.play();

    setTimeout(function(){

        speak("Token " + token, function(){

            setTimeout(function(){

                speak("Please go to Doctor " + doctor);

            },500);

        });

    },1000);

}

document.getElementById("enableVoice").onclick=function(){

    speechSynthesis.speak(
        new SpeechSynthesisUtterance("Voice enabled")
    );

    this.style.display="none";

};

if(currentToken!="" && currentToken!=lastToken){

    speechSynthesis.cancel();

    announce(currentToken,currentDoctor);

    setTimeout(function(){

        announce(currentToken,currentDoctor);

    },7000);

    localStorage.setItem("lastCalledToken",currentToken);

}

function updateClock(){

    const now=new Date();

    document.getElementById("clock").innerHTML=
        now.toLocaleTimeString();

}

setInterval(updateClock,1000);

updateClock();

document.getElementById("today").innerHTML=
new Date().toDateString();

setInterval(loadLatestQueue,5000);


</script>

</body>
</html>
