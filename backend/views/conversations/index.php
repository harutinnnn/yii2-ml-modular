<?php

use common\components\UserHelper;
use common\models\Conversations;
use yii\helpers\Html;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var backend\models\ConversationsSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Conversations';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="post-index">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <?= Html::a('Create Education Level', ['create'], ['class' => 'btn btn-primary']) ?>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <?= GridView::widget([
                    'dataProvider' => $dataProvider,
                    'filterModel' => $searchModel,
                    'tableOptions' => ['class' => 'table table-hover mb-0'],
                    'layout' => "{items}\n<div class=\"card-footer clearfix\">{summary}{pager}</div>",
                    'columns' => [
                            ['class' => 'yii\grid\SerialColumn'],

                            'type',
                            'title',
                            [
                                    'attribute' => 'moderator',
                                    'filter' => $moderators,
                                    'value' => function ($model) {
                                        if ($model->moderator_) {

                                            return UserHelper::getUserName($model->moderator_);
                                        } else {
                                            return '';
                                        }
                                    },
                            ],
                            [
                                    'attribute' => 'created_by',
                                    'value' => function ($model) {
                                        $user = \common\models\User::findOne($model->created_by);
                                        return ($user->additional->first_name ?? "") . ' ' . ($user->additional->last_name ?? "");
                                    },
                            ],
                            [
                                    'attribute' => 'status',
                                    'filter' => Conversations::statusOptions(),
                                    'value' => static fn($model) => $model->getStatusLabel(),
                            ],
                            [
                                    'class' => ActionColumn::class,
                                    'header' => 'Actions',
                                    'template' => '{update} {members} {delete}',
                                    'contentOptions' => ['class' => 'text-nowrap'],
                                    'buttons' => [
                                            'update' => static fn($url, $model) => Html::a('Edit', ['update', 'id' => $model->id], ['class' => 'btn btn-success btn-sm mr-1']),
                                            'members' => static fn($url, $model) => Html::a('Members', ['members', 'conversation_id' => $model->id], ['class' => 'btn btn-warning btn-sm mr-1']),
                                            'delete' => static fn($url, $model) => Html::a('Remove', ['delete', 'id' => $model->id], [
                                                    'class' => 'btn btn-danger btn-sm',
                                                    'data-method' => 'post',
                                                    'data-confirm' => 'Are you sure you want to delete this item?',
                                            ]),
                                    ],
                            ],
                    ],
            ]); ?>


        </div>
    </div>
</div>
