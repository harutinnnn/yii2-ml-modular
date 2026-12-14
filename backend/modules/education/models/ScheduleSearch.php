<?php

namespace backend\modules\education\models;

use common\models\Schedule;
use yii\base\Model;
use yii\data\ActiveDataProvider;

class ScheduleSearch extends Schedule
{
    public $title;

    public function rules(): array
    {
        return [
            [['id', 'status', 'faculty_id', 'chair_id'], 'integer'],
            [['title', 'year'], 'safe'],
        ];
    }

    public function scenarios(): array
    {
        return Model::scenarios();
    }

    public function search(array $params): ActiveDataProvider
    {
        $query = Schedule::find()
            ->alias('p')
            ->joinWith('translations t')
            ->groupBy('p.id');

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 20,
            ],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'p.id' => $this->id,
            'p.status' => $this->status,
            'p.faculty_id' => $this->faculty_id,
            'p.chair_id' => $this->chair_id,
        ]);

        $query->andFilterWhere(['like', 't.title', $this->title]);
        $query->andFilterWhere(['like', 'year', $this->year]);

        return $dataProvider;
    }

    public function attributeLabels(): array
    {
        return array_merge(parent::attributeLabels(), [
            'title' => \Yii::t('app', 'Title'),
        ]);
    }
}
