<?php

use app\assets\AppAsset;
use yii\helpers\Html;
use yii\helpers\Url;


AppAsset::register($this);

$this->beginPage();
?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <?= Html::csrfMetaTags() ?>

    <title><?= Html::encode($this->title) ?></title>

    <?php $this->head() ?>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        *{
            font-family:'Inter',sans-serif;
        }

        html{
            scroll-behavior:smooth;
        }

        body{
            margin:0;
            background:#f8fafc;
            color:#1e293b;
        }

        /* NAVBAR */
.custom-navbar{

    background:#ffffff;

    padding:18px 0;

    box-shadow:0 5px 25px rgba(15,23,42,.05);

}

.menu-btn{

    width:52px;

    height:52px;

    border-radius:14px;

    background:#f1f5f9;

    border:none;

    font-size:28px;

}

.menu-btn:hover{

    background:#e2e8f0;

}

.hospital-brand h4{

    color:#0f172a;

    font-size:28px;

    font-weight:800;

    letter-spacing:1px;

}

.hospital-brand small{

    color:#0f766e;

    font-weight:600;

}

.btn-login{

    background:#0f766e;

    color:#fff;

    border-radius:40px;

    padding:10px 28px;

    font-weight:600;

}

.btn-login:hover{

    background:#115e59;

    color:#fff;

}

.menu-link{

    display:block;

    padding:14px 10px;

    color:#334155;

    text-decoration:none;

    border-radius:12px;

    margin-bottom:8px;

    transition:.25s;

}

.menu-link:hover{

    background:#ecfdf5;

    color:#0f766e;

}

.menu-link i{

    margin-right:12px;

}
        /* FOOTER */

   /* ==========================
   FOOTER
========================== */
/* ==========================
   FOOTER
========================== */

    </style>

</head>

<body>

<?php $this->beginBody(); ?>

<!-- NAVBAR -->
<!-- ===========================
        TOP NAVBAR
============================ -->

<nav class="navbar navbar-light sticky-top custom-navbar">

    <div class="container">

        <!-- MENU BUTTON -->
        <button class="btn menu-btn"
                type="button"
                data-bs-toggle="offcanvas"
                data-bs-target="#mainMenu"
                aria-controls="mainMenu">

            <i class="bi bi-list"></i>

        </button>

        <!-- BRAND -->
        <a href="<?= Url::to(['/site/index']) ?>"
           class="hospital-brand text-center text-decoration-none">

            <h4 class="mb-0">
                <i class="bi bi-hospital-fill"></i>
                MziRaY Hospital
            </h4>

            <small>SmartQueue Management System</small>

        </a>

        <div></div>

    </div>

</nav>
<div class="offcanvas offcanvas-start"
     tabindex="-1"
     id="mainMenu">

    <div class="offcanvas-header">
        <h5>
            <i class="bi bi-hospital-fill text-success"></i>
            Mziray Hospital
        </h5>

        <button type="button"
                class="btn-close"
                data-bs-dismiss="offcanvas"></button>
    </div>

    <div class="offcanvas-body">

        <a href="<?= Url::to(['/site/index']) ?>" class="menu-link">
            <i class="bi bi-house-door-fill"></i> Home
        </a>

        <a href="#departments" class="menu-link">
            <i class="bi bi-building"></i> Departments
        </a>

        <a href="#how-it-works" class="menu-link">
            <i class="bi bi-diagram-3"></i> How It Works
        </a>

       

        <hr>

        <a href="<?= Url::to(['/site/login']) ?>" class="menu-link">
            <i class="bi bi-box-arrow-in-right"></i> Login
        </a>

    </div>

</div>
  
<!-- PAGE CONTENT -->

<main>

    <?= $content ?>

</main>

<!-- FOOTER -->
<footer class="footer">

    <div class="container">

        <div class="row">

            <!-- Hospital -->

            <div class="col-lg-5 mb-4">

                <h4 class="footer-title">
                    Mziray Hospital
                </h4>

                <p class="footer-text">
                    SmartQueue Management System
                </p>

                <p class="footer-desc">
                    Providing quality healthcare services through a modern
                    digital queue management system.
                </p>

            </div>

            <!-- Quick Links -->

            <div class="col-lg-3 mb-4">

                <h5 class="footer-heading">
                    Quick Links
                </h5>

                <ul class="footer-links">

                    <li><a href="<?= Url::to(['/site/index']) ?>">Home</a></li>

                    <li><a href="#departments">Departments</a></li>

                    <li>
                        <a href="#"
                           data-bs-toggle="modal"
                           data-bs-target="#displayModal">
                            Queue Display
                        </a>
                    </li>

                    <li><a href="<?= Url::to(['/site/login']) ?>">Login</a></li>

                </ul>

            </div>

            <!-- Contact -->

            <div class="col-lg-4">

                <h5 class="footer-heading">
                    Contact
                </h5>

                <p>
                    <i class="bi bi-geo-alt-fill"></i>
                    Mbezi Beach, Dar es Salaam
                </p>

                <p>
                    <i class="bi bi-telephone-fill"></i>
                    +255 619 012 909
                </p>

                <p>
                    <i class="bi bi-envelope-fill"></i>
                    info@mzirayhospital.co.tz
                </p>

            </div>

        </div>

        <hr>

       <div class="copyright">
    © <?= date('Y') ?> Mziray Hospital. All Rights Reserved.
</div>
    </div>

</footer>
<!-- ==========================================
        LIVE QUEUE DISPLAY MODAL
=========================================== -->

<div class="modal fade"
     id="displayModal"
     tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content border-0 shadow-lg rounded-4">

            <div class="modal-header border-0">

                <h4 class="modal-title fw-bold">

                    <i class="bi bi-tv-fill text-success"></i>

                    Live Queue Display

                </h4>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                </button>

            </div>

            <div class="modal-body text-center px-4">

                <i class="bi bi-display display-1 text-success"></i>

                <h5 class="mt-4">
                    Hospital Queue Display Screen
                </h5>

                <p class="text-muted mt-3">

                    Open the live queue display screen to monitor
                    patients currently being served.

                </p>

            </div>

            <div class="modal-footer border-0 justify-content-center">

                <button class="btn btn-light"
                        data-bs-dismiss="modal">

                    Close

                </button>

                <a href="<?= Url::to(['/display/index']) ?>"
   class="btn btn-success">

    <i class="bi bi-tv"></i>

    Open Display Screen

</a>

            </div>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<?php $this->endBody(); ?>

</body>
</html>
<?php $this->endPage(); ?>