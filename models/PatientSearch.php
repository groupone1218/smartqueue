<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Patient;

/**
 * PatientSearch represents the model behind the search form of `app\models\Patient`.
 */
class PatientSearch extends Patient
{
    public $keyword;
    /**public $keyword;
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'age', 'created_at'], 'integer'],
            [['name', 'gender', 'phone'], 'safe'],
            [['keyword', 'gender'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     * @param string|null $formName Form name to be used into `->load()` method.
     *
     * @return ActiveDataProvider
     */
    public function search($params, $formName = null)
    {
        $query = Patient::find();

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params, $formName);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
$query->andFilterWhere([
    'age' => $this->age,
]);

$query->andFilterWhere(['gender' => $this->gender]);

$query->andFilterWhere([
    'or',
    ['like', 'name', $this->keyword],
    ['like', 'phone', $this->keyword],
]);

        return $dataProvider;
    }
}
