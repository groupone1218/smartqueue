<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;

$this->title = 'Receptionist Dashboard';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receptionist Dashboard | SmartQueue</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        }

        body {
            background: #f0f4f9;
            padding: 2rem 0 3rem 0;
        }

        /* Container styling */
        .dashboard-container {
            max-width: 700px;
            margin: 0 auto;
            padding: 0 1rem;
        }

        /* Hero header - rangi ya kijani/teal kutoka code ya pili */
        .hero-dashboard {
            background: linear-gradient(135deg, #0f6b5e 0%, #1a8a74 100%);
            border-radius: 28px;
            padding: 1.8rem 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 12px 28px -8px rgba(0, 0, 0, 0.12);
            color: white;
        }

        .hero-dashboard h1 {
            font-weight: 700;
            font-size: 1.8rem;
            margin-bottom: 0.3rem;
        }

        .hero-dashboard p {
            opacity: 0.9;
            margin-bottom: 0;
            font-size: 0.9rem;
        }

        /* Form card - inaiga muundo wa payment plan card */
        .form-card {
            background: white;
            border-radius: 24px;
            padding: 2rem;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.05);
            border: 1px solid #eef2f8;
        }

        /* Form field styling */
        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            font-weight: 600;
            font-size: 0.85rem;
            color: #1f3e48;
            margin-bottom: 0.5rem;
            display: block;
        }

        .form-group label i {
            margin-right: 0.5rem;
            color: #1a6b5e;
        }

        /* Input fields styling */
        .form-control {
            border-radius: 14px;
            border: 1px solid #e2e8f0;
            padding: 0.75rem 1rem;
            font-size: 0.9rem;
            transition: all 0.2s;
            background: #ffffff;
        }

        .form-control:focus {
            border-color: #1a8a74;
            box-shadow: 0 0 0 3px rgba(26, 138, 116, 0.1);
            outline: none;
        }

        /* Select dropdown styling */
        select.form-control {
            cursor: pointer;
            appearance: none;
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="%235a6e85" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg>');
            background-repeat: no-repeat;
            background-position: right 1rem center;
        }

        /* Alert styling */
        .alert-custom {
            border-radius: 16px;
            padding: 1rem 1.2rem;
            margin-bottom: 1.5rem;
            border: none;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .alert-success-custom {
            background: #d1fae5;
            color: #065f46;
            border-left: 4px solid #10b981;
        }

        .alert-success-custom i {
            font-size: 1.2rem;
        }

        /* Submit button styling */
        .btn-submit {
            background: linear-gradient(135deg, #0f6b5e 0%, #1a8a74 100%);
            border: none;
            border-radius: 40px;
            padding: 0.85rem 1.8rem;
            font-weight: 600;
            font-size: 0.9rem;
            width: 100%;
            transition: all 0.2s;
            color: white;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(15, 107, 94, 0.3);
            background: linear-gradient(135deg, #0a5a4f 0%, #147a66 100%);
        }

        .btn-submit i {
            margin-right: 0.5rem;
        }

        /* Footer */
        .footer-note {
            text-align: center;
            margin-top: 2rem;
            padding-top: 1rem;
            border-top: 1px solid #e2e8f0;
            font-size: 0.7rem;
            color: #8ba0bc;
        }

        /* Required field star */
        .required-field:after {
            content: " *";
            color: #e53e3e;
        }

        /* Help block styling */
        .help-block {
            font-size: 0.7rem;
            margin-top: 0.3rem;
            color: #e53e3e;
        }
    </style>
</head>
<body>

<div class="dashboard-container">

    <!-- HERO - rangi ya kijani/teal kama code ya pili -->
    <div class="hero-dashboard">
        <h1><i class="fas fa-clinic-medical me-2"></i> Receptionist Dashboard</h1>
        <p><i class="fas fa-user-plus me-1"></i> Register new patients • Assign doctors • Manage queue</p>
    </div>

    <!-- SUCCESS MESSAGE - styling imeboreshwa -->
    <?php if (Yii::$app->session->hasFlash('success')): ?>
        <div class="alert-custom alert-success-custom">
            <i class="fas fa-check-circle fa-lg"></i>
            <strong>Success!</strong> <?= Yii::$app->session->getFlash('success') ?>
        </div>
    <?php endif; ?>

    <!-- FORM CARD - muundo kama payment plan card -->
    <div class="form-card">
        <?php $form = ActiveForm::begin([
            'options' => [
                'class' => 'patient-registration-form'
            ]
        ]); ?>

        <!-- Name field -->
        <div class="form-group">
            <?= $form->field($model, 'name', [
                'labelOptions' => ['class' => 'required-field'],
                'inputOptions' => [
                    'class' => 'form-control',
                    'placeholder' => 'Enter patient full name'
                ]
            ])->textInput()->label('<i class="fas fa-user"></i> Full Name') ?>
        </div>

        <!-- Age field -->
        <div class="form-group">
            <?= $form->field($model, 'age', [
                'inputOptions' => [
                    'class' => 'form-control',
                    'placeholder' => 'Enter patient age',
                    'type' => 'number'
                ]
            ])->textInput()->label('<i class="fas fa-calendar-alt"></i> Age') ?>
        </div>

        <!-- Gender dropdown -->
        <div class="form-group">
            <?= $form->field($model, 'gender', [
                'inputOptions' => [
                    'class' => 'form-control'
                ]
            ])->dropDownList([
                'Male' => 'Male',
                'Female' => 'Female'
            ])->label('<i class="fas fa-venus-mars"></i> Gender') ?>
        </div>

        <!-- Phone field -->
        <div class="form-group">
            <?= $form->field($model, 'phone', [
                'inputOptions' => [
                    'class' => 'form-control',
                    'placeholder' => 'Enter phone number'
                ]
            ])->textInput()->label('<i class="fas fa-phone-alt"></i> Phone Number') ?>
        </div>

        <!-- Doctor dropdown -->
        <div class="form-group">
            <?= $form->field($model, 'doctor_id', [
                'inputOptions' => [
                    'class' => 'form-control'
                ]
            ])->dropDownList(
                ArrayHelper::map($doctors, 'id', 'name'),
                ['prompt' => '-- Select Doctor --']
            )->label('<i class="fas fa-user-md"></i> Assign Doctor') ?>
        </div>

        <!-- Submit button -->
        <div class="form-group" style="margin-top: 1.8rem;">
            <?= Html::submitButton(
                '<i class="fas fa-save me-2"></i> Register Patient',
                ['class' => 'btn-submit']
            ) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>

    <!-- Footer -->
    <div class="footer-note">
        <i class="fas fa-microphone-alt me-1"></i> SmartQueue Hospital System • Receptionist Portal • 
        <strong>Register new patients to queue</strong>
    </div>

</div>

<!-- Bootstrap JS (optional for better interactions) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>