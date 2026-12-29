<?php

/** @var yii\web\View $this */
/** @var backend\modules\emailcontent\models\EmailContentSearch $searchModel */

/** @var yii\data\ActiveDataProvider $dataProvider */

use common\components\ExportTools;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\helpers\Html;

$this->title = \Yii::t('app', 'Email Contents');
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="email-content-index">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <?= Html::a(\Yii::t('app', 'Create Email Content'), ['create'], ['class' => 'btn btn-primary']) ?>
        <?= ExportTools::export($dataProvider, ['title', 'subject', 'text'], ['id', 'key']) ?>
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
                                    'attribute' => 'title',
                                    'value' => static fn($model) => \common\models\TranslationModel::getTranslation($model, 'am', 'subject'),
                            ],
                            'key',
                            [
                                    'attribute' => 'status',
                                    'filter' => \common\models\EmailContent::statusOptions(),
                                    'value' => static fn($model) => $model->getStatusLabel(),
                            ],
                            [
                                    'class' => ActionColumn::class,
                                    'header' => \Yii::t('app', 'Actions'),
                                    'template' => '{update}',
                                    'contentOptions' => ['class' => 'text-nowrap'],
                                    'buttons' => [
                                            'update' => static fn($url, $model) => Html::a(\Yii::t('app', 'Edit'), ['update', 'id' => $model->id], ['class' => 'btn btn-success btn-sm mr-1']),

                                    ],
                            ],
                    ],
            ]) ?>
        </div>
    </div>
</div>
