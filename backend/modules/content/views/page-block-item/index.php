<?php

/** @var yii\web\View $this */
/** @var backend\modules\content\models\PageBlockItemSearch $searchModel */

/** @var yii\data\ActiveDataProvider $dataProvider */

use common\components\ExportTools;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\helpers\Html;

$this->title = \Yii::t('app', 'Page block items');
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="content-index">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <?= Html::a(\Yii::t('app', 'Create Page blocks'), ['create', 'page_block_id' => $page_block_id ?? 0], ['class' => 'btn btn-primary']) ?>
        <?= Html::a(\Yii::t('app', 'Back'), ['//content/page-block/index'], ['class' => 'btn btn-info']) ?>
        <?= ExportTools::export($dataProvider, ['title','text','url'],['id']) ?>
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
                                    'value' => static fn($model) => \common\models\TranslationModel::getDisplayTitle($model),
                            ],
                            'pos',
                            [
                                    'class' => ActionColumn::class,
                                    'header' => \Yii::t('app', 'Actions'),
                                    'template' => '{update} {delete}',
                                    'contentOptions' => ['class' => 'text-nowrap'],
                                    'buttons' => [
                                            'update' => static fn($url, $model) => Html::a(\Yii::t('app', 'Edit'), ['update', 'id' => $model->id,'page_block_id' => $model->page_block_id], ['class' => 'btn btn-success btn-sm mr-1']),
                                            'delete' => static fn($url, $model) => Html::a(\Yii::t('app', 'Remove'), ['delete', 'id' => $model->id,'page_block_id' => $model->page_block_id], [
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
