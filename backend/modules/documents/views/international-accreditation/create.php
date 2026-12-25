<?php

/** @var yii\web\View $this */
/** @var backend\modules\documents\models\JobsForm $model */

$this->title = \Yii::t('app', 'Create International accreditation');
$this->params['breadcrumbs'][] = ['label' => \Yii::t('app', 'International accreditation items'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?= $this->render('_form', ['model' => $model]) ?>