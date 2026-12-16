<?php

/** @var yii\web\View $this */
/** @var backend\modules\library\models\LibraryItemSearch $searchModel */

/** @var yii\data\ActiveDataProvider $dataProvider */

use common\components\StatusList;
use common\models\LibraryItem;
use common\models\TranslationModel;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\helpers\Html;

$this->title = \Yii::t('app', Yii::t('app', 'articles_and_books'));
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="post-index">

    <div class="card">
        <div class="card-body p-0">
            <?= GridView::widget([
                    'dataProvider' => $dataProvider,
                    'filterModel' => $searchModel,
                    'tableOptions' => ['class' => 'table table-hover mb-0'],
                    'layout' => "{items}\n<div class=\"card-footer clearfix\">{summary}{pager}</div>",
                    'columns' => [
                            ['class' => 'yii\grid\SerialColumn'],
                            'title',
                            'type',
                            'publication_year',
                            'authors',

                            [
                                    'attribute' => 'status',
                                    'filter' => LibraryItem::statusOptions(),
                                    'value' => static fn($model) => StatusList::getStatusLabel($model->status),
                            ],
                            [
                                    'attribute' => 'created_at',
                                    'value' => static fn($model) => date('d.m.Y H:i', $model->created_at),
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
