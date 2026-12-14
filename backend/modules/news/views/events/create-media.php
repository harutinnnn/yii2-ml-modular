<?php

/** @var yii\web\View $this */
/** @var backend\modules\news\models\EventsForm $model */

$this->title = \Yii::t('app', 'Create Event media file');
$this->params['breadcrumbs'][] = ['label' => \Yii::t('app', 'Event media files'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?= $this->render('_form-media', ['model' => $model]) ?>
