<?php

namespace backend\modules\news\models;

use common\models\EventRegistrations;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * EventRegistrationsSearch represents the model behind the search form of `common\models\EventRegistrations`.
 */
class EventRegistrationsSearch extends EventRegistrations
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'event_id'], 'integer'],
            [['status'], 'safe'],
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
    public function search($params, $id, $formName = null)
    {
        $query = EventRegistrations::find()
            ->alias('er')
            ->with('eventRegitrationFormDatas')
            ->where(['er.event_id' => $id]);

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
            'id' => $this->id,
            'event_id' => $this->event_id,
            'status' => $this->status,
        ]);

        return $dataProvider;
    }
}
