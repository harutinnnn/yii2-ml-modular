<?php

/** @var yii\web\View $this */
/** @var backend\modules\rooms\models\RoomsSearch $searchModel */

/** @var yii\data\ActiveDataProvider $dataProvider */

use common\components\StatusList;
use common\models\TranslationModel;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\helpers\Html;


$this->title = \Yii::t('app', 'Room ') . TranslationModel::getTranslation($room, 'en') . ' (' . TranslationModel::getTranslation($room, 'en', 'building') . ')';
$this->params['breadcrumbs'][] = $this->title;

?>

<div class="statuses-index">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <?= Html::a(\Yii::t('app', 'Back to Rooms'), ['index'], ['class' => 'btn btn-primary']) ?>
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

                            'book_owner',
                            'purpose_of_use_or_name',
                            'equipment',
                            'book_date',
                            'start_time',
                            'end_time',
                            [
                                    'attribute' => 'status',
                                    'filter' => StatusList::statusOptionsRejectShort(),
                                    'value' => static fn($model) => StatusList::getStatusLabel($model->status),
                            ],
                            [
                                    'class' => ActionColumn::class,
                                    'header' => \Yii::t('app', 'Actions'),
                                    'template' => '{update} {delete} {reject}',
                                    'contentOptions' => ['class' => 'text-nowrap'],
                                    'buttons' => [
                                            'update' => static fn($url, $model) => Html::a(\Yii::t('app', 'Edit'), ['booking-update', 'id' => $model->id, 'roomId' => $roomId ?? 0], ['class' => 'btn btn-success btn-sm mr-1']),
                                            'delete' => static fn($url, $model) => Html::a(\Yii::t('app', 'Remove'), ['booking-delete', 'id' => $model->id, 'roomId' => $roomId ?? 0], [
                                                    'class' => 'btn btn-danger btn-sm',
                                                    'data-method' => 'post',
                                                    'data-confirm' => \Yii::t('app', 'Are you sure you want to delete this item?'),
                                            ]),
                                            'reject' => static fn($url, $model) => Html::a(\Yii::t('app', 'Reject'), ['reject', 'id' => $model->id, 'roomId' => $roomId ?? 0], [
                                                    'class' => 'btn btn-warning btn-sm',
                                                    'data-method' => 'post',
                                                    'data-confirm' => \Yii::t('app', 'Are you sure you want to reject this item?'),
                                            ]),
                                    ],
                            ],
                    ],
            ]) ?>
        </div>
    </div>
</div>
