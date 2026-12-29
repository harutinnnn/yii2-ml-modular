<?php

/** @var yii\web\View $this */
/** @var backend\modules\faculties\models\FacultiesSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

use common\components\ExportTools;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\helpers\Html;

$this->title = \Yii::t('app', 'Faculty');
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="faculty-content-index">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <?= Html::a(\Yii::t('app', 'Create Faculty'), ['create'], ['class' => 'btn btn-primary']) ?>
        <?= ExportTools::export($dataProvider, ['title','text','about_faculty']) ?>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'filterModel' => $searchModel,
                'tableOptions' => ['class' => 'table table-hover mb-0'],
                'layout' => "{items}\n<div class=\"card-footer clearfix\">{summary}{pager}</div>",
                'columns' => [
                    [
                        'attribute' => 'title',
                        'value' => static fn($model) => $model->getDisplayTitle(),
                    ],
                    'pos',
                    [
                        'attribute' => 'status',
                        'filter' => \common\models\Faculties::statusOptions(),
                        'value' => static fn($model) => $model->getStatusLabel(),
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
