<?php

namespace backend\modules\faq\models;

use common\models\Faq;
use yii\base\Model;
use yii\data\ActiveDataProvider;

class FaqSearch extends Faq
{
    public $title;
    public $text;

    public function rules(): array
    {
        return [
            [['id', 'status','pos'], 'integer'],
            [['title','text'], 'safe'],
        ];
    }

    public function scenarios(): array
    {
        return Model::scenarios();
    }

    public function search(array $params): ActiveDataProvider
    {
        $query = Faq::find()
            ->alias('p')
            ->joinWith('translations t')
            ->groupBy('p.id')
            ->orderBy(['p.pos' => SORT_ASC]);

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
            'p.pos' => $this->pos,
        ]);

        $query->andFilterWhere(['like', 't.title', $this->title]);
        $query->andFilterWhere(['like', 't.text', $this->text]);

        return $dataProvider;
    }

    public function attributeLabels(): array
    {
        return array_merge(parent::attributeLabels(), [
            'title' => \Yii::t('app', 'Title'),
        ]);
    }
}
