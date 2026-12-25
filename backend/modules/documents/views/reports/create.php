<?php

/** @var yii\web\View $this */
/** @var backend\modules\documents\models\JobsForm $model */

$this->title = \Yii::t('app', 'Create Reports');
$this->params['breadcrumbs'][] = ['label' => \Yii::t('app', 'Reports items'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?= $this->render('_form', ['model' => $model,'categories' => $categories ?? [],'parent_list' => $parent_list ??[]]) ?>