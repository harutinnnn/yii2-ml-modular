<?php

/** @var yii\web\View $this */
/** @var backend\modules\education\models\EducationalProgramsForm $model */

$this->title = \Yii::t('app', 'Update Educational Program #') . $model->education_programs?->id;
$this->params['breadcrumbs'][] = ['label' => \Yii::t('app', 'Educational Program'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?= $this->render('_form', ['model' => $model,'levels' => $levels ?? [],'langList' => $langList ?? []]) ?>
