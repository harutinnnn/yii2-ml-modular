<?php

/** @var yii\web\View $this */
/** @var backend\modules\documents\models\JobsForm $model */

$this->title = \Yii::t('app', 'Update Jobs #') . $model->jobs?->id;
$this->params['breadcrumbs'][] = ['label' => \Yii::t('app', 'Jobs item'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?= $this->render('_form', ['model' => $model]) ?>
