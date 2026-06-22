<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Doctor $model */

?>

<div class="doctor-form">

    <?php $form = ActiveForm::begin(); ?>

<div class="card mb-4">
    <div class="card-header bg-primary text-white">
        <strong>Doctor Information</strong>
    </div>

    <div class="card-body">

        <?= $form->field($model, 'name')->textInput() ?>

        <?= $form->field($model, 'specialization')->textInput() ?>

        <?= $form->field($model, 'status')->dropDownList([
            'available' => 'Available',
            'busy' => 'Busy',
            'off_duty' => 'Off Duty',
        ]) ?>

    </div>
</div>

<div class="card mb-4">
    <div class="card-header bg-success text-white">
        <strong>Doctor Login Account</strong>
    </div>

    <div class="card-body">

        <?= $form->field($model, 'username')->textInput([
            'placeholder' => 'Enter login username'
        ]) ?>

        <?= $form->field($model, 'password')->passwordInput([
            'placeholder' => 'Enter login password'
        ]) ?>

    </div>
</div>

<div class="d-flex justify-content-end gap-2">
    <?= Html::button('Cancel', [
        'class' => 'btn btn-secondary',
        'data-bs-dismiss' => 'modal'
    ]) ?>

    <?= Html::submitButton('Save Doctor', [
        'class' => 'btn btn-success'
    ]) ?>
</div>

<?php ActiveForm::end(); ?>
</div>