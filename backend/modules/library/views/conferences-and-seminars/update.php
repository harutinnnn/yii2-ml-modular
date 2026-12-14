<?php

/** @var yii\web\View $this */
/** @var backend\modules\library\models\ConferencesAndSeminarsForm $model */

$this->title = \Yii::t('app', 'Update Conferences/Seminars #') . $model->events?->id;
$this->params['breadcrumbs'][] = ['label' => \Yii::t('app', 'Conferences/Seminars'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?= $this->render('_form', ['model' => $model]) ?>
