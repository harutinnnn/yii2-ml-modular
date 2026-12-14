<?php

/** @var yii\web\View $this */
/** @var backend\modules\faculties\models\FacultiesForm $model */

$this->title = \Yii::t('app', 'Update Faculty #') . $model->faculties?->id;
$this->params['breadcrumbs'][] = ['label' => \Yii::t('app', 'Faculties'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?= $this->render('_form', ['model' => $model,'educationLevels' => $educationLevels ?? [],'staff'=> $staff ?? []]) ?>
