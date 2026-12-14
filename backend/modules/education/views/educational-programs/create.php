<?php

/** @var yii\web\View $this */
/** @var backend\modules\education\models\EducationalProgramsForm $model */

$this->title = \Yii::t('app', 'Educational Programs');
$this->params['breadcrumbs'][] = ['label' => \Yii::t('app', 'Educational Programs'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?= $this->render('_form', ['model' => $model,'levels' => $levels ?? [],'langList' => $langList ?? []]) ?>
