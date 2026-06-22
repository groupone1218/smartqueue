<?php

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\VerbFilter;
use app\models\LoginForm;
use app\models\ContactForm;
use app\models\Queue;
use app\models\Doctor;
use app\models\Patient;

class SiteController extends Controller
{      public $layout = 'main';
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['logout'],
                'rules' => [
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['get', 'post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
            'captcha' => [
                'class' => 'yii\captcha\CaptchaAction',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return string
     */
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
    /**
     * Login action.
     *
     * @return Response|string
     */
public function actionLogin()
{
    // Tumia login layout pekee
    $this->layout = 'login';
$model = new LoginForm();

if ($model->load(Yii::$app->request->post()) && $model->login()) {

    $user = Yii::$app->user->identity;

    if ($user->role === 'admin') {
        return $this->redirect(['admin/index']);
    }

    if ($user->role === 'doctor') {
        return $this->redirect(['doctor-dashboard/index']);
    }

    if ($user->role === 'receptionist') {
        return $this->redirect(['receptionist/index']);
    }

    return $this->goHome();
}

$model->password = '';

return $this->render('login', [
    'model' => $model,
]);
}

    /**
     * Logout action.
     *
     * @return Response
     */
public function actionLogout()
{
    Yii::$app->user->logout();

    return $this->redirect(['site/login']);
}

    /**
     * Displays contact page.
     *
     * @return Response|string
     */
    public function actionContact()
    {
        $model = new ContactForm();
        if ($model->load(Yii::$app->request->post()) && $model->contact(Yii::$app->params['adminEmail'])) {
            Yii::$app->session->setFlash('contactFormSubmitted');

            return $this->refresh();
        }
        return $this->render('contact', [
            'model' => $model,
        ]);
    }

    /**
     * Displays about page.
     *
     * @return string
     */
    public function actionAbout()
    {
        return $this->render('about');
    }
}
