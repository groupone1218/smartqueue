<?php

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'SmartQueue Hospital Management System';
?>

<!-- HERO SECTION -->
<section>
    <div class="container">

        <div class="row align-items-center min-vh-100">

            <!-- LEFT -->
            <div class="col-lg-6">

                <span class="hero-badge">
                    <i class="bi bi-heart-pulse-fill"></i>
                    Smart Hospital Queue System
                </span>

                <h1 class="hero-title mt-4">
                    Modern Hospital
                    <span>Queue Management</span>
                </h1>

                <p class="hero-text mt-4">
                    Reduce patient waiting time, improve hospital workflow,
                    and manage appointments efficiently through a modern
                    queue management platform built with Yii2.
                </p>

                <div class="mt-5 d-flex flex-wrap gap-3">

                    <?php if (Yii::$app->user->isGuest): ?>

                        <a href="<?= Url::to(['/site/login']) ?>"
                           class="btn btn-success btn-lg px-4">

                            <i class="bi bi-box-arrow-in-right"></i>

                            Login

                        </a>

                    <?php else: ?>

                        <a href="<?= Url::to(['/admin/index']) ?>"
                           class="btn btn-success btn-lg px-4">

                            <i class="bi bi-speedometer2"></i>

                            Dashboard

                        </a>

                    <?php endif; ?>

                    <a href="#features"
                       class="btn btn-outline-success btn-lg px-4">

                        Learn More

                    </a>

                </div>

            </div>

            <!-- RIGHT -->

            <div class="col-lg-6 text-center">

                <img
                   <img
    src="<?= Yii::getAlias('@web') ?>/images/hero/hospital-hero.png"
    class="img-fluid hero-image"
    alt="Smart Hospital">

            </div>

        </div>

    </div>

</section>
 <!-- ==========================
     LIVE STATISTICS
========================== -->

<section class="stats-section">

    <div class="container">

        <div class="text-center mb-5">

            <span class="stats-badge">
                LIVE HOSPITAL OVERVIEW
            </span>

            <h2 class="stats-title mt-3">
                Hospital Statistics
            </h2>

            <p class="stats-subtitle">
                Real-time information from the SmartQueue Management System.
            </p>

        </div>

        <div class="row g-4">

            <div class="col-lg-3 col-md-6">

                <div class="glass-card">

                    <i class="bi bi-people-fill stat-icon"></i>

                    <h2><?= $patients ?></h2>

                    <p>Registered Patients</p>

                </div>

            </div>

            <div class="col-lg-3 col-md-6">

                <div class="glass-card">

                    <i class="bi bi-person-badge-fill stat-icon"></i>

                    <h2><?= $doctors ?></h2>

                    <p>Doctors</p>

                </div>

            </div>

            <div class="col-lg-3 col-md-6">

                <div class="glass-card">

                    <i class="bi bi-ticket-perforated-fill stat-icon"></i>

                    <h2><?= $queue ?></h2>

                    <p>Total Queue</p>

                </div>

            </div>

            <div class="col-lg-3 col-md-6">

                <div class="glass-card">

                    <i class="bi bi-hourglass-split stat-icon"></i>

                    <h2><?= $waiting ?></h2>

                    <p>Waiting Queue</p>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- ==========================
     DEPARTMENTS
========================== -->

<section class="departments-section" id="departments">

    <div class="container">

        <div class="text-center mb-5">

            <span class="dept-badge">OUR DEPARTMENTS</span>

            <h2 class="dept-title mt-3">
                Hospital Services
            </h2>

            <p class="dept-subtitle">
                SmartQueue supports every major hospital department through a
                centralized queue management system.
            </p>

        </div>

        <div class="row g-4">

            <?php

            $departments = [

                ['bi bi-person-plus-fill','Reception',
                    'Patient registration and queue creation.'],

                ['bi bi-person-heart','Doctor',
                    'Patient consultation and treatment.'],

                ['bi bi-eyedropper','Laboratory',
                    'Medical tests and laboratory results.'],

                ['bi bi-capsule-pill','Pharmacy',
                    'Prescription processing and medicine dispensing.'],

                ['bi bi-credit-card-2-front-fill','Cashier',
                    'Billing, payments and receipt generation.'],

                ['bi bi-shield-lock-fill','Administration',
                    'System administration and user management.']

            ];

            foreach ($departments as $dept):

            ?>

            <div class="col-lg-4 col-md-6">

                <div class="department-card">

                    <div class="department-icon">

                        <i class="<?= $dept[0] ?>"></i>

                    </div>

                    <h4><?= $dept[1] ?></h4>

                    <p><?= $dept[2] ?></p>

                </div>

            </div>

            <?php endforeach; ?>

        </div>

    </div>

</section>
<!-- ===================================
        HOW SMARTQUEUE WORKS
==================================== -->

