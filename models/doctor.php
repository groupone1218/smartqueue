<?php

namespace app\models;

use Yii;
use app\models\User; 
use app\models\Queue;  
                                                                                                                                                                                                     

/**
 * This is the model class for table "doctors".
 *
 * @property int $id
 * @property string $name
 * @property string $specialization
 * @property string|null $status
 * @property int|null $created_at
 */
class Doctor extends \yii\db\ActiveRecord
{

public $username;
public $password;
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'doctors';
    }

    /**
     * {@inheritdoc}
     */
public function rules()
{
    return [

        [['name', 'specialization', 'username', 'password'], 'required'],

        [['created_at', 'user_id'], 'integer'],

        [['name', 'specialization'], 'string', 'max' => 100],

        [['status'], 'string', 'max' => 20],

        [['username'], 'string', 'max' => 255],

        [['password'], 'string', 'min' => 6],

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
    'specialization' => 'Specialization',
    'status' => 'Status',
    'user_id' => 'User Account',
    'created_at' => 'Created At',
    'username' => 'Login Username',
'password' => 'Login Password',
];
    }

    public function getUser()
{
    return $this->hasOne(User::class, ['id' => 'user_id']);
}

public function getQueues()
{
    return $this->hasMany(Queue::class, ['doctor_id' => 'id']);
}

}
