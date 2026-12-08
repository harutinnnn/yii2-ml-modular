<?php

/** @var yii\web\View $this */
/** @var backend\modules\education\models\ScheduleForm $model */

$this->title = 'Create Schedule item';
$this->params['breadcrumbs'][] = ['label' => 'Schedule items', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?= $this->render('_form', ['model' => $model,'faculties' => $faculties ?? [],'chairs' => $chairs ?? []]) ?>