<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\Breadcrumbs;
use app\widgets\Alert;
use app\assets\AppAsset;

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

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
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

        .sidebar-menu{
    flex:1;
}

        /* MAIN */
        .main {
            margin-left: 260px;
            padding: 20px;
        }

        /* TOPBAR */
        .topbar {
            background: white;
            padding: 12px 20px;
            border-radius: 10px;
            display: flex;
            justify-content: space-between;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 20px;
        }
        .sidebar-footer{
    margin-top:auto;
    border-top:1px solid rgba(255,255,255,.12);
    padding-top:20px;
}
    </style>
<?php $this->head() ?>
</head>

<body>
<?php $this->beginBody(); ?>

<!-- SIDEBAR -->
<div class="sidebar">

    <div class="brand">SmartQueue</div>

    <div class="section">reception panel</div>
    <div class="sidebar-menu">
    <a href="<?= Url::to(['receptionist/dashboard']) ?>">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>

    <div class="section">Management</div>
    

    <a href="<?= Url::to(['/patient/index']) ?>">
        <i class="bi bi-people"></i> Patients
    </a>

    

    <a href="<?= Url::to(['/receptionist/index']) ?>">
        <i class="bi bi-plus-circle"></i> Create Queue
    </a>

    <a href="<?= Url::to(['/display/index']) ?>">
        <i class="bi bi-tv"></i> Display Screen
    </a>

    

    <div class="section">System</div>

    <!-- SAFE API LINK (avoid 404 if not created yet) -->
    <a href="<?= Url::to(['/site/index']) ?>">
        <i class="bi bi-cloud"></i> API (coming soon)
    </a>
    </div>

    <!-- LOGOUT (POST SAFE - FIX 405 ERROR) -->
    <div class="sidebar-footer px-3 pb-3">
        <?= Html::beginForm(['site/logout'], 'post') ?>

        <?= Html::submitButton(
            '<i class="bi bi-box-arrow-right"></i> Logout',
            [
                'class'=>'btn btn-outline-light w-100',
                'style' => 'border-radius:10px;'
            ]
        ) ?>

        <?= Html::endForm() ?>
    </div>

</div>

<!-- MAIN -->
<div class="main">

    <!-- TOPBAR -->
    <div class="topbar">
        <div><strong>Hospital Management Dashboard</strong></div>

        <div>
            <?php if (!Yii::$app->user->isGuest): ?>
                👤 <?= Yii::$app->user->identity->username ?>
            <?php else: ?>
                Guest
            <?php endif; ?>
        </div>
    </div>

    <!-- CONTENT -->
    <?= Breadcrumbs::widget([
        'links' => $this->params['breadcrumbs'] ?? [],
    ]) ?>

    <?= Alert::widget() ?>

    <?= $content ?>

</div>

<?php $this->endBody(); ?>
</body>
</html>
<?php $this->endPage(); ?>