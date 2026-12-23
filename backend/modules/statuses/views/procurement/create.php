<?php

/** @var yii\web\View $this */
/** @var backend\modules\statuses\models\StatusesForm $model */

$this->title = \Yii::t('app', 'Create Status');
$this->params['breadcrumbs'][] = ['label' => \Yii::t('app', 'Statuses'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?= $this->render('_form', ['model' => $model]) ?>
