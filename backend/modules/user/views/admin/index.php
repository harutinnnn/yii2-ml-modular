<?php

use common\models\User;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var backend\modules\user\models\AdminUserSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = \Yii::t('app', 'Admins');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="user-index">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <?= Html::a(\Yii::t('app', 'Create Admin'), ['create'], ['class' => 'btn btn-primary']) ?>
    </div>


    <div class="card">
        <div class="card-body p-0">

            <?= GridView::widget([
                    'dataProvider' => $dataProvider,
                    'filterModel' => $searchModel,
                    'tableOptions' => ['class' => 'table table-hover mb-0'],
                    'layout' => "{items}\n<div class=\"card-footer clearfix\">{summary}{pager}</div>",
                    'columns' => [
                            'email',
                            'full_name',
                            'status',
                            'full_name',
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
