<?php

use common\models\Journal;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var backend\modules\journal\models\JournalSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = \Yii::t('app', 'Journals');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="journal-index">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <?= Html::a(\Yii::t('app', 'Create Journal'), ['create'], ['class' => 'btn btn-primary']) ?>
    </div>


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
                            'format' => 'raw',
                    ],
                    'doi_prefix',
                    [
                            'attribute' => 'status',
                            'filter' => \common\models\Post::statusOptions(),
                            'value' => static fn($model) => $model->getStatusLabel(),
                    ],
                    [
                            'class' => ActionColumn::class,
                            'header' => \Yii::t('app', 'Actions'),
                            'template' => '{update} {numbers} {administrators} {delete}',
                            'contentOptions' => ['class' => 'text-nowrap'],
                            'buttons' => [
                                    'update' => static fn($url, $model) => Html::a(\Yii::t('app', 'Edit'), ['update', 'id' => $model->id], ['class' => 'btn btn-success btn-sm mr-1']),
                                    'numbers' => static fn($url, $model) => Html::a('<i class="fas fa-newspaper"></i>&nbsp;&nbsp; ' . \Yii::t('app', 'Numbers'), ['numbers', 'journal_id' => $model->id], ['class' => 'btn btn-success btn-sm mr-1']),
                                    'administrators' => static fn($url, $model) => Html::a('<i class="fas fa-users"></i>&nbsp;&nbsp; ' . \Yii::t('app', 'Admins'), ['administrators', 'id' => $model->id], ['class' => 'btn btn-warning btn-sm mr-1']),
                                    'delete' => static fn($url, $model) => Html::a(\Yii::t('app', 'Remove'), ['delete', 'id' => $model->id], [
                                            'class' => 'btn btn-danger btn-sm',
                                            'data-method' => 'post',
                                            'data-confirm' => \Yii::t('app', 'Are you sure you want to delete this item?'),
                                    ]),
                            ],
                    ],
            ],
    ]); ?>


</div>
