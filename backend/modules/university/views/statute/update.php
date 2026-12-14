<?php

/** @var yii\web\View $this */
/** @var backend\modules\university\models\StatuteForm $model */

$this->title = \Yii::t('app', 'Update Statute #') . $model->statute?->id;
$this->params['breadcrumbs'][] = ['label' => \Yii::t('app', 'Statute item'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?= $this->render('_form', ['model' => $model]) ?>
