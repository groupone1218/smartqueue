<?php

namespace app\models;

use yii\base\Model;

class ReceptionForm extends Model
{
    public $name;
    public $age;
    public $gender;
    public $phone;
    public $doctor_id;

    public function rules()
    {
        return [
            [['name', 'age', 'gender', 'phone', 'doctor_id'], 'required'],
            [['age', 'doctor_id'], 'integer'],
            [['name', 'gender', 'phone'], 'string', 'max' => 255],
        ];
    }
}