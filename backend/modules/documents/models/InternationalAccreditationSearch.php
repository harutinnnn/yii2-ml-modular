<?php

namespace backend\modules\documents\models;

use common\models\Statute;
use yii\base\Model;
use yii\data\ActiveDataProvider;

class InternationalAccreditationSearch extends Statute
{
    public $title;

    public function rules(): array
    {
        return [
            [['id', 'status','type','year'], 'integer'],
            [['title','type'], 'safe'],
        ];
    }

    public function scenarios(): array
    {
        return Model::scenarios();
    }

    public function search(array $params): ActiveDataProvider
    {
        $query = Statute::find()
            ->where(['type' => Statute::TYPE_INTERNATIONAL_ACCREDITATION])
            ->alias('p')
            ->joinWith('translations t')
            ->orderBy(['p.year' => SORT_DESC])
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
            'p.year' => $this->year,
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
