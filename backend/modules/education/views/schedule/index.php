<?php

/** @var yii\web\View $this */
/** @var backend\modules\education\models\ScheduleForm $searchModel */

/** @var yii\data\ActiveDataProvider $dataProvider */

use common\components\StatusList;
use common\models\LibraryItem;
use common\models\LibraryModule;
use common\models\TranslationModel;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\helpers\Html;

$this->title = \Yii::t('app', 'Schedule');
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="post-index">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <?= Html::a(\Yii::t('app', 'Create Schedule item'), ['create'], ['class' => 'btn btn-primary']) ?>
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
                                    'attribute' => 'status',
                                    'filter' => LibraryItem::statusOptions(),
                                    'value' => static fn($model) => StatusList::getStatusLabel($model->status),
                            ],
                            [
                                    'attribute' => 'faculty_id',
                                    'filter' => $faculties ?? [],
                                    'value' => static fn($model) => $faculties[$model->faculty_id] ?? '',
                            ],
                            [
                                    'attribute' => 'chair_id',
                                    'filter' => $chairs ?? [],
                                    'value' => static fn($model) => $chairs[$model->chair_id] ?? '',
                            ],

                            'year',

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
