<?php

namespace backend\modules\library\models;

use common\models\ArticlesAndBooksRequests;
use yii\base\Model;
use yii\data\ActiveDataProvider;

class ArticlesAndBooksSearch extends ArticlesAndBooksRequests
{
    public function rules(): array
    {
        return [
            [['id', 'status'], 'integer'],
            [['title','title','authors'], 'safe'],
        ];
    }

    public function scenarios(): array
    {
        return Model::scenarios();
    }

    public function search(array $params): ActiveDataProvider
    {
        $query = ArticlesAndBooksRequests::find();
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

        $query->andFilterWhere(['like', 'title', $this->title]);

        return $dataProvider;
    }

    public function attributeLabels(): array
    {
        return array_merge(parent::attributeLabels(), [
            'title' => \Yii::t('app', 'Title'),
        ]);
    }
}
