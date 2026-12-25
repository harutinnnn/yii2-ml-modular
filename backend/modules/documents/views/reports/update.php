<?php

/** @var yii\web\View $this */
/** @var backend\modules\documents\models\ReportsForm $model */

$this->title = \Yii::t('app', 'Update Reports #') . $model->reports?->id;
$this->params['breadcrumbs'][] = ['label' => \Yii::t('app', 'Reports item'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?= $this->render('_form', ['model' => $model, 'categories' => $categories ?? [], 'parent_list' => $parent_list ?? []]) ?>
