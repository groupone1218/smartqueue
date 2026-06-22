<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use app\models\Queue;

class DisplayController extends Controller
{
    public $layout = false;
    public function actionIndex()
    {
        
        $nowServing = Queue::find()
            ->where(['status' => 'called'])
            ->orderBy(['id' => SORT_DESC])
            ->one();

        $waiting = Queue::find()
            ->where(['status' => 'waiting'])
            ->orderBy(['id' => SORT_ASC])
            ->all();

        return $this->render('index', [
            'nowServing' => $nowServing,
            'waiting' => $waiting
        ]);
    }

    public function actionApi()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $nowServing = Queue::find()
            ->where(['status' => 'called'])
            ->orderBy(['id' => SORT_DESC])
            ->one();

        $waiting = Queue::find()
            ->where(['status' => 'waiting'])
            ->orderBy(['id' => SORT_ASC])
            ->all();

        return [
            'current_token' => $nowServing->token_number ?? null,
            'current_id' => $nowServing->id ?? null,
            'waiting' => array_map(function ($q) {
                return [
                    'id' => $q->id,
                    'token' => $q->token_number
                ];
            }, $waiting),
        ];
    }
}