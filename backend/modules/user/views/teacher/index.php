<?php

use common\components\ExportTools;
use yii\helpers\Html;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var backend\modules\user\models\TeacherSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = \Yii::t('app', 'Staff');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="teacher-index">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <?= Html::a(\Yii::t('app', 'Create Staff'), ['create'], ['class' => 'btn btn-primary']) ?>

        <?= ExportTools::exportUsers($dataProvider, [], [
                'id', 'status', 'email', 'contact_email',
                'additional' =>
                        [
                                'first_name', 'last_name', 'phone', 'dob'
                        ]
        ]) ?>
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
                            'email',
                            [
                                    'attribute' => 'first_name',
                                    'value' => 'additional.first_name',
                            ],
                            [
                                    'attribute' => 'last_name',
                                    'value' => 'additional.last_name',
                            ],
                            [
                                    'attribute' => 'phone',
                                    'value' => 'additional.phone',
                            ],
                            [
                                    'attribute' => 'status',
                                    'filter' => \common\models\Teacher::statusOptions(),
                                    'value' => static fn($model) => $model->getStatusLabel(),
                            ],
                            [
                                    'attribute' => 'is_teacher',
                                    'filter' => [0 => \Yii::t('app', 'No'), 1 => \Yii::t('app', 'Yes')],
                                    'value' => static fn($model) => $model->is_teacher ? \Yii::t('app', 'Yes') : \Yii::t('app', 'No'),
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
            ]); ?>

        </div>
    </div>

</div>
