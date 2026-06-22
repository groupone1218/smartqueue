<?php

use app\models\Patient;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\bootstrap5\Modal;

/** @var yii\web\View $this */
/** @var app\models\PatientSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */


?>

<style>
.patient-header{
    background: linear-gradient(135deg,#0d6efd,#0dcaf0);
    color:#fff;
    border-radius:15px;
    padding:25px;
    margin-bottom:20px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.patient-card{
    background:#fff;
    border-radius:15px;
    box-shadow:0 4px 20px rgba(0,0,0,.08);
    padding:20px;
}

.btn-add{
    border-radius:10px;
    padding:10px 20px;
    font-weight:600;
}

.table{
    margin-bottom:0;
}

.table thead{
    background:#f8f9fa;
}

.table-hover tbody tr:hover{
    background:#eef6ff;
    transition:.2s;
}

.summary{
    margin-bottom:15px;
    font-weight:500;
}

.pagination{
    margin-top:15px;
}
</style>

<div class="patient-index">

    <!-- Header -->
    <div class="patient-header">

        <div>
            <h2 class="mb-1">
                <i class="bi bi-people-fill"></i> Patients
            </h2>
            <small>Manage hospital patients quickly and efficiently.</small>
        </div>

        <div>
            <?= Html::button(
                '<i class="bi bi-person-plus-fill"></i> Add Patient',
                [
                    'value' => Url::to(['patient/create']),
                    'class' => 'btn btn-light btn-add',
                    'id' => 'createPatientBtn'
                ]
            ) ?>
        </div>

    </div>

    <!-- Patient Card -->
    <div class="patient-card">

        <!-- Search Form -->
        <?= $this->render('_search', [
            'model' => $searchModel,
        ]) ?>

        <!-- Patients Table -->
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'filterModel' => null, // Tunatumia custom search form
            'tableOptions' => [
                'class' => 'table table-striped table-hover align-middle'
            ],
            'columns' => [

                ['class' => 'yii\grid\SerialColumn'],

                'id',
                'name',
                'age',
                'gender',
                'phone',

           [
    'class' => ActionColumn::class,
    'urlCreator' => function ($action, Patient $model) {
        return Url::to([$action, 'id' => $model->id]);
    },
    'buttons' => [

        'delete' => function ($url, $model) {

            return Html::a(
                '<span class="bi bi-trash"></span>',
                $url,
                [
                    'title' => 'Delete',
                    'class' => 'btn btn-sm btn-danger',
                    'data-confirm' => 'Are you sure you want to delete this patient?',
                    'data-method' => 'post',
                ]
            );
        },
    ],
    'contentOptions' => [
        'style' => 'width:140px',
    ],
],
            ],
        ]); ?>

    </div>

</div>

<?php

Modal::begin([
    'title' => '<i class="bi bi-person-plus-fill text-success"></i> Create Patient',
    'id' => 'patientModal',
    'size' => Modal::SIZE_LARGE,
]);

echo "<div id='patientModalContent'></div>";

Modal::end();

$this->registerJs(<<<JS
$('#createPatientBtn').click(function () {
    $('#patientModal')
        .modal('show')
        .find('#patientModalContent')
        .load($(this).attr('value'));
});
JS);
?>