<?php

/** @var yii\web\View $this */
/** @var common\models\Applicant $model */

$this->title = \Yii::t('app', 'Update Applicant: ') . $model->id;
$this->params['breadcrumbs'][] = ['label' => \Yii::t('app', 'Applicants'), 'url' => ['index']];
$this->params['breadcrumbs'][] = \Yii::t('app', 'Update');
?>

<?= $this->render('_form', [
    'model' => $model,
    'id' => $id ?? 0
]) ?>
