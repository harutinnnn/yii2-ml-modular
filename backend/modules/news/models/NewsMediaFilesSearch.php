<?php

namespace backend\modules\news\models;

use common\models\NewsMediaFiles;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * NewsMediaFilesSearch represents the model behind the search form of `common\models\NewsMediaFiles`.
 */
class NewsMediaFilesSearch extends NewsMediaFiles
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'status'], 'integer'],
            [['file'], 'safe'],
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
    public function search($params, $formName = null, $newsId)
    {
        $query = NewsMediaFiles::find();


        $query->where(['news_id' => $newsId]);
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
            'status' => $this->status,
        ]);

        $query->andFilterWhere(['like', 'file', $this->file]);

        return $dataProvider;
    }
}
