<?php
use yii\helpers\Html;
?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?= Html::csrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>
    <!-- Bootstrap 5 from CDN (you can also use your local assets) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Full page background and center */
        html, body {
            height: 100%;
            margin: 0;
            background: linear-gradient(135deg, #e0e7ff 0%, #f0f4ff 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .login-card {
            width: 100%;
            max-width: 420px;
            padding: 2rem 2rem 1.5rem;
            background: #ffffff;
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.12), 0 8px 24px rgba(0,0,0,0.05);
            text-align: center;
            transition: transform 0.2s;
        }
        .login-card:hover {
            transform: translateY(-2px);
        }
        .brand {
            font-size: 28px;
            font-weight: 700;
            color: #1a2b4c;
            letter-spacing: -0.5px;
        }
        .brand small {
            display: block;
            font-size: 14px;
            font-weight: 400;
            color: #6c757d;
            margin-top: 2px;
            letter-spacing: 0;
        }
        .login-card .form-control {
            border-radius: 30px;
            padding: 12px 20px;
            border: 1px solid #dce1e8;
            background: #f8fafc;
        }
        .login-card .form-control:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 4px rgba(13,110,253,0.12);
        }
        .login-card .form-floating > label {
            padding-left: 20px;
            color: #6c757d;
        }
        .btn-primary {
            border-radius: 30px;
            padding: 12px;
            font-weight: 600;
            width: 100%;
            background: #0d6efd;
            border: none;
            transition: background 0.2s;
        }
        .btn-primary:hover {
            background: #0b5ed7;
        }
        .demo-section {
            margin-top: 24px;
            padding-top: 20px;
            border-top: 1px solid #edf2f7;
        }
        .demo-section .btn {
            border-radius: 30px;
            padding: 6px 18px;
            font-weight: 500;
            font-size: 14px;
            margin: 4px 6px;
        }
        .btn-admin {
            background: #0d6efd;
            color: #fff;
        }
        .btn-reception {
            background: #198754;
            color: #fff;
        }
        .btn-doctor {
            background: #dc3545;
            color: #fff;
        }
        .footer-text {
            margin-top: 28px;
            font-size: 13px;
            color: #adb5bd;
        }
        .footer-text span {
            color: #0d6efd;
            font-weight: 500;
        }
        .form-check {
            text-align: left;
            margin: 10px 0;
        }
        .form-check-input:checked {
            background-color: #0d6efd;
            border-color: #0d6efd;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <?= $content ?>
    </div>
    <?php $this->endBody() ?>
</body>
</html>