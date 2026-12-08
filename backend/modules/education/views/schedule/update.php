<?php

/** @var yii\web\View $this */
/** @var backend\modules\education\models\ScheduleForm $model */

$this->title = 'Update Schedule item #' . $model->schedule?->id;
$this->params['breadcrumbs'][] = ['label' => 'Schedule item', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?= $this->render('_form', ['model' => $model, 'faculties' => $faculties ?? [], 'chairs' => $chairs ?? []]) ?>
