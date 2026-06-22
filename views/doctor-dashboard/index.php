<?php

$this->title = 'Doctor Dashboard';

?>

<div class="container-fluid">
    <div class="card border-0 shadow-lg mb-4"
     style="background:linear-gradient(135deg,#0f766e,#0891b2);border-radius:25px;">

    <div class="card-body text-white">

        <div class="d-flex justify-content-between align-items-center">

            <div>

                <h2 class="fw-bold mb-1">
                    Welcome,
                    Dr. <?= Yii::$app->user->identity->username ?>
                </h2>

                <p class="mb-0 opacity-75">
                    Smart Queue Doctor Dashboard
                </p>

            </div>

            <div class="text-end">

                <h5 id="clock"></h5>

                <small id="today"></small>

            </div>

        </div>

    </div>

</div>

    <!-- Hero -->
    <div class="hero-dashboard mb-4">

        <div>

            <h2 class="fw-bold mb-1">
                👨‍⚕️ Welcome Doctor
            </h2>

            <p class="mb-0 opacity-75">
                Manage today's patients quickly and efficiently.
            </p>

        </div>

        <div class="text-end">

            <div id="clock" class="fs-3 fw-bold"></div>

            <small id="today"></small>

        </div>

    </div>

    <!-- Statistics -->
     <div id="statistics">

<?= $this->render('_statistics',[
    'waiting'=>$waiting,
    'called'=>$called,
    'served'=>$served,
    'total'=>$total,
]) ?>

</div>

<br>

  <div class="card shadow border-0 rounded-4 mt-4">

    <div class="card-body">

        <h6 class="mb-3">

            Today's Progress

        </h6>

        <div class="progress" style="height:20px;">

            <div class="progress-bar bg-success"
                 role="progressbar"
                 style="width: <?= $total > 0 ? ($served/$total)*100 : 0 ?>%;">

                <?= $served ?> / <?= $total ?>

            </div>

        </div>

    </div>

</div>

<br>

    <!-- Current Patient -->

    <?= $this->render('_nextPatient',[
        'nextPatient'=>$nextPatient,
    ]) ?>

    <br>

    <!-- Queue -->

    <div id="queue-table">

        <?= $this->render('_queueTable',[
            'queue'=>$queue,
            'nextPatient'=>$nextPatient,
        ]) ?>

    </div>

</div>

<style>

.hero-dashboard{

background:linear-gradient(135deg,#0f766e,#14b8a6);

color:white;

padding:30px;

border-radius:25px;

display:flex;

justify-content:space-between;

align-items:center;

box-shadow:0 15px 35px rgba(0,0,0,.15);

}

</style>

<?php

$this->registerJs(<<<JS

function refreshDashboard(){

    $.get('index.php?r=doctor-dashboard/refresh-queue',function(data){

        $('#queue-table').html(data);

    });

    $.get('index.php?r=doctor-dashboard/refresh-statistics',function(data){

        $('#statistics').html(data);

    });

}

setInterval(refreshDashboard,5000);

function updateClock(){

    const now=new Date();

    $('#clock').text(
        now.toLocaleTimeString()
    );

    $('#today').text(
        now.toDateString()
    );

}

setInterval(updateClock,1000);

updateClock();

JS);

?>
<script>

function updateClock(){

const now=new Date();

document.getElementById("clock").innerHTML=
now.toLocaleTimeString();

document.getElementById("today").innerHTML=
now.toDateString();

}

setInterval(updateClock,1000);

updateClock();

</script>