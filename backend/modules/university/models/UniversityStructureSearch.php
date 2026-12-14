<?php

namespace backend\modules\university\models;
 
use common\models\UniversityStructure;
use yii\base\Model;
use yii\data\ActiveDataProvider;

class UniversityStructureSearch extends UniversityStructure
{
    public $title;

    public function rules(): array
    {
        return [
            [['id', 'status','pos'], 'integer'],
            [['title','pos'], 'safe'],
        ];
    }

    public function scenarios(): array
    {
        return Model::scenarios();
    }

    public function search(array $params): ActiveDataProvider
    {
        $query = UniversityStructure::find()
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
            'p.pos' => $this->pos,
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
