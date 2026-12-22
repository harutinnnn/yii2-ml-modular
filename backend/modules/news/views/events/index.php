<?php

/** @var yii\web\View $this */
/** @var backend\modules\news\models\EventsSearch $searchModel */

/** @var yii\data\ActiveDataProvider $dataProvider */

use common\components\ExportTools;
use common\components\StatusList;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\helpers\Html;

$this->title = \Yii::t('app', 'Events');
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="post-index">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <?= Html::a(\Yii::t('app', 'Create Events'), ['create'], ['class' => 'btn btn-primary']) ?>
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
                            'time',
                            [
                                    'attribute' => 'status',
                                    'filter' => StatusList::statusOptionsShort(),
                                    'value' => static fn($model) => $model->getStatusLabel(),
                            ],
                            [
                                    'attribute' => 'registration_closed',
                                    'filter' => StatusList::statusOpenClosed(),
                                    'value' => static fn($model) => StatusList::getOpenClosedLabel($model->registration_closed),
                            ],
                            [
                                    'class' => ActionColumn::class,
                                    'header' => \Yii::t('app', 'Actions'),
                                    'template' => '{update} {delete} {media} {registered_users} {FormBuilder}',
                                    'contentOptions' => ['class' => 'text-nowrap'],
                                    'buttons' => [
                                            'update' => static fn($url, $model) => Html::a(\Yii::t('app', 'Edit'), ['update', 'id' => $model->id], ['class' => 'btn btn-success btn-sm mr-1']),
                                            'delete' => static fn($url, $model) => Html::a(\Yii::t('app', 'Remove'), ['delete', 'id' => $model->id], [
                                                    'class' => 'btn btn-danger btn-sm',
                                                    'data-method' => 'post',
                                                    'data-confirm' => \Yii::t('app', 'Are you sure you want to delete this item?'),
                                            ]),
                                            'media' => static fn($url, $model) => Html::a('<i class="fas fa-icons"></i>&nbsp;&nbsp; ' . \Yii::t('app', 'Media'), ['media', 'eventId' => $model->id], ['class' => 'btn btn-success btn-sm mr-1']),
                                            'registered_users' => static fn($url, $model) => Html::a(\Yii::t('app', 'Applicants'), ['applicants', 'id' => $model->id], ['class' => 'btn btn-warning btn-sm mr-1']),
                                            'FormBuilder' => static fn($url, $model) => Html::a(\Yii::t('app', 'Build form'), ['form-builder', 'id' => $model->id], ['class' => 'btn btn-info btn-sm mr-1']),
                                    ],
                            ],
                    ],
            ]) ?>
        </div>
    </div>
</div>
