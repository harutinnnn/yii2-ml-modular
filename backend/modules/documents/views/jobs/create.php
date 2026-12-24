<?php

/** @var yii\web\View $this */
/** @var backend\modules\documents\models\JobsForm $model */

$this->title = \Yii::t('app', 'Create Jobs');
$this->params['breadcrumbs'][] = ['label' => \Yii::t('app', 'Jobs items'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?= $this->render('_form', ['model' => $model]) ?>