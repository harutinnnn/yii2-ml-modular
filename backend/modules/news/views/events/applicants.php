<?php

/** @var yii\web\View $this */
/** @var backend\modules\news\models\EventsSearch $searchModel */

/** @var yii\data\ActiveDataProvider $dataProvider */

use common\components\DynamicFormDataHelper;
use common\components\ExportTools;
use common\models\EventMemberRegistrations;
use common\models\TranslationModel;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\helpers\Html;

$this->title = \Yii::t('app', 'Event applicants');
if (isset($event) && $event != null) {
    $this->title .= "\r\n" . TranslationModel::getTranslation($event, 'en');
}
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="post-index">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <?= Html::a(\Yii::t('app', 'Back'), ['/news/events'], ['class' => 'btn btn-primary']) ?>
        <?= ExportTools::exportEventApplicants($dataProvider) ?>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <?= GridView::widget(config: [
                    'dataProvider' => $dataProvider,
                    'filterModel' => $searchModel,
                    'tableOptions' => ['class' => 'table table-hover mb-0'],
                    'layout' => "{items}\n<div class=\"card-footer clearfix\">{summary}{pager}</div>",
                    'columns' => [

                            ['class' => 'yii\grid\SerialColumn'],

                            [
                                    'attribute' => 'name',
                                    'value' => static fn($model) => DynamicFormDataHelper::getApplicantName($model->eventRegitrationFormDatas),
                            ],

                            [
                                    'attribute' => 'email',
                                    'value' => static fn($model) => DynamicFormDataHelper::getApplicantData($model->eventRegitrationFormDatas,'email'),
                            ],

                            [
                                    'attribute' => 'phone',
                                    'value' => static fn($model) => DynamicFormDataHelper::getApplicantData($model->eventRegitrationFormDatas,'phone'),
                            ],
                            [
                                    'attribute' => 'status',
                                    'filter' => EventMemberRegistrations::getStatsList(),
                                    'value' => static fn($model) => EventMemberRegistrations::getStatusLabel($model->status),
                            ],
                            [
                                    'attribute' => 'created_at',
                                    'value' => static fn($model) => date('d.m.Y H:i', $model->created_at),
                            ],
                            [
                                    'attribute' => 'updated_at',
                                    'value' => static fn($model) => date('d.m.Y H:i', $model->updated_at),
                            ],
                            [
                                    'class' => ActionColumn::class,
                                    'header' => \Yii::t('app', 'Actions'),
                                    'template' => '{update} {delete}',
                                    'contentOptions' => ['class' => 'text-nowrap'],
                                    'buttons' => [
                                            'update' => static fn($url, $model) => Html::a(\Yii::t('app', 'Edit'), ['update_applicant', 'id' => $model->id, 'event_id' => $model->event_id], ['class' => 'btn btn-success btn-sm mr-1']),
                                            'delete' => static fn($url, $model) => Html::a(\Yii::t('app', 'Remove'), ['delete_applicant', 'id' => $model->id, 'event_id' => $model->event_id], [
                                                    'class' => 'btn btn-danger btn-sm',
                                                    'data-method' => 'post',
                                                    'data-confirm' => \Yii::t('app', 'Are you sure you want to delete this item?'),
                                            ])
                                    ],
                            ],
                    ],
            ]) ?>
        </div>
    </div>
</div>
