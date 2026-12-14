<?php

use common\components\EntityTypes;
use yii\helpers\Html;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\jui\DatePicker;

/** @var yii\web\View $this */
/** @var backend\models\ActionLogsSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = \Yii::t('app', 'Action Logs');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="applicant-index">

    <div class="card">
        <div class="card-body p-0">
            <?= GridView::widget([
                    'dataProvider' => $dataProvider,
                    'filterModel' => $searchModel,
                    'tableOptions' => ['class' => 'table table-hover mb-0'],
                    'layout' => "{items}\n<div class=\"card-footer clearfix\">{summary}{pager}</div>",
                    'columns' => [
                            [
                                    'attribute' => 'user_id',
                                    'label' => \Yii::t('app', 'User made changes'),
                                    'value' => static function ($model) {
                                        $userData = $model->user->additional ?? null;
                                        return ($userData->first_name ?? '-') . ' ' . ($userData->last_name ?? '-');
                                    },
                            ],
                            [
                                    'attribute' => 'action',
                                    'filter' => \common\models\ActionLogs::getActions(),
                                    'filterInputOptions' => [
                                            'class' => 'form-control',
                                            'prompt' => \Yii::t('app', 'All'),
                                    ],
                            ],
                            'entity_type',
                            [
                                    'attribute' => 'user_type',
                                    'filter' => EntityTypes::getEntityTypes(),
                                    'filterInputOptions' => [
                                            'class' => 'form-control',
                                            'prompt' => \Yii::t('app', 'All'),
                                    ],
                            ],
                            'description',
                            'ip_address',
                            'request_method',
                            [
                                    'attribute' => 'created_at',
                                    'format' => ['datetime', 'php:Y-m-d H:i:s'],
                                    'filter' => DatePicker::widget([
                                            'model' => $searchModel,
                                            'attribute' => 'created_at',
                                            'dateFormat' => 'yyyy-MM-dd',
                                            'options' => [
                                                    'class' => 'form-control',
                                                    'autocomplete' => 'off',
                                                    'placeholder' => \Yii::t('app', 'Select date'),
                                            ],
                                    ]),
                            ],
                            [
                                    'class' => ActionColumn::class,
                                    'header' => \Yii::t('app', 'Actions'),
                                    'template' => '{view}',
                                    'contentOptions' => ['class' => 'text-nowrap'],
                                    'buttons' => [
                                            'view' => static fn($url, $model) => Html::a(\Yii::t('app', 'View'), ['view', 'id' => $model->id], ['class' => 'btn btn-info btn-sm mr-1']),
                                    ],
                            ],
                    ],
            ]); ?>
        </div>
    </div>

</div>
