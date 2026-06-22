<?php

namespace app\models;

use Yii;
use app\models\Patient;
use app\models\Doctor;


/**
 * This is the model class for table "queue".
 *
 * @property int $id
 * @property int $patient_id
 * @property int $doctor_id
 * @property string $token_number
 * @property string|null $status
 * @property int|null $created_at
 *
 * @property Doctor $doctor
 * @property Patient $patient
 */
class Queue extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'queue';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            
            [['status'], 'default', 'value' => 'waiting'],
           [['patient_id', 'doctor_id'], 'required'],
            [['patient_id', 'doctor_id', 'created_at'], 'integer'],
            [['token_number', 'status'], 'string', 'max' => 20],
            [['doctor_id'], 'exist', 'skipOnError' => true, 'targetClass' => Doctor::class, 'targetAttribute' => ['doctor_id' => 'id']],
            [['patient_id'], 'exist', 'skipOnError' => true, 'targetClass' => Patient::class, 'targetAttribute' => ['patient_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'patient_id' => 'Patient ID',
            'doctor_id' => 'Doctor ID',
            'token_number' => 'Token Number',
            'status' => 'Status',
            'created_at' => 'Created At',
        ];
    }

    /**
     * Gets query for [[Doctor]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDoctor()
    {
        return $this->hasOne(Doctor::class, ['id' => 'doctor_id']);
    }

    /**
     * Gets query for [[Patient]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPatient()
    {
        return $this->hasOne(Patient::class, ['id' => 'patient_id']);
    }
    public static function generateToken()
{
    $lastQueue = self::find()
        ->orderBy(['id' => SORT_DESC])
        ->one();

    if (!$lastQueue) {
        return 'A001';
    }

    $lastNumber = (int) substr($lastQueue->token_number, 1);

    return 'A' . str_pad(
        $lastNumber + 1,
        3,
        '0',
        STR_PAD_LEFT
    );
}
public function beforeSave($insert)
{
    if ($insert) {

        if ($this->created_at == null) {
            $this->created_at = time();
        }

        $this->token_number = self::generateToken();
        $this->status = 'waiting';
    }

    return parent::beforeSave($insert);
}
public function beforeValidate()
{
    if (empty($this->token_number)) {
        $this->token_number = self::generateToken();
    }

    if (empty($this->status)) {
        $this->status = 'waiting';
    }

    if (empty($this->created_at)) {
        $this->created_at = time();
    }

    return parent::beforeValidate();
}


}
