<?php

namespace backend\models;

use common\components\UserRoles;
use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\Conversations;

/**
 * ConversationsSearch represents the model behind the search form of `common\models\Conversations`.
 */
class ConversationsSearch extends Conversations
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'created_by'], 'integer'],
            [['type', 'title', 'created_at', 'moderator', 'status'], 'safe'],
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
        $query = Conversations::find();
        $query->where(['type' => Conversations::TYPE_GROUP]);

        // add conditions that should always apply here
        $auth = Yii::$app->authManager;
        $roles = $auth->getRolesByUser(Yii::$app->user->id);


        if (
            empty(array_intersect(
                [UserRoles::ADMIN, UserRoles::SUPER_ADMIN],
                array_keys($roles)
            ))
        ) {

            $query->where(['moderator' => Yii::$app->user->id]);
        }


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
            'moderator' => $this->moderator,
            'status' => $this->status,
            'created_by' => $this->created_by,
            'created_at' => $this->created_at,
        ]);

        $query->andFilterWhere(['like', 'type', $this->type])
            ->andFilterWhere(['like', 'title', $this->title]);

        return $dataProvider;
    }
}
