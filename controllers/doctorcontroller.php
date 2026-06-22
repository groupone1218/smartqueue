<?php

namespace app\controllers;

use Yii;
use app\models\Doctor;
use app\models\DoctorSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\models\User;

/**
 * DoctorController implements the CRUD actions for Doctor model.
 */
class DoctorController extends Controller
{
    public $layout = 'admin';
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                'verbs' => [
                    'class' => VerbFilter::className(),
                    'actions' => [
                        'delete' => ['POST'],
                    ],
                ],
            ]
        );
    }

    /**
     * Lists all Doctor models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new DoctorSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);

    }
    public function actionDashboard()
{
   return $this->redirect(['doctor']);
}

    /**
     * Displays a single Doctor model.
     * @param int $id ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new Doctor model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */




public function actionCreate()
{
    $model = new Doctor();

    if ($model->load(Yii::$app->request->post())) {

        // STEP 1: generate username
        $baseUsername = strtolower(str_replace(' ', '', trim($model->username)));
$username = $baseUsername;
$i = 1;

while (User::find()->where(['username' => $username])->exists()) {
    $username = $baseUsername . $i;
    $i++;
}

$model->username = $username;

        // STEP 2: validate doctor model
        if (!$model->validate()) {
            return $this->renderAjax('_form', [
                'model' => $model,
            ]);
        }

        $transaction = Yii::$app->db->beginTransaction();

        try {

            // STEP 3: create user
            $user = new User();
            $user->username = $model->username;

            if (empty($model->password)) {
                throw new \Exception("Password is required");
            }

            $user->password_hash = Yii::$app->security->generatePasswordHash($model->password);
            $user->auth_key = Yii::$app->security->generateRandomString();
            $user->role = 'doctor';
            $user->status = 10;
            $user->created_at = time();

            if (!$user->save()) {
                throw new \Exception(implode("<br>", $user->getFirstErrors()));
            }

            // STEP 4: link doctor
            $model->user_id = $user->id;
            $model->created_at = time();

            if (!$model->save()) {
                throw new \Exception(implode("<br>", $model->getFirstErrors()));
            }

            $transaction->commit();

Yii::$app->session->setFlash('success', 'Doctor created successfully.');

if (Yii::$app->request->isAjax) {
    return $this->asJson([
        'success' => true,
    ]);
}

return $this->redirect(['index']);

        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::$app->session->setFlash('error', $e->getMessage());
        }
    }

    return $this->renderAjax('_form', [
        'model' => $model,
    ]);
}
    /**
     * Updates an existing Doctor model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
  public function actionUpdate($id)
{
   $model = $this->findModel($id);

$user = $model->user;

// Kama doctor hana login account, tengeneza moja
if ($user === null) {

    $user = new User();
    $user->username = $this->generateUsername($model->name);
    $user->password_hash = Yii::$app->security
        ->generatePasswordHash('123456');
    $user->auth_key = Yii::$app->security
        ->generateRandomString();
    $user->role = 'doctor';
    $user->status = 10;
    $user->created_at = time();

    if ($user->save()) {

        $model->user_id = $user->id;
        $model->save(false);

    }

}

$model->username = $user->username;$model = $this->findModel($id);

$user = $model->user;

// Kama doctor hana login account, tengeneza moja
if ($user === null) {

    $user = new User();
    $user->username = $this->generateUsername($model->name);
    $user->password_hash = Yii::$app->security
        ->generatePasswordHash('123456');
    $user->auth_key = Yii::$app->security
        ->generateRandomString();
    $user->role = 'doctor';
    $user->status = 10;
    $user->created_at = time();

    if ($user->save()) {

        $model->user_id = $user->id;
        $model->save(false);

    }

}

$model->username = $user->username;$model = $this->findModel($id);

$user = $model->user;

// Kama doctor hana login account, tengeneza moja
if ($user === null) {

    $user = new User();
    $user->username = $this->generateUsername($model->name);
    $user->password_hash = Yii::$app->security
        ->generatePasswordHash('123456');
    $user->auth_key = Yii::$app->security
        ->generateRandomString();
    $user->role = 'doctor';
    $user->status = 10;
    $user->created_at = time();

    if ($user->save()) {

        $model->user_id = $user->id;
        $model->save(false);

    }

}

$model->username = $user->username;

    if ($model->load(Yii::$app->request->post())) {

        $transaction = Yii::$app->db->beginTransaction();

        try {

            // Save doctor
            if (!$model->save(false)) {
                throw new \Exception('Failed to save doctor.');
            }

            // Update username
            $user->username = $model->username;

            // Update password only if entered
            if (!empty($model->password)) {
                $user->password_hash = Yii::$app->security
                    ->generatePasswordHash($model->password);
            }

            if (!$user->save()) {
                throw new \Exception('Failed to save user.');
            }

            $transaction->commit();

            Yii::$app->session->setFlash(
                'success',
                'Doctor updated successfully.'
            );

            return $this->redirect(['index']);

        } catch (\Exception $e) {

            $transaction->rollBack();

            Yii::$app->session->setFlash(
                'error',
                $e->getMessage()
            );
        }
    }

    return $this->render('update', [
        'model' => $model,
    ]);
}

    /**
     * Deletes an existing Doctor model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
public function actionDelete($id)
{
    $doctor = $this->findModel($id);

    // Usifute doctor mwenye queue
    if ($doctor->getQueues()->exists()) {

        Yii::$app->session->setFlash(
            'error',
            'This doctor cannot be deleted because they have queue records.'
        );

        return $this->redirect(['index']);
    }

    $transaction = Yii::$app->db->beginTransaction();

    try {

        // Hifadhi user kabla ya kufuta doctor
        $user = $doctor->user;

        // Futa doctor
        if (!$doctor->delete()) {
            throw new \Exception('Failed to delete doctor.');
        }

        // Futa user account kama ipo
        if ($user && !$user->delete()) {
            throw new \Exception('Failed to delete user account.');
        }

        $transaction->commit();

        Yii::$app->session->setFlash(
            'success',
            'Doctor and login account deleted successfully.'
        );

    } catch (\Exception $e) {

        $transaction->rollBack();

        Yii::$app->session->setFlash(
            'error',
            $e->getMessage()
        );
    }

    return $this->redirect(['index']);
}

    /**
     * Finds the Doctor model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return Doctor the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Doctor::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
