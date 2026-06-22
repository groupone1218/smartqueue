<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\Patient;
use app\models\Doctor;

/** @var yii\web\View $this */
/** @var app\models\Queue $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="queue-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'patient_id')
    ->dropDownList(
        ArrayHelper::map(
            Patient::find()->all(),
            'id',
            'name'
        ),
        ['prompt' => 'Select Patient']
    )
?>

<?= $form->field($model, 'doctor_id')
    ->dropDownList(
        ArrayHelper::map(
            Doctor::find()->all(),
            'id',
            'name'
        ),
        ['prompt' => 'Select Doctor']
    )
?>

    



    

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