<section class="workflow-section" id="how-it-works">

    <div class="container">

        <div class="text-center mb-5">

            <span class="workflow-badge">
                HOW IT WORKS
            </span>

            <h2 class="workflow-title mt-3">
                Get Treatment in Four Simple Steps
            </h2>

            <p class="workflow-subtitle">
                SmartQueue simplifies the patient journey from registration
                to treatment completion.
            </p>

        </div>

        <div class="row g-4">

            <div class="col-lg-3 col-md-6">

                <div class="step-card">

                    <div class="step-number">01</div>

                    <div class="step-icon">
                        <i class="bi bi-person-plus-fill"></i>
                    </div>

                    <h5>Register</h5>

                    <p>
                        Register patient details quickly at the reception desk.
                    </p>

                </div>

            </div>

            <div class="col-lg-3 col-md-6">

                <div class="step-card">

                    <div class="step-number">02</div>

                    <div class="step-icon">
                        <i class="bi bi-ticket-perforated-fill"></i>
                    </div>

                    <h5>Get Queue Number</h5>

                    <p>
                        Automatically receive a queue ticket for the selected doctor.
                    </p>

                </div>

            </div>

            <div class="col-lg-3 col-md-6">

                <div class="step-card">

                    <div class="step-number">03</div>

                    <div class="step-icon">
                        <i class="bi bi-person-heart"></i>
                    </div>

                    <h5>Doctor Consultation</h5>

                    <p>
                        Wait for your turn and receive consultation from the doctor.
                    </p>

                </div>

            </div>

            <div class="col-lg-3 col-md-6">

                <div class="step-card">

                    <div class="step-number">04</div>

                    <div class="step-icon">
                        <i class="bi bi-check-circle-fill"></i>
                    </div>

                    <h5>Treatment Complete</h5>

                    <p>
                        Finish your visit and proceed with medication or payment if needed.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>
<!-- ===================================
        CALL TO ACTION
==================================== -->

<section class="cta-section">

    <div class="container">

        <div class="cta-box">

            <span class="cta-badge">
                SMARTQUEUE
            </span>

            <h2 class="mt-4">
                Ready to Improve Your Hospital Workflow?
            </h2>

            <p class="mt-3">
                Join modern hospitals using SmartQueue to reduce waiting time,
                improve patient experience, and simplify daily operations.
            </p>

            <div class="mt-4">

                <?php if (Yii::$app->user->isGuest): ?>

                    <a href="<?= \yii\helpers\Url::to(['/site/login']) ?>"
                       class="btn btn-light btn-lg px-5">

                        <i class="bi bi-box-arrow-in-right"></i>

                        Login to SmartQueue

                    </a>

                <?php else: ?>

                    <a href="<?= \yii\helpers\Url::to(['/admin/index']) ?>"
                       class="btn btn-light btn-lg px-5">

                        <i class="bi bi-speedometer2"></i>

                        Go to Dashboard

                    </a>

                <?php endif; ?>

            </div>

        </div>

    </div>

</section>

<style>

