<?php

/** @var yii\web\View $this */
/** @var backend\modules\news\models\EventsForm $model */

$this->title = \Yii::t('app', 'Update Events #') . $model->events?->id;
$this->params['breadcrumbs'][] = ['label' => \Yii::t('app', 'Events'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?= $this->render('_form', ['model' => $model]) ?>
