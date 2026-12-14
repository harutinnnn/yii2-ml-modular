<?php

/** @var yii\web\View $this */
/** @var backend\modules\education\models\ScheduleForm $model */

$this->title = \Yii::t('app', 'Create Schedule item');
$this->params['breadcrumbs'][] = ['label' => \Yii::t('app', 'Schedule items'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?= $this->render('_form', ['model' => $model,'faculties' => $faculties ?? [],'chairs' => $chairs ?? []]) ?>