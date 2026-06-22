<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\bootstrap5\ActiveForm;
$this->title = 'Smart Queue – Hospital Login';
?>

<style>
    /* Reset and center */
    html, body {
        height: 100%;
        margin: 0;
        background: linear-gradient(145deg, #f0f4ff 0%, #d9e2f0 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: 'Segoe UI', Roboto, system-ui, sans-serif;
    }

    .login-card {
        width: 100%;
        max-width: 440px;
        padding: 2.5rem 2.5rem 2rem;
        background: #ffffff;
        border-radius: 32px;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        text-align: center;
        transition: all 0.2s;
    }

    .brand {
        font-size: 30px;
        font-weight: 700;
        color: #0b2b4a;
        letter-spacing: -0.3px;
        margin-bottom: 4px;
    }
    .brand small {
        display: block;
        font-size: 15px;
        font-weight: 400;
        color: #5e6f8d;
        margin-top: 2px;
        letter-spacing: 0.2px;
    }

    /* Form fields */
    .login-card .form-floating {
        margin-bottom: 1.25rem;
    }
    .login-card .form-control {
        border-radius: 40px;
        padding: 14px 22px;
        border: 1px solid #dce3ec;
        background: #f9fbfd;
        font-size: 15px;
        height: auto;
    }
    .login-card .form-control:focus {
        border-color: #2b7aff;
        box-shadow: 0 0 0 4px rgba(43, 122, 255, 0.15);
    }
    .login-card .form-floating > label {
        padding-left: 22px;
        color: #6a7b94;
        font-weight: 500;
    }
    .login-card .form-check {
        text-align: left;
        margin: 0 0 1.5rem 0;
        padding-left: 2.2rem;
    }
    .login-card .form-check-input {
        border-radius: 4px;
        border-color: #cbd5e1;
        margin-top: 0.2rem;
    }
    .login-card .form-check-input:checked {
        background-color: #2b7aff;
        border-color: #2b7aff;
    }
    .login-card .form-check-label {
        color: #3d4e66;
        font-weight: 450;
    }

    /* Sign In button */
    .btn-primary {
        border-radius: 40px;
        padding: 14px;
        font-weight: 600;
        font-size: 16px;
        width: 100%;
        background: #1a5dff;
        border: none;
        transition: background 0.2s, transform 0.1s;
        letter-spacing: 0.5px;
    }
    .btn-primary:hover {
        background: #0f4ad0;
        transform: scale(1.01);
    }
    .btn-primary:active {
        transform: scale(0.98);
    }

    /* Demo section */
    .demo-section {
        margin-top: 28px;
        padding-top: 24px;
        border-top: 1px solid #e9edf4;
    }
    .demo-section .demo-label {
        font-size: 14px;
        color: #6a7b94;
        margin-bottom: 12px;
        font-weight: 500;
        letter-spacing: 0.3px;
    }
    .demo-section .btn {
        border-radius: 40px;
        padding: 8px 22px;
        font-weight: 500;
        font-size: 14px;
        margin: 0 6px;
        min-width: 80px;
        transition: all 0.15s;
        border: none;
    }
    .demo-section .btn-admin {
        background: #1a5dff;
        color: #fff;
    }
    .demo-section .btn-admin:hover {
        background: #0f4ad0;
    }
    .demo-section .btn-reception {
        background: #0f9d58;
        color: #fff;
    }
    .demo-section .btn-reception:hover {
        background: #0b7e45;
    }
    .demo-section .btn-doctor {
        background: #e74c3c;
        color: #fff;
    }
    .demo-section .btn-doctor:hover {
        background: #c0392b;
    }

    /* Footer */
    .footer-text {
        margin-top: 32px;
        font-size: 13px;
        color: #9aabbf;
        line-height: 1.6;
    }
    .footer-text span {
        color: #1a5dff;
        font-weight: 600;
    }

    /* Small screens */
    @media (max-width: 480px) {
        .login-card {
            padding: 1.8rem 1.5rem 1.5rem;
            border-radius: 24px;
            margin: 0 16px;
        }
        .brand {
            font-size: 26px;
        }
        .demo-section .btn {
            min-width: 60px;
            padding: 6px 14px;
            font-size: 13px;
            margin: 0 4px;
        }
    }
</style>

<div class="login-card">
    <div class="brand">
        Smart Queue
        <small>Hospital Queue Management System</small>
    </div>

    <?php $form = ActiveForm::begin([
        'id' => 'login-form',
        'layout' => 'floating',
        'fieldConfig' => [
            'template' => "{label}\n{input}\n{error}",
            'labelOptions' => ['class' => 'form-label'],
        ],
    ]); ?>

        <?= $form->field($model, 'username')
                 ->textInput(['autofocus' => true, 'placeholder' => 'Enter your username']) ?>

        <?= $form->field($model, 'password')
                 ->passwordInput(['placeholder' => 'Enter your password']) ?>

        <?= $form->field($model, 'rememberMe')->checkbox([
            'template' => '<div class="form-check">{input} {label}</div>',
            'class' => 'form-check-input',
            'labelOptions' => ['class' => 'form-check-label'],
        ]) ?>

        <?= Html::submitButton('Sign In', ['class' => 'btn btn-primary', 'name' => 'login-button']) ?>

             <div class="container-fluid py-3">

    <a href="<?= Url::to(['/site/index']) ?>"
       class="btn btn-outline-success">

        <i class="bi bi-arrow-left"></i>

        Back to Home

    </a>

</div>

    <?php ActiveForm::end(); ?>

    <!-- Quick Demo Access -->
   

    <div class="footer-text">
        &copy; 2026 Smart Queue Hospital Management <br>
        Made By <span>founder</span>
    </div>
</div>