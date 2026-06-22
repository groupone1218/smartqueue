<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

?>

<div class="mb-4">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <!-- Search Bar -->
    <div class="input-group mb-3">

        <span class="input-group-text bg-primary text-white">
            <i class="bi bi-search"></i>
        </span>

        <?= Html::activeTextInput(
            $model,
            'keyword',
            [
                'class' => 'form-control',
                'placeholder' => 'Search patient by Name or Phone...',
            ]
        ) ?>

        <?= Html::submitButton(
            '<i class="bi bi-search"></i> Search',
            [
                'class' => 'btn btn-primary'
            ]
        ) ?>

    </div>

    <!-- Filter -->
    <div class="row">

        <div class="col-md-4">

            <label class="form-label fw-bold">
                <i class="bi bi-funnel-fill text-primary"></i>
                Filter by Gender
            </label>

            <?= Html::activeDropDownList(
                $model,
                'gender',
                [
                    '' => 'All Gender',
                    'Male' => 'Male',
                    'Female' => 'Female',
                ],
                [
                    'class' => 'form-select'
                ]
            ) ?>

        </div>

        <div class="col-md-8 d-flex align-items-end">

            <?= Html::a(
                '<i class="bi bi-arrow-clockwise"></i> Reset',
                ['index'],
                ['class' => 'btn btn-outline-secondary']
            ) ?>

        </div>

    </div>

    <?php ActiveForm::end(); ?>

</div>