<?php

use app\models\Doctor;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\bootstrap5\Modal;

/** @var yii\web\View $this */
/** @var app\models\DoctorSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Doctors';
$this->params['breadcrumbs'] = [];

?>

<style>

.doctor-header{
    background:linear-gradient(135deg,#198754,#20c997);
    color:#fff;
    border-radius:15px;
    padding:25px;
    margin-bottom:20px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    flex-wrap:wrap;
    gap:15px;
}

.doctor-card{
    background:#fff;
    border-radius:15px;
    padding:20px;
    box-shadow:0 4px 20px rgba(0,0,0,.08);
}

.btn-add{
    border-radius:10px;
    padding:10px 22px;
    font-weight:600;
}

.table{
    margin-bottom:0;
}

.table thead{
    background:#f8f9fa;
}

.table-hover tbody tr:hover{
    background:#eef9f4;
}

.summary{
    margin-bottom:15px;
    font-weight:500;
}

.pagination{
    margin-top:15px;
}

</style>

<div class="doctor-index">

    <!-- Header -->
    <div class="doctor-header">

        <div>

            <h2 class="mb-1">
                <i class="bi bi-person-badge-fill"></i>
                Doctors
            </h2>

            <small>
                Manage hospital doctors and their availability.
            </small>

        </div>

        <div>

            <?= Html::button(
                '<i class="bi bi-person-plus-fill"></i> Add Doctor',
                [
                    'value' => Url::to(['doctor/create']),
                    'class' => 'btn btn-light btn-add',
                    'id' => 'createDoctorBtn'
                ]
            ) ?>

        </div>

    </div>

    <!-- Card -->
    <div class="doctor-card">

        <!-- Search -->
        <?= $this->render('_search', [
            'model' => $searchModel,
        ]) ?>

        <!-- Table -->
        <?= GridView::widget([

            'dataProvider' => $dataProvider,

            'filterModel' => null,

            'tableOptions'=>[
                'class'=>'table table-striped table-hover align-middle'
            ],

            'columns' => [

                ['class' => 'yii\grid\SerialColumn'],

                

                'name',
                [
    'label' => 'Username',
    'value' => function ($model) {
        return $model->user ? $model->user->username : '-';
    },
],

                'specialization',
                [
    'label' => 'Waiting',
    'format' => 'raw',
    'value' => function ($model) {

        $waiting = $model->getQueues()
            ->andWhere(['status' => 'waiting'])
            ->count();

        return '<span class="badge bg-primary">' . $waiting . '</span>';
    },
],

                [
                    'attribute'=>'status',

                    'format'=>'raw',

                    'value'=>function($model){

                        if($model->status=='Available'){
                            return '<span class="badge bg-success">Available</span>';
                        }

                        if($model->status=='Busy'){
                            return '<span class="badge bg-warning text-dark">Busy</span>';
                        }

                        return '<span class="badge bg-secondary">'.$model->status.'</span>';

                    }

                ],

              

                [
                    'class'=>ActionColumn::class,

                    'urlCreator'=>function($action,Doctor $model){

                        return Url::toRoute([
                            $action,
                            'id'=>$model->id
                        ]);

                    },

                    'contentOptions'=>[
                        'style'=>'width:120px'
                    ]

                ],

            ],

        ]); ?>

    </div>

</div>

<?php

Modal::begin([

    'title'=>'<i class="bi bi-person-plus-fill text-success"></i> Add Doctor',

    'id'=>'doctorModal',

    'size'=>Modal::SIZE_LARGE,

]);

echo "<div id='doctorModalContent'></div>";

Modal::end();

?>

<?php

$this->registerJs(<<<JS

$('#createDoctorBtn').click(function () {

    $('#doctorModal').modal('show');

    $('#doctorModalContent').load($(this).attr('value'));
});

$(document).on('beforeSubmit', 'form', function () {

    var form = $(this);

    $.ajax({

        url: form.attr('action'),

        type: 'post',

        data: form.serialize(),

        success: function (response) {

            if (response.success) {

                $('#doctorModal').modal('hide');

                location.reload();

            } else {

                $('#doctorModalContent').html(response);

            }

        }

    });

    return false;

});

JS);

?>