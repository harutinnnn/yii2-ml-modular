<?php

/** @var yii\web\View $this */
/** @var backend\modules\documents\models\JobsSearch $searchModel */

/** @var yii\data\ActiveDataProvider $dataProvider */

use common\components\StatusList;
use common\models\TranslationModel;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\helpers\Html;

$this->title = \Yii::t('app', 'Reports');
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="post-index">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <?= Html::a(\Yii::t('app', 'Create Reports item'), ['create'], ['class' => 'btn btn-primary']) ?>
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
                            [
                                    'attribute' => 'title',
                                    'value' => static fn($model) => TranslationModel::getDisplayTitle($model),
                            ],
                            [
                                    'attribute' => 'p_id',
                                    'filter' => $parent_list ?? [],
                                    'value' => static fn($model) => $parent_list[$model->p_id] ?? '-',
                            ],
//                            [
//                                    'attribute' => 'category_id',
//                                    'filter' => $categories ?? [],
//                                    'value' => static fn($model) => $categories[$model->category_id],
//                            ],
                            [
                                    'attribute' => 'status',
                                    'filter' => StatusList::statusOptionsShort(),
                                    'value' => static fn($model) => StatusList::getStatusLabel($model->status),
                            ],

                            [
                                    'class' => ActionColumn::class,
                                    'header' => \Yii::t('app', 'Actions'),
                                    'template' => '{update} {delete}',
                                    'contentOptions' => ['class' => 'text-nowrap'],
                                    'buttons' => [
                                            'update' => static fn($url, $model) => Html::a(\Yii::t('app', 'Edit'), ['update', 'id' => $model->id], ['class' => 'btn btn-success btn-sm mr-1']),
                                            'delete' => static fn($url, $model) => Html::a(\Yii::t('app', 'Remove'), ['delete', 'id' => $model->id], [
                                                    'class' => 'btn btn-danger btn-sm',
                                                    'data-method' => 'post',
                                                    'data-confirm' => \Yii::t('app', 'Are you sure you want to delete this item?'),
                                            ]),
                                    ],
                            ],
                    ],
            ]) ?>
        </div>
    </div>
</div>
