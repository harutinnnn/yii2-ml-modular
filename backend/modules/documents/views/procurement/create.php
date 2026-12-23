<?php

/** @var yii\web\View $this */
/** @var backend\modules\documents\models\ProcurementForm $model */

$this->title = \Yii::t('app', 'Create Procurement');
$this->params['breadcrumbs'][] = ['label' => \Yii::t('app', 'Procurement items'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?= $this->render('_form', ['model' => $model]) ?>