<?php

/** @var yii\web\View $this */
/** @var backend\modules\documents\models\ProcurementForm $model */

$this->title = \Yii::t('app', 'Update Procurement #') . $model->procurement?->id;
$this->params['breadcrumbs'][] = ['label' => \Yii::t('app', 'Procurement item'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?= $this->render('_form', ['model' => $model]) ?>
