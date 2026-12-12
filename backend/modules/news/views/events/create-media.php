<?php

/** @var yii\web\View $this */
/** @var backend\modules\news\models\EventsForm $model */

$this->title = 'Create Event media file';
$this->params['breadcrumbs'][] = ['label' => 'Event media files', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?= $this->render('_form-media', ['model' => $model]) ?>
