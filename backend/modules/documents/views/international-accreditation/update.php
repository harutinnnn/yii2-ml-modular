<?php

/** @var yii\web\View $this */
/** @var backend\modules\documents\models\InternationalAccreditationForm $model */

$this->title = \Yii::t('app', 'Update International Accreditation #') . $model->international_accreditation?->id;
$this->params['breadcrumbs'][] = ['label' => \Yii::t('app', 'International accreditation item'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?= $this->render('_form', ['model' => $model]) ?>
