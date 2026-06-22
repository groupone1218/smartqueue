<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "patients".
 *
 * @property int $id
 * @property string $name
 * @property int $age
 * @property string $gender
 * @property string $phone
 * @property int|null $created_at
 */
class Patient extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'patients';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['created_at'], 'default', 'value' => null],
            [['name', 'age', 'gender', 'phone'], 'required'],
            [['age', 'created_at'], 'integer'],
            [['name'], 'string', 'max' => 100],
            [['gender'], 'string', 'max' => 10],
            [['phone'], 'string', 'max' => 20],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Name',
            'age' => 'Age',
            'gender' => 'Gender',
            'phone' => 'Phone',
            'created_at' => 'Created At',
        ];
    }

}
