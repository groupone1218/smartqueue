<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\DoctorSearch $model */

?>

<div class="doctor-search mb-4">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <!-- Search Bar -->
    <div class="input-group mb-4">

        <span class="input-group-text bg-success text-white">
            <i class="bi bi-search"></i>
        </span>

        <?= Html::activeTextInput(
            $model,
            'keyword',
            [
                'class' => 'form-control',
                'placeholder' => 'Search doctor by name or specialization...'
            ]
        ) ?>

        <?= Html::submitButton(
            '<i class="bi bi-search"></i> Search',
            [
                'class' => 'btn btn-success'
            ]
        ) ?>

    </div>

    <!-- Filter -->
    <div class="row align-items-end">

        <div class="col-md-4">

            <label class="form-label fw-bold">
                <i class="bi bi-funnel-fill text-success"></i>
                Filter by Status
            </label>

            <?= Html::activeDropDownList(
                $model,
                'status',
                [
                    '' => 'All Status',
                    'Available' => 'Available',
                    'Busy' => 'Busy',
                    'Off Duty' => 'Off Duty',
                ],
                [
                    'class' => 'form-select'
                ]
            ) ?>

        </div>

        <div class="col-md-8">

            <?= Html::a(
                '<i class="bi bi-arrow-clockwise"></i> Reset',
                ['index'],
                [
                    'class' => 'btn btn-outline-secondary mt-4'
                ]
            ) ?>

        </div>

    </div>

    <?php ActiveForm::end(); ?>

</div>