<?php

/** @var yii\web\View $this */
/** @var backend\modules\news\models\NewsSearch $searchModel */

/** @var yii\data\ActiveDataProvider $dataProvider */

use common\components\ExportTools;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\helpers\Html;

$this->title = \Yii::t('app', 'News');
$this->params['breadcrumbs'][] = $this->title;


?>

<div class="post-index">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <?= Html::a(\Yii::t('app', 'Create News'), ['create'], ['class' => 'btn btn-primary']) ?>

        <?= ExportTools::export($dataProvider) ?>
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
                                    'value' => static fn($model) => $model->getDisplayTitle(),
                            ],
                            [
                                    'attribute' => 'date',
                                    'value' => static fn($model) => substr($model->date, 0, 10),
                            ],
                            [
                                    'attribute' => 'category_id',
                                    'filter' => $categories ?? [],
                                    'value' => static fn($model) => $categories[$model->category_id] ?? null,
                            ],
                            [
                                    'attribute' => 'status',
                                    'filter' => \common\models\News::statusOptions(),
                                    'value' => static fn($model) => $model->getStatusLabel(),
                            ],
                            [
                                    'class' => ActionColumn::class,
                                    'header' => \Yii::t('app', 'Actions'),
                                    'template' => '{update} {delete} {media}',
                                    'contentOptions' => ['class' => 'text-nowrap'],
                                    'buttons' => [
                                            'update' => static fn($url, $model) => Html::a(\Yii::t('app', 'Edit'), ['update', 'id' => $model->id], ['class' => 'btn btn-success btn-sm mr-1']),
                                            'delete' => static fn($url, $model) => Html::a(\Yii::t('app', 'Remove'), ['delete', 'id' => $model->id], [
                                                    'class' => 'btn btn-danger btn-sm',
                                                    'data-method' => 'post',
                                                    'data-confirm' => \Yii::t('app', 'Are you sure you want to delete this item?'),
                                            ]),
                                            'media' => static fn($url, $model) => Html::a('<i class="fas fa-icons"></i>&nbsp;&nbsp; ' . \Yii::t('app', 'Media'), ['media', 'newsId' => $model->id], ['class' => 'btn btn-success btn-sm mr-1']),

                                    ],
                            ],
                    ],
            ]) ?>
        </div>
    </div>
</div>
