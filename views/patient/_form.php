<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Patient $model */
/** @var yii\widgets\ActiveForm $form */

?>

<div class="patient-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'name')->textInput([
        'maxlength' => true,
        'placeholder' => 'Enter patient name'
    ]) ?>

    <?= $form->field($model, 'age')->textInput([
        'placeholder' => 'Enter age'
    ]) ?>

    <?= $form->field($model, 'gender')->dropDownList([
        'Male' => 'Male',
        'Female' => 'Female',
    ], [
        'prompt' => 'Select Gender'
    ]) ?>

    <?= $form->field($model, 'phone')->textInput([
        'maxlength' => true,
        'placeholder' => 'Enter phone number'
    ]) ?>

    <?php // Ondoa field hii kama created_at inawekwa automatically kwenye database ?>
    <?php // echo $form->field($model, 'created_at')->textInput() ?>

    <div class="form-group mt-4 d-flex justify-content-end gap-2">

        <?= Html::button('Cancel', [
            'class' => 'btn btn-secondary',
            'data-bs-dismiss' => 'modal',
        ]) ?>

        <?= Html::submitButton('Save', [
            'class' => 'btn btn-success',
        ]) ?>

    </div>

    <?php ActiveForm::end(); ?>

</div>