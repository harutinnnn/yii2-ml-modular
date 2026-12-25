<?php

namespace backend\modules\university\models;

use common\models\Statute;
use yii\base\Model;
use yii\data\ActiveDataProvider;

class StatuteSearch extends Statute
{
    public $title;

    public function rules(): array
    {
        return [
            [['id', 'status', 'type'], 'integer'],
            [['title', 'type'], 'safe'],
        ];
    }

    public function scenarios(): array
    {
        return Model::scenarios();
    }

    public function search(array $params): ActiveDataProvider
    {
        $query = Statute::find()
            ->where(['NOT IN', 'type', [Statute::TYPE_PROCUREMENT, Statute::TYPE_REPORTS, Statute::TYPE_STATUTE, Statute::TYPE_JOB_VACANCIES]])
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
        ]);

        $query->andFilterWhere(['like', 't.title', $this->title]);

        return $dataProvider;
    }

    public function attributeLabels(): array
    {
        return array_merge(parent::attributeLabels(), [
            'title' => \Yii::t('app', 'Title'),
        ]);
    }
}
