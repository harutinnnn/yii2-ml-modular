<?php

namespace backend\modules\library\models;

use common\models\OnlineServices;
use yii\base\Model;
use yii\data\ActiveDataProvider;

class OnlineServicesSearch extends OnlineServices
{
    public $title;
    public $text;

    public function rules(): array
    {
        return [
            [['id', 'status','pos'], 'integer'],
            [['title','pos','text'], 'safe'],
        ];
    }

    public function scenarios(): array
    {
        return Model::scenarios();
    }

    public function search(array $params): ActiveDataProvider
    {
        $query = OnlineServices::find()
            ->alias('p')
            ->joinWith('translations t')
            ->orderBy(['p.pos' => SORT_ASC])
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
        $query->andFilterWhere(['like', 't.text', $this->text]);

        return $dataProvider;
    }

    public function attributeLabels(): array
    {
        return array_merge(parent::attributeLabels(), [
            'title' => \Yii::t('app', 'Title'),
            'text' => \Yii::t('app', 'Text'),
        ]);
    }
}
