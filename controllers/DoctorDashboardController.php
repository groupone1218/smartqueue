<?php

namespace app\controllers;

use yii\web\Controller;
use app\models\Queue;
use app\components\SmsService;
use app\models\Patient;
use Yii;
use yii\filters\AccessControl;
use app\models\Doctor;

class DoctorDashboardController extends Controller
{
    public $layout = 'doctor';

    protected function getCurrentDoctor()
{
    $doctor = Doctor::findOne([
        'user_id' => Yii::$app->user->id
    ]);

    if (!$doctor) {
        throw new \yii\web\NotFoundHttpException('Doctor profile not found.');
    }

    return $doctor;
}
public function actionIndex()
{
 
  $doctor = $this->getCurrentDoctor();
$doctorId = $doctor->id;

    $queue = Queue::find()
    ->where([
        'doctor_id' => $doctorId
    ])
    ->orderBy([
        'id' => SORT_ASC
    ])
    ->all();

    $nextPatient = Queue::find()
    ->where([
        'doctor_id' => $doctorId,
        'status' => 'waiting'
    ])
    ->orderBy([
        'id' => SORT_ASC
    ])
    ->one();

    $waiting = Queue::find()
        ->where([
            'doctor_id' => $doctorId,
            'status' => 'waiting'
        ])->count();

    $called = Queue::find()
        ->where([
            'doctor_id' => $doctorId,
            'status' => 'called'
        ])->count();

    $served = Queue::find()
        ->where([
            'doctor_id' => $doctorId,
            'status' => 'served'
        ])->count();

    $total = Queue::find()
        ->where([
            'doctor_id' => $doctorId
        ])->count();

    return $this->render('index', [
        'queue' => $queue,
        'waiting' => $waiting,
        'called' => $called,
        'served' => $served,
        'total' => $total,
        'nextPatient' => $nextPatient,
    ]);
}

public function actionCallNext($id)
{
    $model = Queue::findOne($id);

    if (!$model) {
        throw new \yii\web\NotFoundHttpException('Queue not found.');
    }

    // Ruhusu doctor aliyepangiwa tu
    $doctor = $this->getCurrentDoctor();

if ($model->doctor_id != $doctor->id) {
    throw new \yii\web\ForbiddenHttpException('Access denied.');
}
    if ($model->status == 'waiting') {

        $model->status = 'called';

        if ($model->save(false)) {

            $patient = Patient::findOne($model->patient_id);

            if ($patient && !empty($patient->phone)) {

                try {

                    $sms = new SmsService();

                    $message = "Dear {$patient->name}, your queue number {$model->token_number} has been called. Please proceed to the doctor's room.";

                    $sms->sendSms($patient->phone, $message);

                } catch (\Exception $e) {
                    Yii::error($e->getMessage());
                }
            }

            Yii::$app->session->setFlash(
                'success',
                "Patient {$model->token_number} has been called successfully."
            );

        }

    } else {

        Yii::$app->session->setFlash(
            'warning',
            'This patient cannot be called.'
        );

    }

    return $this->redirect(['index']);
}

public function actionServe($id)
{
    $model = Queue::findOne($id);

    if (!$model) {
        throw new \yii\web\NotFoundHttpException('Queue not found.');
    }

    $doctor = $this->getCurrentDoctor();

    if ($model->doctor_id != $doctor->id) {
        throw new \yii\web\ForbiddenHttpException('Access denied.');
    }

    $model->status = 'served';
    $model->save(false);

    Yii::$app->session->setFlash(
        'success',
        'Patient marked as served.'
    );

    return $this->redirect(['index']);
}

    public function behaviors()
{
    return [
        'access' => [
            'class' => AccessControl::class,
            'rules' => [
                [
                    'allow' => true,
                    'roles' => ['@'],
                    'matchCallback' => function () {
                        return Yii::$app->user->identity->role === 'doctor';
                    }
                ],
            ],
        ],
    ];
}
public function actionRefreshQueue()
{
    $doctor = $this->getCurrentDoctor();
    $doctorId = $doctor->id;

    $queue = Queue::find()
        ->where([
            'doctor_id' => $doctorId
        ])
        ->orderBy([
            'id' => SORT_ASC
        ])
        ->all();

    $nextPatient = Queue::find()
        ->where([
            'doctor_id' => $doctorId,
            'status' => 'waiting'
        ])
        ->orderBy([
            'id' => SORT_ASC
        ])
        ->one();

    return $this->renderPartial('_queueTable', [
        'queue' => $queue,
        'nextPatient' => $nextPatient,
    ]);
}
public function actionRefreshStatistics()
{
    $doctor = $this->getCurrentDoctor();
    $doctorId = $doctor->id;

    $waiting = Queue::find()
        ->where([
            'doctor_id' => $doctorId,
            'status' => 'waiting'
        ])->count();

    $called = Queue::find()
        ->where([
            'doctor_id' => $doctorId,
            'status' => 'called'
        ])->count();

    $served = Queue::find()
        ->where([
            'doctor_id' => $doctorId,
            'status' => 'served'
        ])->count();

    $total = Queue::find()
        ->where([
            'doctor_id' => $doctorId
        ])->count();

    return $this->renderPartial('_statistics', [
        'waiting' => $waiting,
        'called' => $called,
        'served' => $served,
        'total' => $total,
    ]);
}

}