.hero-section{

    background:
    linear-gradient(135deg,#f8fafc 0%,#eef8f7 100%);

}

.hero-badge{

    display:inline-block;

    background:#d1fae5;

    color:#0f766e;

    padding:10px 18px;

    border-radius:50px;

    font-weight:600;

}

.hero-title{

    font-size:60px;

    font-weight:800;

    color:#0f172a;

    line-height:1.2;

}

.hero-title span{

    color:#0f766e;

}

.hero-text{

    font-size:18px;

    color:#64748b;

    max-width:540px;

    line-height:1.8;

}

.hero-image{

    max-width:90%;

    animation:float 4s ease-in-out infinite;

}

@keyframes float{

0%{

transform:translateY(0px);

}

50%{

transform:translateY(-15px);

}

100%{

transform:translateY(0px);

}

}

@media(max-width:991px){

.hero-section{

padding:80px 0;

text-align:center;

}

.hero-title{

font-size:42px;

}

.hero-text{

margin:auto;

}

}
.stats-section{

    background:#ffffff;

}

.stat-card{

    background:#fff;

    border-radius:22px;

    padding:35px;

    text-align:center;

    box-shadow:0 10px 25px rgba(15,23,42,.06);

    transition:.35s;

    border:1px solid #eef2f7;

}

.stat-card:hover{

    transform:translateY(-8px);

    box-shadow:0 20px 35px rgba(15,23,42,.12);

}

.icon{

    width:70px;

    height:70px;

    margin:auto;

    border-radius:50%;

    display:flex;

    align-items:center;

    justify-content:center;

    color:white;

    font-size:28px;

    margin-bottom:20px;

}

.stat-card h2{

    font-size:42px;

    font-weight:800;

    color:#0f172a;

}

.stat-card p{

    color:#64748b;

    font-size:16px;

    margin:0;

}
/*==========================
STATISTICS
==========================*/

.stats-section{

    padding:90px 0;

    background:linear-gradient(135deg,#0f6b5e,#1a8a74);

}

.stats-badge{

    background:rgba(255,255,255,.15);

    color:#fff;

    padding:10px 18px;

    border-radius:30px;

    font-size:14px;

    letter-spacing:1px;

}

.stats-title{

    color:#fff;

    font-size:42px;

    font-weight:800;

}

.stats-subtitle{

    color:#d9f5ef;

    max-width:600px;

    margin:auto;

}

.glass-card{

    background:rgba(255,255,255,.10);

    backdrop-filter:blur(15px);

    border:1px solid rgba(255,255,255,.15);

    border-radius:24px;

    padding:35px;

    text-align:center;

    transition:.35s;

}

.glass-card:hover{

    transform:translateY(-10px);

    background:rgba(255,255,255,.16);

}

.stat-icon{

    font-size:42px;

    color:#fff;

    margin-bottom:20px;

}

.glass-card h2{

    color:#fff;

    font-size:42px;

    font-weight:800;

}

.glass-card p{

    color:#e7fffb;

    margin:0;

}
/*==========================
DEPARTMENTS
==========================*/

.departments-section{

    padding:100px 0;

    background:#f8fafc;

}

.dept-badge{

    background:#dcfce7;

    color:#0f766e;

    padding:10px 18px;

    border-radius:30px;

    font-size:14px;

    font-weight:600;

}

.dept-title{

    font-size:42px;

    font-weight:800;

    color:#0f172a;

}

.dept-subtitle{

    color:#64748b;

    max-width:650px;

    margin:auto;

}

.department-card{

    background:#fff;

    border-radius:22px;

    padding:35px;

    text-align:center;

    transition:.35s;

    border:1px solid #edf2f7;

    box-shadow:0 8px 25px rgba(15,23,42,.05);

    height:100%;

}

.department-card:hover{

    transform:translateY(-8px);

    box-shadow:0 20px 40px rgba(15,23,42,.12);

}

.department-icon{

    width:80px;

    height:80px;

    margin:auto;

    margin-bottom:20px;

    border-radius:50%;

    background:linear-gradient(135deg,#0f6b5e,#1a8a74);

    display:flex;

    align-items:center;

    justify-content:center;

}

.department-icon i{

    color:#fff;

    font-size:34px;

}

.department-card h4{

    font-weight:700;

    margin-bottom:15px;

    color:#0f172a;

}

.department-card p{

    color:#64748b;

    margin:0;

    line-height:1.7;

}
/*==========================
HOW IT WORKS
==========================*/

.workflow-section{

    padding:100px 0;

    background:#ffffff;

}

.workflow-badge{

    background:#dcfce7;

    color:#0f766e;

    padding:10px 18px;

    border-radius:30px;

    font-size:14px;

    font-weight:600;

}

.workflow-title{

    font-size:42px;

    font-weight:800;

    color:#0f172a;

}

.workflow-subtitle{

    color:#64748b;

    max-width:650px;

    margin:auto;

}

.step-card{

    position:relative;

    background:#fff;

    border-radius:24px;

    padding:35px;

    text-align:center;

    border:1px solid #edf2f7;

    box-shadow:0 8px 25px rgba(15,23,42,.05);

    transition:.35s;

    height:100%;

}

.step-card:hover{

    transform:translateY(-8px);

    box-shadow:0 18px 35px rgba(15,23,42,.12);

}

.step-number{

    position:absolute;

    top:18px;

    right:22px;

    font-size:18px;

    font-weight:800;

    color:#cbd5e1;

}

.step-icon{

    width:80px;

    height:80px;

    margin:auto;

    margin-bottom:20px;

    border-radius:50%;

    display:flex;

    align-items:center;

    justify-content:center;

    background:linear-gradient(135deg,#0f6b5e,#1a8a74);

}

.step-icon i{

    color:#fff;

    font-size:34px;

}

.step-card h5{

    font-weight:700;

    margin-bottom:15px;

}

.step-card p{

    color:#64748b;

    line-height:1.7;

    margin:0;

}
/*==========================
CALL TO ACTION
==========================*/

.cta-section{

    padding:100px 0;

    background:#f8fafc;

}

.cta-box{

    background:linear-gradient(135deg,#0f6b5e,#1a8a74);

    border-radius:30px;

    padding:70px 40px;

    text-align:center;

    color:#fff;

    box-shadow:0 20px 45px rgba(15,107,94,.25);

}

.cta-badge{

    background:rgba(255,255,255,.18);

    padding:10px 18px;

    border-radius:30px;

    font-size:14px;

    letter-spacing:1px;

}

.cta-box h2{

    font-size:42px;

    font-weight:800;

}

.cta-box p{

    max-width:700px;

    margin:auto;

    color:#e8fffb;

    line-height:1.8;

    font-size:18px;

}

.cta-box .btn{

    border-radius:50px;

    font-weight:700;

    padding-top:14px;

    padding-bottom:14px;

    transition:.3s;

}

.cta-box .btn:hover{

    transform:translateY(-3px);

}

</style>