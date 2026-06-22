<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\Breadcrumbs;
use app\widgets\Alert;

$this->beginPage();
?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= Html::encode($this->title) ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>

        body{
            background:#f4f6f9;
        }

        /* SIDEBAR */

      .sidebar{
    position:fixed;
    top:0;
    left:0;
    width:260px;
    height:100vh;
    background:#1E293B;
    color:#fff;
    display:flex;
    flex-direction:column;
}

      .sidebar .brand{
    padding:22px;
    font-size:22px;
    font-weight:700;
    text-align:center;
    border-bottom:1px solid rgba(255,255,255,.12);
}

       .sidebar a{
    display:block;
    padding:13px 22px;
    color:#cbd5e1;
    text-decoration:none;
    transition:.25s;
    border-left:3px solid transparent;
}

.sidebar a:hover{
    color:#fff;
    background:#334155;
    border-left:3px solid #38bdf8;
    padding-left:28px;
}

     .section{
    padding:18px 22px 8px;
    font-size:11px;
    font-weight:700;
    letter-spacing:1px;
    color:#94A3B8;
    text-transform:uppercase;
}

        /* MAIN */

        .main{
            margin-left:260px;
            padding:20px;
        }

        /* TOPBAR */

        .topbar{
            background:white;
            border-radius:10px;
            padding:15px 20px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:20px;
            box-shadow:0 2px 10px rgba(0,0,0,.05);
        }

        .sidebar-menu{
    flex:1;
}
.sidebar-footer{
    margin-top:auto;
    border-top:1px solid rgba(255,255,255,.12);
    padding-top:20px;
}

    </style>

    <?php $this->head(); ?>

</head>

<body>

<?php $this->beginBody(); ?>

<div class="sidebar">

    <div class="brand">
         Smart Queue
    </div>
    <div class="sidebar-menu">

    <div class="section">
        Doctor Panel
    </div>

    <a href="<?= Url::to(['/doctor-dashboard/index']) ?>">
        <i class="bi bi-speedometer2"></i>
        Dashboard
    </a>

    <a href="<?= Url::to(['/queue/index']) ?>">
        <i class="bi bi-list-check"></i>
        My Queue
    </a>

    <a href="<?= Url::to(['/doctor-dashboard/index']) ?>">
        <i class="bi bi-person-lines-fill"></i>
        My Patients
    </a>

    <a href="<?= Url::to(['/doctor-dashboard/index']) ?>">
        <i class="bi bi-clock-history"></i>
        History
    </a>

    <div class="section">
        Account
    </div>
     </div>
    <div class="sidebar-footer px-3 pb-3">

        <?= Html::beginForm(['/site/logout'],'post') ?>

        <?= Html::submitButton(
            '<i class="bi bi-box-arrow-right"></i> Logout',
            [
                'class'=>'btn btn-outline-light w-100'
            ]
        ) ?>

        <?= Html::endForm() ?>

    </div>

</div>

<div class="main">

    <div class="topbar">

        <h5 class="mb-0">
             Doctor Dashboard
        </h5>

        <div>

            Welcome,

            <strong>
                <?= Yii::$app->user->identity->username ?>
            </strong>

        </div>

    </div>

    <?= Breadcrumbs::widget([
        'links'=>$this->params['breadcrumbs'] ?? [],
    ]) ?>

    <?= Alert::widget() ?>

    <?= $content ?>

</div>

<?php $this->endBody(); ?>

</body>
</html>

<?php $this->endPage(); ?>