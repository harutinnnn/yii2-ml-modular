<?php

/** @var yii\web\View $this */
/** @var backend\modules\statuses\models\StatusesForm $model */

$this->title = \Yii::t('app', 'Update Status #') . $model->statuses?->id;
$this->params['breadcrumbs'][] = ['label' => \Yii::t('app', 'Status'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?= $this->render('_form', ['model' => $model]) ?>
