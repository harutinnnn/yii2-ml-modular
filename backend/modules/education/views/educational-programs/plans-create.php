<?php

/** @var yii\web\View $this */
/** @var backend\modules\education\models\EducationPlanForm $model */

$this->title = \Yii::t('app', 'Educational Plan');
$this->params['breadcrumbs'][] = ['label' => \Yii::t('app', 'Educational Plan'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?= $this->render('_form-plans', ['model' => $model]) ?>
