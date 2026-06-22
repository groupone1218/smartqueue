<?php

namespace app\controllers;

use yii\web\Controller;
use app\models\Patient;
use app\models\Doctor;
use app\models\Queue;

class AdminController extends Controller
{public $layout = 'admin';


    public function actionIndex()
{
    $patients = Patient::find()->count();
    $doctors = Doctor::find()->count();
    $queue = Queue::find()->count();

    $waiting = Queue::find()->where(['status' => 'waiting'])->count();

    $latestQueue = Queue::find()
        ->orderBy(['id' => SORT_DESC])
        ->limit(5)
        ->all();

    return $this->render('index', [
        'patients' => $patients,
        'doctors' => $doctors,
        'queue' => $queue,
        'waiting' => $waiting,
        'latestQueue' => $latestQueue
    ]);
}
}