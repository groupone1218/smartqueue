<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use app\models\ReceptionForm;
use app\models\Patient;
use app\models\Doctor;
use app\models\Queue;

class ReceptionistController extends Controller
{
    public $layout = 'reception';

    public function actionDashboard()
{
    return $this->render('dashboard');
}
    public function actionIndex()
    {

    
        $model = new ReceptionForm();

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {

            // Save Patient
            $patient = new Patient();
            $patient->name = $model->name;
            $patient->age = $model->age;
            $patient->gender = $model->gender;
            $patient->phone = $model->phone;
            $patient->created_at = time();

            if ($patient->save()) {

                // Create Queue
                $queue = new Queue();
                $queue->patient_id = $patient->id;
                $queue->doctor_id = $model->doctor_id;

                $queue->save();

                Yii::$app->session->setFlash(
                    'success',
                    'Patient Registered. Token: ' . $queue->token_number
                );

                return $this->refresh();
            }
        }

        $doctors = Doctor::find()
            ->where(['status' => 'available'])
            ->all();

        return $this->render('index', [
            'model' => $model,
            'doctors' => $doctors
        ]);
    }
}