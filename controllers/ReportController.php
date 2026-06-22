<?php

namespace app\controllers;

use yii\web\Controller;
use app\models\Queue;
use app\models\Doctor;
use Yii;
use yii\db\Expression;
use yii\filters\AccessControl;
use yii\db\Query;

class ReportController extends Controller
{  public $layout = 'admin';
    public function actionIndex()
    {
        // Today timestamps
        $start = strtotime(date('Y-m-d 00:00:00'));
$end = strtotime(date('Y-m-d 23:59:59'));

$total = Queue::find()
    ->where(['between', 'created_at', $start, $end])
    ->count();

$served = Queue::find()->where(['status' => 'served'])
    ->andWhere(['between', 'created_at', $start, $end])
    ->count();

$waiting = Queue::find()->where(['status' => 'waiting'])
    ->andWhere(['between', 'created_at', $start, $end])
    ->count();

$called = Queue::find()->where(['status' => 'called'])
    ->andWhere(['between', 'created_at', $start, $end])
    ->count();
        // Doctor performance
        $doctorStats = Doctor::find()->all();
                // Daily queue trend (last 7 days)
$trend = Queue::find()
    ->select([
        'date' => new Expression('DATE(FROM_UNIXTIME(created_at))'),
        'total' => new Expression('COUNT(*)')
    ])
    ->where(['>=', 'created_at', strtotime('-7 days')])
    ->groupBy(new Expression('DATE(FROM_UNIXTIME(created_at))'))
    ->orderBy(['date' => SORT_ASC])
    ->asArray()
    ->all();
$doctorStats = \app\models\Doctor::find()->all();
      

return $this->render('index', [
    'total' => $total,
    'served' => $served,
    'waiting' => $waiting,
    'called' => $called,
    'trend' => $trend,
    'doctorStats' => $doctorStats
]);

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
                        return Yii::$app->user->identity->role === 'admin';
                    }
                ],
            ],
        ],
    ];
}
}