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

                [
                    'class' => ActionColumn::class,
                    'urlCreator' => function ($action, Patient $model) {
                        return Url::toRoute([$action, 'id' => $model->id]);
                    },
                    'contentOptions' => [
                        'style' => 'width:120px;',
                    ],
                ],