<?php

namespace app\controllers;

use yii\web\Controller;
use yii\web\Response;

class ApiController extends Controller
{
    public $enableCsrfValidation = false;

    public function actionQueues()
    {
        \Yii::$app->response->format = Response::FORMAT_JSON;

        return [
            'success' => true,
            'message' => 'API Working Successfully'
        ];
    }
}