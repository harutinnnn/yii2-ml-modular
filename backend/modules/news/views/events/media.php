<?php

/** @var yii\web\View $this */
/** @var backend\modules\news\models\EventsSearch $searchModel */

/** @var yii\data\ActiveDataProvider $dataProvider */

use common\components\ExportTools;
use common\components\FileHelper;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\helpers\Html;

$this->title = \Yii::t('app', 'Events media files');
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="post-index">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <?= Html::a(\Yii::t('app', 'Create Events media file'), ['create-media', 'eventId' => $eventId], ['class' => 'btn btn-primary']) ?>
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
                                    'attribute' => 'file',
                                    'value' => static fn($model) => Html::img(FileHelper::getFileTypeIcon(FileHelper::fileType($model->file), $model->file), ['class' => 'img-thumbnail', 'style' => 'width:150px']),
//                                    'value' => static fn($model) => Html::img($model->file, ['class' => 'img-thumbnail', 'style' => 'width:250px']),
                                    'format' => 'html',
                            ],
                            [
                                    'attribute' => 'status',
                                    'filter' => \common\models\Events::statusOptions(),
                                    'value' => static fn($model) => \common\components\StatusList::getStatusLabel($model->status),
                            ],
                            [
                                    'class' => ActionColumn::class,
                                    'header' => \Yii::t('app', 'Actions'),
                                    'template' => '{update} {delete}',
                                    'contentOptions' => ['class' => 'text-nowrap'],
                                    'buttons' => [
                                            'update' => static fn($url, $model) => Html::a(\Yii::t('app', 'Edit'), ['update-media', 'id' => $model->id, 'eventId' => $eventId], ['class' => 'btn btn-success btn-sm mr-1']),
                                            'delete' => static fn($url, $model) => Html::a(\Yii::t('app', 'Remove'), ['delete-media', 'id' => $model->id, 'eventId' => $eventId], [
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
