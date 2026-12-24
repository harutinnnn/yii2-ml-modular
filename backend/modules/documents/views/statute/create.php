<?php

/** @var yii\web\View $this */
/** @var backend\modules\documents\models\JobsForm $model */

$this->title = \Yii::t('app', 'Create Statute');
$this->params['breadcrumbs'][] = ['label' => \Yii::t('app', 'Statute items'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?= $this->render('_form', ['model' => $model]) ?>