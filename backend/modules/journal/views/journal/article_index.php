<?php

use yii\helpers\Html;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var backend\modules\journal\models\JournalArticlesSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = \Yii::t('app', 'Journal articles');
$this->params['breadcrumbs'][] = ['label' => \Yii::t('app', 'Journals'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => \Yii::t('app', 'Journal Numbers'), 'url' => ['numbers','journal_id' => $journalId, ]];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="journal-article-index">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <?= Html::a(\Yii::t('app', 'Create Article'), ['create-article', 'journalId' => $journalId ?? 0, 'number_id' => $number_id ?? 0], ['class' => 'btn btn-primary']) ?>
    </div>


    <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'filterModel' => $searchModel,
            'tableOptions' => ['class' => 'table table-hover mb-0'],
            'layout' => "{items}\n<div class=\"card-footer clearfix\">{summary}{pager}</div>",
            'columns' => [
                    [
                            'attribute' => 'title',
                            'value' => static fn($model) => $model->getDisplayTitle(),
                            'format' => 'raw',
                    ],
                    [
                            'attribute' => 'status',
                            'filter' => \common\models\JournalArticles::optsStatus(),
                            'value' => static fn($model) => $model->getStatusLabel(),
                    ],
                    [
                            'class' => ActionColumn::class,
                            'header' => \Yii::t('app', 'Actions'),
                            'template' => '{update} {delete}',
                            'contentOptions' => ['class' => 'text-nowrap'],
                            'buttons' => [
                                    'update' => static fn($url, $model) => Html::a(\Yii::t('app', 'Edit'), ['update-article', 'id' => $model->id, 'journalId' => $model->journal_id, 'number_id' => $model->number_id], ['class' => 'btn btn-success btn-sm mr-1']),
                                    'delete' => static fn($url, $model) => Html::a(\Yii::t('app', 'Remove'), ['article-delete', 'id' => $model->id, 'journalId' => $model->journal_id, 'number_id' => $model->number_id], [
                                            'class' => 'btn btn-danger btn-sm',
                                            'data-method' => 'post',
                                            'data-confirm' => \Yii::t('app', 'Are you sure you want to delete this item?'),
                                    ]),
                            ],
                    ],
            ],
    ]); ?>


</div>
