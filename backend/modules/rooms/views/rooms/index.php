<?php

/** @var yii\web\View $this */
/** @var backend\modules\rooms\models\RoomsSearch $searchModel */

/** @var yii\data\ActiveDataProvider $dataProvider */

use common\components\StatusList;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\helpers\Html;

$this->title = \Yii::t('app', 'Rooms');
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="statuses-index">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <?= Html::a(\Yii::t('app', 'Create Room'), ['create'], ['class' => 'btn btn-primary']) ?>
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
                                    'value' => static fn($model) => \common\models\TranslationModel::getTranslation($model, 'en'),
                            ],
                            "capacity",
                            [
                                    'attribute' => 'building',
                                    'value' => static fn($model) => \common\models\TranslationModel::getTranslation($model, 'en','building'),
                            ],
                            [
                                    'attribute' => 'img',
                                    'value' => static fn($model) => Html::img($model->img, ['class' => 'img-thumbnail', 'style' => 'width:250px']),
                                    'format' => 'html',
                            ],
                            [
                                    'attribute' => 'status',
                                    'filter' => StatusList::statusOptionsShort(),
                                    'value' => static fn($model) => StatusList::getStatusLabel($model->status),
                            ],
                            [
                                    'class' => ActionColumn::class,
                                    'header' => \Yii::t('app', 'Actions'),
                                    'template' => '{update} {delete} {bookings}',
                                    'contentOptions' => ['class' => 'text-nowrap'],
                                    'buttons' => [
                                            'update' => static fn($url, $model) => Html::a(\Yii::t('app', 'Edit'), ['update', 'id' => $model->id], ['class' => 'btn btn-success btn-sm mr-1']),
                                            'bookings' => static fn($url, $model) => Html::a('<i class="fas fa-calendar-check"></i> ' . \Yii::t('app', 'Bookings'), ['booking', 'roomId' => $model->id], ['class' => 'btn btn-info btn-sm mr-1']),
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
