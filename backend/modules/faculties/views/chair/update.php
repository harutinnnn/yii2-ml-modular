<?php

/** @var yii\web\View $this */
/** @var backend\modules\faculties\models\ChairsForm $model */

$this->title = \Yii::t('app', 'Update Chair #') . $model->chairs?->id;
$this->params['breadcrumbs'][] = ['label' => \Yii::t('app', 'Chairs'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?= $this->render('_form', [
    'model' => $model,
    'faculties' => $faculties ?? [],
    'educationalPrograms' => $educationalPrograms ?? [],
    'staff' => $staff ?? []
]) ?>